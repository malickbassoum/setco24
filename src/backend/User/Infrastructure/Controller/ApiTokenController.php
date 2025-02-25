<?php

/**
 * Copyright Maarch since 2008 under licence GPLv3.
 * See LICENCE.txt file at the root folder for more details.
 * This file is part of Maarch software.
 */

/**
 * @brief Api Token Controller
 * @author dev@maarch.org
 */

declare(strict_types=1);

namespace MaarchCourrier\User\Infrastructure\Controller;

use DateTimeImmutable;
use Exception;
use MaarchCourrier\User\Infrastructure\Factory\GetApiTokenActionFactory;
use MaarchCourrier\User\Infrastructure\Factory\RevokeApiTokenActionFactory;
use MaarchCourrier\User\Infrastructure\Factory\UpdateLastUseActionFactory;
use Respect\Validation\Validator;
use Slim\Psr7\Request;
use SrcCore\http\Response;
use MaarchCourrier\User\Infrastructure\Factory\CreateApiTokenFactory;

class ApiTokenController
{
    public function create(Request $request, Response $response, array $args = []): Response
    {
        if (!Validator::intVal()->validate($args['id'])) {
            return $response->withStatus(400)->withJson(['errors' => 'Route id is not set']);
        }

        $body = $request->getParsedBody();
        if (empty($body['expirationDate'])) {
            return $response->withStatus(400)->withJson(['errors' => 'Missing required fields']);
        }

        $createApiTokenAction = (new CreateApiTokenFactory())->createTokenAction();

        try {
            $expirationDate = new DateTimeImmutable($body['expirationDate']);
            $token = $createApiTokenAction->execute($args['id'], $expirationDate);

            return $response->withJson(['token' => $token->toArray()]);
        } catch (Exception $e) {
            return $response->withStatus(400)->withJson(['errors' => $e->getMessage()]);
        }
    }

    public function getToken(Request $request, Response $response, array $args = []): Response
    {
        if (!Validator::intVal()->validate($args['id'])) {
            return $response->withStatus(400)->withJson(['errors' => 'Route id is not set']);
        }

        $getApiTokenAction = (new GetApiTokenActionFactory())->getApiTokenAction();

        try {
            $token = $getApiTokenAction->execute($args['id']);

            return $response->withJson(['token' => $token->toArray()]);
        } catch (Exception $e) {
            if ($e->getMessage() === 'User not found') {
                return $response->withStatus(404)->withJson(['errors' => $e->getMessage()]);
            }
            if ($e->getMessage() === 'No token found for this user') {
                return $response->withStatus(404)->withJson(['errors' => $e->getMessage()]);
            }
            return $response->withStatus(400)->withJson(['errors' => $e->getMessage()]);
        }
    }

    /**
     * Revoke the API token for the given user
     *
     * @param Request $request
     * @param Response $response
     * @param array $args The route arguments
     *
     * @return Response
     * @throws Exception
     */
    public function revoke(Request $request, Response $response, array $args = []): Response
    {
        if (!Validator::intVal()->validate($args['id'])) {
            return $response->withStatus(400)->withJson(['errors' => 'Route id is not set']);
        }

        $revokeApiTokenAction = (new RevokeApiTokenActionFactory())->revokeApiTokenAction();

        try {
            $revokeApiTokenAction->execute($args['id']);

            return $response->withStatus(204);
        } catch (Exception $e) {
            if ($e->getMessage() === 'User not found') {
                return $response->withStatus(404)->withJson(['errors' => $e->getMessage()]);
            }
            return $response->withStatus(400)->withJson(['errors' => $e->getMessage()]);
        }
    }

    public function updateLastUse(Request $request, Response $response, array $args = []): Response
    {
        if (!Validator::intVal()->validate($args['id'])) {
            return $response->withStatus(400)->withJson(['errors' => 'Route id is not set']);
        }

        $updateLastUseAction = (new UpdateLastUseActionFactory())->updateLastUseAction();

        try {
            $token = $updateLastUseAction->execute($args['id']);

            return $response->withJson(['token' => $token->toArray()]);
        } catch (Exception $e) {
            if ($e->getMessage() === 'User not found') {
                return $response->withStatus(404)->withJson(['errors' => $e->getMessage()]);
            }
            if ($e->getMessage() === 'No token found for this user') {
                return $response->withStatus(404)->withJson(['errors' => $e->getMessage()]);
            }
            return $response->withStatus(400)->withJson(['errors' => $e->getMessage()]);
        }
    }
}
