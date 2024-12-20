<?php

/**
 * Copyright Maarch since 2008 under licence GPLv3.
 * See LICENCE.txt file at the root folder for more details.
 * This file is part of Maarch software.
 *
 */

/**
 * @brief Retrieve Signature Book Controller
 * @author dev@maarch.org
 */

namespace MaarchCourrier\SignatureBook\Infrastructure\Controller;

use Exception;
use MaarchCourrier\Attachment\Infrastructure\Repository\AttachmentRepository;
use MaarchCourrier\Authorization\Domain\Problem\MainResourceOutOfPerimeterProblem;
use MaarchCourrier\Authorization\Infrastructure\MainResourcePerimeterCheckerService;
use MaarchCourrier\Authorization\Infrastructure\PrivilegeChecker;
use MaarchCourrier\Core\Domain\MainResource\Problem\ResourceDoesNotExistProblem;
use MaarchCourrier\Core\Infrastructure\Environment;
use MaarchCourrier\DocumentConversion\Infrastructure\Service\ConvertPdfService;
use MaarchCourrier\MainResource\Infrastructure\Repository\MainResourceRepository;
use MaarchCourrier\SignatureBook\Application\RetrieveSignatureBook;
use MaarchCourrier\SignatureBook\Infrastructure\Repository\SignatureBookRepository;
use MaarchCourrier\SignatureBook\Infrastructure\Repository\VisaWorkflowRepository;
use MaarchCourrier\Template\Infrastructure\Repository\TemplateRepository;
use MaarchCourrier\User\Infrastructure\CurrentUserInformations;
use MaarchCourrier\User\Infrastructure\Repository\UserRepository;
use SignatureBook\controllers\SignatureBookController;
use Slim\Psr7\Request;
use SrcCore\http\Response;
use SrcCore\models\CoreConfigModel;
use SetaPDF_Core_Document;
use SetaPDF_FormFiller;
use SetaPDF_FormFiller_Field_Signature;
use SetaPDF_Signer;

class RetrieveSignatureBookController
{
    /**
     * @param Request $request
     * @param Response $response
     * @param array $args
     *
     * @return Response
     * @throws MainResourceOutOfPerimeterProblem
     * @throws ResourceDoesNotExistProblem
     * @throws Exception
     */
    public function getSignatureBook(Request $request, Response $response, array $args): Response
    {
        $env = new Environment();

        if (!$env->isNewInternalParapheurEnabled()) {
            $signatureBookController = new SignatureBookController();
            return $signatureBookController->getSignatureBook($request, $response, $args);
        }

        $retrieve = $this->retrieveSignatureBookService();

        //Load the associated signatureBook
        $signatureBook = $retrieve->getSignatureBook($args['resId']);

        //Check if a numeric certificat on resources to sign
        foreach ($signatureBook->getResourcesToSign() as $resource) {
            if ($resource->hasDigitalSignature()) {
                // return an error and block the action if a certificat is detected
                return $response->withJson([
                    'status'  => 'error',
                    'message' => 'Impossible d’ajouter une griffe ou de modifier le document. Un certificat numérique est présent.',
                ], 400);
            }
        }

        return $response->withJson($signatureBook);
    }

    public function retrieveSignatureBookService(): RetrieveSignatureBook
    {
        $templateRepository = new TemplateRepository();
        $userRepository = new UserRepository();
        $mainResourceRepository = new MainResourceRepository($userRepository, $templateRepository);

        return new RetrieveSignatureBook(
            $mainResourceRepository,
            new CurrentUserInformations(),
            new MainResourcePerimeterCheckerService(),
            new SignatureBookRepository(),
            new ConvertPdfService(),
            new AttachmentRepository($userRepository, $mainResourceRepository, $templateRepository),
            new PrivilegeChecker(),
            new VisaWorkflowRepository(new UserRepository())
        );
    }

    public function checkDocumentSignatureField(array $args): bool
    {
        $libPath = CoreConfigModel::getSetaPdfFormFillerLibrary();
        $alreadySigned = false;

        if (!empty($libPath) && is_file($libPath)) {
            require_once($libPath);

            $targetFile = CoreConfigModel::getTmpPath() . "tmp_file_{$GLOBALS['id']}_" . rand() .
                "_target_watermark.pdf";
            $args['encodedDocument'] = json_encode($args['encodedDocument'], true);
            file_put_contents($targetFile, base64_decode($args['encodedDocument']));
            $document = SetaPDF_Core_Document::loadByFilename($targetFile);

            $formFiller = new SetaPDF_FormFiller($document);
            $fields = $formFiller->getFields();
            $allFields = $fields->getAll();

            foreach ($allFields as $fieldValue) {
                if ($fieldValue instanceof SetaPDF_FormFiller_Field_Signature) {
                    $signer = new SetaPDF_Signer($document);
                    if ($signer->hasSignature()) {
                        $alreadySigned = true;
                    }
                    break;
                }
            }
            // Release objects to free memory and cycled references.
            // After calling this method the instance of $document is unusable!
            $document->cleanUp();
            unlink($targetFile);
        }

        return $alreadySigned;
    }
}
