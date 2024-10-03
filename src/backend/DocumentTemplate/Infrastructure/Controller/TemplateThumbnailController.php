<?php

/**
 * Copyright Maarch since 2008 under licence GPLv3.
 * See LICENCE.txt file at the root folder for more details.
 * This file is part of Maarch software.
 *
 */

/**
 * @brief Template Thumbnail Controller
 * @author dev@maarch.org
 */

namespace MaarchCourrier\DocumentTemplate\Infrastructure\Controller;

use MaarchCourrier\DocumentConversion\Domain\Problem\ConvertFromEncodedContentProblem;
use MaarchCourrier\DocumentConversion\Domain\Problem\ConvertOnePageFromFileContentProblem;
use MaarchCourrier\DocumentConversion\Infrastructure\Service\ConvertPdfService;
use MaarchCourrier\DocumentConversion\Infrastructure\Service\ConvertThumbnailService;
use MaarchCourrier\DocumentStorage\Application\DocumentFilePathBuilder;
use MaarchCourrier\DocumentStorage\Domain\Problem\CouldNotGetMimeTypeFromFileContentProblem;
use MaarchCourrier\DocumentStorage\Infrastructure\DocumentStoragePrivilegeChecker;
use MaarchCourrier\DocumentStorage\Infrastructure\Repository\DocServerRepository;
use MaarchCourrier\DocumentStorage\Infrastructure\Service\FileSystemService;
use MaarchCourrier\DocumentTemplate\Application\RetrieveThumbnailOfContentByPage;
use MaarchCourrier\DocumentTemplate\Application\RetrieveThumbnailTemplateByPage;
use MaarchCourrier\DocumentTemplate\Domain\Problem\TemplateDoesNotExistProblem;
use MaarchCourrier\DocumentTemplate\Domain\Problem\TemplateFileTypeIsNotAllowedProblem;
use MaarchCourrier\DocumentTemplate\Domain\Problem\TemplateHasNoOfficeContentProblem;
use MaarchCourrier\DocumentTemplate\Infrastructure\Repository\TemplateRepository;
use MaarchCourrier\DocumentTemplate\Infrastructure\Service\MimeTypeService;
use Respect\Validation\Validator;
use Slim\Psr7\Request;
use SrcCore\http\Response;

class TemplateThumbnailController
{
    /**
     * @param Request $request
     * @param Response $response
     * @param array $args
     *
     * @return Response
     * @throws TemplateFileTypeIsNotAllowedProblem
     * @throws ConvertFromEncodedContentProblem
     * @throws ConvertOnePageFromFileContentProblem
     * @throws CouldNotGetMimeTypeFromFileContentProblem
     */
    public function getFileContentByPage(Request $request, Response $response, array $args): Response
    {
        $body = $request->getParsedBody();

        if (!Validator::stringVal()->notEmpty()->validate($body['base64FileContent'] ?? null)) {
            return $response->withStatus(403)->withJson([
                'errors' => "body 'base64FileContent' is not a string or cannot be empty"
            ]);
        }
        if (!Validator::intVal()->validate($args['page'])) {
            return $response->withStatus(403)->withJson(['errors' => 'page param is not an integer']);
        }

        $result = (new RetrieveThumbnailOfContentByPage(
            new FileSystemService(),
            new DocumentStoragePrivilegeChecker(),
            new MimeTypeService(),
            new ConvertPdfService(),
            new ConvertThumbnailService()
        ))->execute($body['base64FileContent'], $body['fileFormat'], (int)$args['page']);

        return $response->withJson($result);
    }

    /**
     * @param Request $request
     * @param Response $response
     * @param array $args
     *
     * @return Response
     * @throws TemplateDoesNotExistProblem
     * @throws TemplateHasNoOfficeContentProblem
     */
    public function getContentByPage(Request $request, Response $response, array $args): Response
    {
        if (!Validator::intVal()->validate($args['id'])) {
            return $response->withStatus(403)->withJson(['errors' => 'id param is not an integer']);
        }
        if (!Validator::intVal()->validate($args['page'])) {
            return $response->withStatus(403)->withJson(['errors' => 'page param is not an integer']);
        }

        $fileSystemService = new FileSystemService();

        $result = (new RetrieveThumbnailTemplateByPage(
            new TemplateRepository(),
            new DocumentFilePathBuilder(
                new DocServerRepository(),
                $fileSystemService
            ),
            $fileSystemService,
            new ConvertPdfService(),
            new ConvertThumbnailService()
        ))->execute((int)$args['id'], (int)$args['page']);

        return $response->withJson($result);
    }
}
