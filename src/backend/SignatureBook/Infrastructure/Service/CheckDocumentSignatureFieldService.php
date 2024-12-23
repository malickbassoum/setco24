<?php

namespace MaarchCourrier\SignatureBook\Infrastructure\Service;

use SrcCore\interfaces\CheckDocumentSignatureFieldsInterface;
use SrcCore\models\CoreConfigModel;
use SetaPDF_Core_Document;
use SetaPDF_FormFiller;
use SetaPDF_FormFiller_Field_Signature;
use SetaPDF_Signer;

class CheckDocumentSignatureFieldService implements CheckDocumentSignatureFieldsInterface
{
    public function checkDocumentSignatureFields(array $args): bool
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
