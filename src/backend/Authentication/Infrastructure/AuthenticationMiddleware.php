<?php

/**
 * Copyright Maarch since 2008 under licence GPLv3.
 * See LICENCE.txt file at the root folder for more details.
 * This file is part of Maarch software.
 *
 */

/**
 * @brief Authentication Middleware class
 * @author dev@maarch.org
 */

namespace MaarchCourrier\Authentication\Infrastructure;

use Exception;
use MaarchCourrier\Authentication\Application\ApiAuthentication;
use MaarchCourrier\Core\Infrastructure\Environment;
use MaarchCourrier\Core\Infrastructure\TokenService;
use MaarchCourrier\User\Infrastructure\Repository\UserRepository;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Psr\Http\Server\MiddlewareInterface;
use Psr\Http\Server\RequestHandlerInterface;
use Slim\Routing\RouteContext;
use SrcCore\controllers\AuthenticationController;
use SrcCore\controllers\CoreController;
use SrcCore\http\Response;

class AuthenticationMiddleware implements MiddlewareInterface
{
    /**
     * @throws Exception
     */
    public function process(ServerRequestInterface $request, RequestHandlerInterface $handler): ResponseInterface
    {
        $response = new Response();

        $routeContext = RouteContext::fromRequest($request);
        $route = $routeContext->getRoute();
        $route->getPattern();

        $currentMethod = $route->getMethods()[0];
        $currentRoute = $route->getPattern();

        $control = AuthenticationMiddleware::middlewareControl($request, $currentMethod, $currentRoute);
        if (!empty($control)) {
            return $response->withStatus($control['code'])->withJson($control['errors']);
        }

        return $handler->handle($request);
    }

    /**
     * Controls middleware authentication for a given request.
     *
     * This method checks if the current route requires authentication. If the route does not require
     * authentication or the authentication is successful, it returns an empty array.
     *
     * If authentication fails or the authenticated user does not have permission to access the route,
     * the method returns an associative array containing:
     * - 'code': an HTTP status code (e.g., 401 for authentication failure or 403 for forbidden access),
     * - 'errors': an error message explaining why access was denied.
     *
     * @param ServerRequestInterface $request The incoming request.
     * @param string $currentHttpMethod The HTTP method of the current request.
     * @param string $currentRoute The current route being accessed.
     * @throws Exception If an error occurs during processing.
     * @return array Returns an empty array if authentication is successful; otherwise, returns an array
     *               with the HTTP status code and corresponding error message(s).
     */
    public static function middlewareControl(
        ServerRequestInterface $request,
        string $currentHttpMethod,
        string $currentRoute
    ): array {
        $return = [];

        var_dump(
            'AuthenticationMiddleware::middlewareControl',
            $currentHttpMethod,
            $currentRoute,
            !in_array($currentHttpMethod . $currentRoute, AuthenticationController::ROUTES_WITHOUT_AUTHENTICATION)
        );

        if (!in_array($currentHttpMethod . $currentRoute, AuthenticationController::ROUTES_WITHOUT_AUTHENTICATION)) {
            var_dump(
                'canAccessInstallerWithoutAuthentication ?',
                !AuthenticationController::canAccessInstallerWithoutAuthentication([
                    'route' => $currentHttpMethod . $currentRoute
                ])
            );
            if (
                !AuthenticationController::canAccessInstallerWithoutAuthentication([
                    'route' => $currentHttpMethod . $currentRoute
                ])
            ) {
                $authorizationHeaders = $request->getHeader('Authorization');
                $user = (new ApiAuthentication(
                    new Environment(),
                    new UserRepository(),
                    new AuthenticateService(),
                    new TokenService()
                ))->execute($authorizationHeaders);

                var_dump(
                    'AuthenticationMiddleware::middlewareControl -> ApiAuthentication -> user',
                    $user
                );

                if (!empty($user)) {
                    CoreController::setGlobals(['userId' => $user->getId()]);

                    if (!empty($currentRoute)) {
                        $check = AuthenticationController::isRouteAvailable([
                            'userId'        => $user->getId(),
                            'currentRoute'  => $currentRoute,
                            'currentMethod' => $currentHttpMethod
                        ]);
                        if (!$check['isRouteAvailable']) {
                            $return = ['code' => 403, 'errors' => $check['errors']];
                        }
                    }
                } else {
                    $return = ['code' => 401, 'errors' => 'Authentication Failed'];
                }
            }
        }

        return $return;
    }
}
