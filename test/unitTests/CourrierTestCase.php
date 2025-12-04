<?php

/**
 * Copyright Maarch since 2008 under licence GPLv3.
 * See LICENCE.txt file at the root folder for more details.
 * This file is part of Maarch software.
 *
 */

/**
 * @brief CourrierTestCase Base TestCase class for MaarchCourrier tests
 * @author dev@maarch.org
 */


namespace MaarchCourrier\Tests;

use Exception;
use PHPUnit\Framework\TestCase;
use Slim\Psr7\Factory\StreamFactory;
use Slim\Psr7\Headers;
use Slim\Psr7\Request;
use Slim\Psr7\Uri;
use SrcCore\controllers\AuthenticationController;
use SrcCore\models\CoreConfigModel;
use SrcCore\models\DatabasePDO;
use User\models\UserModel;

class CourrierTestCase extends TestCase
{
    /**
     * @throws Exception
     */
    protected function tearDown(): void
    {
        parent::tearDown();

        // Force to log as superadmin at the end of every test
        $this->connectAsUser('superadmin');
    }

    public static function tearDownAfterClass(): void
    {
        parent::tearDownAfterClass();
        DatabasePDO::reset();
    }

    /**
     * @throws Exception
     */
    public function connectAsUser(string $login): void
    {
        $GLOBALS['login'] = $login;
        $userInfo = UserModel::getByLogin(['login' => $GLOBALS['login'], 'select' => ['id']]);
        $GLOBALS['id'] = $userInfo['id'];

        $GLOBALS['token'] = AuthenticationController::getJWT();
    }

    public function changeCustom(string $customId): void
    {
        $GLOBALS['customId'] = $customId;
    }


    public function createRequestWithBody(
        string $method,
        array $body = [],
        string $path = '',
        array $headers = ['HTTP_ACCEPT' => 'application/json'],
        array $cookies = [],
        array $serverParams = []
    ): Request {
        $request = $this->createRequest($method, $path, $headers, $cookies, $serverParams);

        return $this->addContentInBody($request, $body);
    }

    public function createRequest(
        string $method,
        string $path = '',
        array $headers = ['HTTP_ACCEPT' => 'application/json'],
        array $cookies = [],
        array $serverParams = []
    ): Request {
        $uri = new Uri('', '', 80, $path);
        $handle = fopen('php://temp', 'w+');
        $stream = (new StreamFactory())->createStreamFromResource($handle);

        $h = new Headers();
        foreach ($headers as $name => $value) {
            $h->addHeader($name, $value);
        }

        return new Request($method, $uri, $h, $cookies, $serverParams, $stream);
    }

    public static function addContentInBody(Request $request, array $body): Request
    {
        $request = $request->withParsedBody($body);

        return $request->withHeader('Content-Type', 'application/json');
    }

    /**
     * @throws Exception
     */
    public function disableTheNewSignatureBook(): void
    {
        $config = CoreConfigModel::getJsonLoaded(['path' => 'config/config.json']);
        $GLOBALS['SaveParamNewInternalParaph'] = $config['config']['newInternalParaph'];
        $config['config']['newInternalParaph'] = false;
        file_put_contents('config/config.json', json_encode($config, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));
    }

    /**
     * Rollback from {@see disableTheNewSignatureBook()}
     *
     * @return void
     * @throws Exception
     */
    public function rollbackTheDisableNewSignatureBook(): void
    {
        if (!empty($GLOBALS['SaveParamNewInternalParaph'] ?? null)) {
            $config = CoreConfigModel::getJsonLoaded(['path' => 'config/config.json']);
            $config['config']['newInternalParaph'] = $GLOBALS['SaveParamNewInternalParaph'];
            unset($GLOBALS['SaveParamNewInternalParaph']);
            file_put_contents('config/config.json', json_encode($config, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));
        }
    }
}
