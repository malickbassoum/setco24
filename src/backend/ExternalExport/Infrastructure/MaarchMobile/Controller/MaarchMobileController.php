<?php

/**
 * Copyright Maarch since 2008 under licence GPLv3.
 * See LICENCE.txt file at the root folder for more details.
 * This file is part of Maarch software.
 *
 */

/**
 * @brief Maarch Mobile Controller
 * @author dev@maarch.org
 */

namespace MaarchCourrier\ExternalExport\Infrastructure\MaarchMobile\Controller;

use Slim\Psr7\Request;
use SrcCore\http\Response;

class MaarchMobileController
{
    public function linkToken(Request $request, Response $response, array $args): Response
    {
        $body = $request->getParsedBody();

        if (empty($body['mcm'])) {
            return $response->withStatus(400)->withJson(['errors' => 'mcm is missing']);
        }


    }
}