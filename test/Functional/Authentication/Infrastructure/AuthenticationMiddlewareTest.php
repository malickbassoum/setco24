<?php

/**
 * Copyright Maarch since 2008 under licence GPLv3.
 * See LICENCE.txt file at the root folder for more details.
 * This file is part of Maarch software.
 *
 */

/**
 * @brief Authentication Middleware Test class
 * @author dev@maarch.org
 */

namespace Functional\Authentication\Infrastructure;

use Exception;
use MaarchCourrier\Authentication\Infrastructure\AuthenticationMiddleware;
use MaarchCourrier\Tests\CourrierTestCase;
use Psr\Http\Message\ServerRequestInterface;
use Slim\App;
use Slim\Factory\AppFactory;
use Slim\Psr7\Factory\ServerRequestFactory;
use SrcCore\controllers\AuthenticationController;
use SrcCore\http\Response;
use SrcCore\http\ResponseFactory;
use SrcCore\models\DatabaseModel;
use User\controllers\UserController;
use User\models\UserModel;

class AuthenticationMiddlewareTest extends CourrierTestCase
{
    private static string $holdPreviousPhpAuthUser;
    private static string $holdPreviousPhpAuthPw;
    private App $slimApp;

    public static function setUpBeforeClass(): void
    {
        if (isset($_SERVER['PHP_AUTH_USER'])) {
            AuthenticationMiddlewareTest::$holdPreviousPhpAuthUser = $_SERVER['PHP_AUTH_USER'];
            AuthenticationMiddlewareTest::$holdPreviousPhpAuthPw = $_SERVER['PHP_AUTH_PW'];
            unset($_SERVER['PHP_AUTH_USER'], $_SERVER['PHP_AUTH_PW']);
        }
    }

    public static function tearDownAfterClass(): void
    {
        if (isset(AuthenticationMiddlewareTest::$holdPreviousPhpAuthUser)) {
            $_SERVER['PHP_AUTH_USER'] = AuthenticationMiddlewareTest::$holdPreviousPhpAuthUser;
        }
        if (isset(AuthenticationMiddlewareTest::$holdPreviousPhpAuthPw)) {
            $_SERVER['PHP_AUTH_PW'] = AuthenticationMiddlewareTest::$holdPreviousPhpAuthPw;
        }
    }

    protected function setUp(): void
    {
        // Instantiate your custom response factory and create the Slim app.
        $responseFactory = new ResponseFactory();
        $this->slimApp = AppFactory::create($responseFactory);

        // Add your custom AuthenticationMiddleware.
        $this->slimApp->add(new AuthenticationMiddleware());

        // Add the routing middleware to enable route matching.
        $this->slimApp->addRoutingMiddleware();

        // Define a simple route that will be protected by the middleware.
        $this->slimApp->get('/test', function ($request, $response, $args) {
            $response->getBody()->write('Success');
            return $response;
        });
        $this->slimApp->get('/home', function ($request, $response, $args) {
            $response->getBody()->write('Success');
            return $response;
        });
    }

    protected function tearDown(): void
    {
        unset($_SERVER['PHP_AUTH_USER'], $_SERVER['PHP_AUTH_PW']);
    }

    public function testRouteWithoutAuthReturnsUnauthorized(): void
    {
        var_dump('testRouteWithoutAuthReturnsUnauthorized');

        $request = (new ServerRequestFactory())->createServerRequest('GET', '/home');
        $response = $this->slimApp->handle($request);

        $this->assertEquals(
            401,
            $response->getStatusCode(),
            'Accessing the protected route without a valid authentication should return 401.'
        );
    }

    /**
     * @throws Exception
     */
    public function testRouteWithValidAuthBasicReturnsSuccess(): void
    {
        var_dump('testRouteWithValidAuthBasicReturnsSuccess');
        $this->setTmpPhpAuth('superadmin', 'superadmin');

        $request = (new ServerRequestFactory())->createServerRequest('GET', '/test');
        $response = $this->slimApp->handle($request);

        //$this->rollbackTmpPhpAuth('superadmin');

        $this->assertEquals(
            200,
            $response->getStatusCode(),
            'A valid authentication should allow access to the protected route.'
        );
        $body = (string)$response->getBody();
        $this->assertEquals('Success', $body, 'The route should return the expected response body.');
    }

