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
     * @throws Exception
     */
    public static function middlewareControl(
        ServerRequestInterface $request,
        string $currentHttpMethod,
        string $currentRoute
    ): ?array {
        $return = [];
        if (!in_array($currentHttpMethod . $currentRoute, AuthenticationController::ROUTES_WITHOUT_AUTHENTICATION)) {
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