    /**
     * @throws Exception
     */
    public function testRouteWithValidAuthTokenReturnsSuccess(): void
    {
        var_dump('testRouteWithValidAuthTokenReturnsSuccess');
        $adminToken = AuthenticationController::getJWT();

        $request = (new ServerRequestFactory())->createServerRequest('GET', '/test')
            ->withHeader('Authorization', "Bearer $adminToken");
        $response = $this->slimApp->handle($request);

        $this->assertEquals(
            200,
            $response->getStatusCode(),
            'A valid authentication should allow access to the protected route.'
        );
        $body = (string)$response->getBody();
        $this->assertEquals('Success', $body, 'The route should return the expected response body.');
    }

    public function apiRouteProvider(): array
    {
        $return = [];
        $routes = AuthenticationController::ROUTES_WITHOUT_AUTHENTICATION;

        foreach ($routes as $methodeAndRoute) {
            $parts = explode('/', $methodeAndRoute);
            $currentMethod = array_shift($parts); // removes the first element and returns it
            $currentRoute = '/' . implode('/', $parts);
            $return[$methodeAndRoute] = [
                'input' => [
                    'currentMethod' => $currentMethod,
                    'currentRoute'  => $currentRoute
                ]
            ];
        }

        return $return;
    }

    /**
     * Test that a route listed in the ROUTES_WITHOUT_AUTHENTICATION constant bypasses all authentication.
     *
     * This test uses the "GET/authenticationInformations" route from the constant.
     *
     * @dataProvider apiRouteProvider
     * @throws Exception
     */
    public function testNoAuthenticationRequired(array $input): void
    {
        $request = $this->createMock(ServerRequestInterface::class);
        $result = AuthenticationMiddleware::middlewareControl(
            $request,
            $input['currentMethod'],
            $input['currentRoute']
        );
        $this->assertEmpty($result, 'Expected an empty array when authentication is not required.');
    }

    private function hideCurrentCustomFile(): void
    {
        if (file_exists('custom/custom.json')) {
            rename('custom/custom.json', 'custom/custom.old.json');
        }
    }

    private function rollbackHiddenCustomFile(): void
    {
        if (file_exists('custom/custom.old.json')) {
            rename('custom/custom.old.json', 'custom/custom.json');
        }
    }

    /**
     * Test that installer access bypasses authentication when allowed.
     *
     * @throws Exception
     */
    public function testInstallerAccessWithoutAuthentication(): void
    {
        $this->hideCurrentCustomFile();

        $request = $this->createMock(ServerRequestInterface::class);
        $result = AuthenticationMiddleware::middlewareControl(
            $request,
            'GET',
            '/installer/prerequisites'
        );
        $this->rollbackHiddenCustomFile();

        $this->assertEmpty($result, 'Expected an empty array when installer access is allowed.');
    }

    private function setTmpPhpAuth(string $login, string $password): void
    {
        if (!empty($login)) {
            /*
            if (isset($_SERVER['PHP_AUTH_USER'])) {
                $_SERVER['HOLD_PHP_AUTH_USER'] = $_SERVER['PHP_AUTH_USER'];
                $_SERVER['HOLD_PHP_AUTH_PW'] = $_SERVER['PHP_AUTH_PW'];
            }
            */
            $_SERVER['PHP_AUTH_USER'] = $login;
            $_SERVER['PHP_AUTH_PW'] = $password;
        }
    }

    private function rollbackTmpPhpAuth(string $login): void
    {
        if (!empty($login)) {
            if (
                $login == $_SERVER['PHP_AUTH_USER'] &&
                isset($_SERVER['PHP_AUTH_USER'], $_SERVER['HOLD_PHP_AUTH_USER'])
            ) {
                $_SERVER['PHP_AUTH_USER'] = $_SERVER['HOLD_PHP_AUTH_USER'];
                $_SERVER['PHP_AUTH_PW'] = $_SERVER['HOLD_PHP_AUTH_PW'];
                unset($_SERVER['HOLD_PHP_AUTH_USER'], $_SERVER['HOLD_PHP_AUTH_PW']);
            } else {
                unset($_SERVER['PHP_AUTH_USER'], $_SERVER['PHP_AUTH_PW']);
            }
        }
    }

    /**
     * Test that authentication failure returns a 401 response.
     *
     * @throws Exception
     */
    public function testAuthenticationFailure(): void
    {
        $this->setTmpPhpAuth('testsuperadmin', 'superadmin');

        $request = $this->createMock(ServerRequestInterface::class);
        $request->method('getHeader')
            ->with('Authorization')
            ->willReturn(['Bearer token']);

        $result = AuthenticationMiddleware::middlewareControl($request, 'GET', '/home');
        //$this->rollbackTmpPhpAuth('testsuperadmin');

        $this->assertEquals(401, $result['code'], 'Expected a 401 error code when authentication fails.');
        $this->assertEquals(
            'Authentication Failed',
            $result['errors'],
            'Expected an error message for authentication failure.'
        );
    }

    /**
     * @throws Exception
     */
    private function createTmpRestUser(): int
    {
        $this->disableTheNewSignatureBook();

        $args = [
            'userId'         => 'auth_middle',
            'firstname'      => 'AUTH',
            'lastname'       => 'MIDDLE',
            'mail'           => 'auth@middle.zh',
            'mode'           => 'rest'
        ];
        $fullRequest = $this->createRequestWithBody('POST', $args);

        $userController = new UserController();
        $response = $userController->create($fullRequest, new Response());
        $responseBody = json_decode((string)$response->getBody());

        //set password
        $this->connectAsUser('auth_middle');
        $token = AuthenticationController::getJWT();
        UserModel::update([
            'set'   => ['reset_token' => $token],
            'where' => ['id = ?'],
            'data'  => [$responseBody->id]
        ]);

        $body = [
            'login'    => 'auth_middle',
            'token'    => $token,
            'password' => 'my_password_does_not_matter'
        ];
        $fullRequest = $this->createRequestWithBody('PUT', $body);
        $userController->passwordInitialization($fullRequest, new Response());

        // set authorized api routes
        UserModel::update([
            'set'   => ['authorized_api' => json_encode(['GET/departments'])],
            'where' => ['id = ?'],
            'data'  => [$responseBody->id]
        ]);
        $this->rollbackTheDisableNewSignatureBook();

        return (int)$responseBody->id;
    }

    /**
     * @throws Exception
     */
    private function deleteUser(int $userId): void
    {
        //  REAL DELETE
        DatabaseModel::delete([
            'table' => 'users',
            'where' => ['id = ?'],
            'data'  => [$userId]
        ]);
    }

    /**
     * Test that a valid user who is not allowed access gets a 403 response.
     *
     * @throws Exception
     */
    public function testRouteForbidden(): void
    {
        $testUserId = $this->createTmpRestUser();
        $this->setTmpPhpAuth('auth_middle', 'my_password_does_not_matter');

        $request = $this->createMock(ServerRequestInterface::class);

        $result = AuthenticationMiddleware::middlewareControl($request, 'GET', '/home');
        //$this->rollbackTmpPhpAuth('auth_middle');
        //$this->connectAsUser('superadmin');
        $this->deleteUser($testUserId);

        $this->assertEquals(403, $result['code'], 'Expected a 403 error code for forbidden access.');
        $this->assertEquals(
            'This route is not authorized for this user',
            $result['errors'],
            'Expected an error message for forbidden access.'
        );
    }

    /**
     * Test that a valid user with access gets through with an empty response.
     *
     * @throws Exception
     */
    public function testSuccessfulBasicAuthentication(): void
    {
        $this->setTmpPhpAuth('superadmin', 'superadmin');

        $request = $this->createMock(ServerRequestInterface::class);
        $result = AuthenticationMiddleware::middlewareControl($request, 'GET', '/home');

        $this->assertEmpty(
            $result,
            'Expected an empty array when authentication is successful and the route is available.'
        );
    }

    /**
     * Test that a valid user with access gets through with an empty response.
     *
     * @throws Exception
     */
    public function testSuccessfulTokenAuthentication(): void
    {
        $this->connectAsUser('superadmin');
        $superAdminAuthToken = $GLOBALS['token']; //Token is set in connectAsUser

        $request = $this->createMock(ServerRequestInterface::class);
        $request->method('getHeader')
            ->with('Authorization')
            ->willReturn(["Bearer $superAdminAuthToken"]);

        $result = AuthenticationMiddleware::middlewareControl($request, 'GET', '/home');
        $this->assertEmpty(
            $result,
            'Expected an empty array when authentication is successful and the route is available.'
        );
    }
}
