<?php

/**
 * Copyright Maarch since 2008 under license GPLv3.
 * See the LICENSE.txt file in the root folder for more details.
 * This file is part of Maarch software.
 *
 */

/**
 * @brief Goodflag Api Service Mock class
 * @author dev@maarch.org
 */

namespace MaarchCourrier\Tests\Unit\ExternalSignatureBook\Mock\Goodflag;

use MaarchCourrier\Core\Domain\Attachment\Port\AttachmentInterface;
use MaarchCourrier\Core\Domain\MainResource\Port\MainResourceInterface;
use MaarchCourrier\Core\Domain\User\Port\UserInterface;
use MaarchCourrier\ExternalSignatureBook\Domain\Goodflag\GoodflagConfig;
use MaarchCourrier\ExternalSignatureBook\Domain\Goodflag\Port\GoodflagApiServiceInterface;
use MaarchCourrier\ExternalSignatureBook\Domain\Goodflag\Port\GoodflagConfigInterface;
use MaarchCourrier\ExternalSignatureBook\Domain\Goodflag\Port\GoodflagInstanceConfigInterface;
use MaarchCourrier\ExternalSignatureBook\Domain\Goodflag\Port\GoodflagWorkflowInterface;
use MaarchCourrier\ExternalSignatureBook\Domain\Goodflag\Problem\GoodflagApiCouldNotCreateBlobProblem;
use MaarchCourrier\ExternalSignatureBook\Domain\Goodflag\Problem\GoodflagApiCouldNotCreatePartsProblem;
use MaarchCourrier\ExternalSignatureBook\Domain\Goodflag\Problem\GoodflagApiCouldNotCreateWorkflowProblem;
use MaarchCourrier\ExternalSignatureBook\Domain\Goodflag\Problem\GoodflagApiCouldNotDownloadEvidenceCertificateProblem;
use MaarchCourrier\ExternalSignatureBook\Domain\Goodflag\Problem\GoodflagApiCouldNotRetrieveContactsProblem;
use MaarchCourrier\ExternalSignatureBook\Domain\Goodflag\Problem\GoodflagConfigNotFoundProblem;
use MaarchCourrier\ExternalSignatureBook\Domain\Goodflag\Problem\GoodFlagExternalSignatureBookIsNotEnabledProblem;
use MaarchCourrier\ExternalSignatureBook\Domain\Goodflag\Problem\GoodflagApiCouldNotRetrieveUsersProblem;
use MaarchCourrier\ExternalSignatureBook\Domain\Goodflag\Problem\GoodflagApiCouldNotRetrieveWebhookEventProblem;
use MaarchCourrier\ExternalSignatureBook\Domain\Goodflag\Problem\GoodflagApiCouldNotRetrieveWebhookProblem;
use MaarchCourrier\ExternalSignatureBook\Domain\Goodflag\Problem\GoodflagApiCouldNotRetrieveWorkflowProblem;

class GoodflagApiServiceMock implements GoodflagApiServiceInterface
{
    private GoodflagConfigInterface $goodflagConfig;
    public ?string $curlRequestCreateWorkflowError = null;
    public ?string $curlRequestRetrieveContactError = null;
    public ?string $curlRequestRetrieveUserError = null;
    public ?string $curlRequestRetrieveWebhookEventError = null;
    public ?string $curlRequestRetrieveWorkflowError = null;
    public ?string $curlRequestBlobError = null;
    public ?string $curlRequestPartError = null;
    public ?string $curlRequestWebhookError = null;
    public ?string $curlRequestWebhookErrorDownloadCertificate = null;
    public ?GoodflagWorkflowInterface $workflowCreated = null;
    public bool $blobCreated = false;
    public bool $partCreated = false;
    public int $nbPartToSign = 0;
    public int $nbPartAnnex = 0;
    public bool $workflowStarted = false;
    public bool $ownerUpdated = false;
    public bool $doesConfigExist = true;
    public bool $isEnabled = true;
    public bool $webhookCreated = false;
    public bool $workflowArchived = false;
    public bool $webhookExists = false;
    public array $webhookEvent = [];
    public array $currentWorkflow = [];

    public function getName(): string
    {
        return 'Goodflag';
    }

    /**
     * @return $this
     * @throws GoodFlagExternalSignatureBookIsNotEnabledProblem
     * @throws GoodflagConfigNotFoundProblem
     */
    public function loadConfig(): GoodflagApiServiceMock
    {
        if (!$this->doesConfigExist) {
            throw new GoodflagConfigNotFoundProblem();
        }
        if (!$this->isEnabled) {
            throw new GoodFlagExternalSignatureBookIsNotEnabledProblem();
        }
        $this->goodflagConfig = (new GoodflagConfig())
            ->setUrl('https://urlGoodflag.com')
            ->setAccessToken("act_accessTokenContent")
            ->setOptions([
                "optionOtp"              => true,
                "invitePeriod"           => 86400000,
                "validityPeriod"         => 604800000,
                "workflowStoppedStatus"  => "REJ_SIGN",
                "workflowFinishedStatus" => "EENV"
            ]);
        return $this;
    }

    public function getConfig(): GoodflagConfigInterface
    {
        return $this->goodflagConfig;
    }

    public function retrieveSignatureProfiles(): array
    {
        return [
            [
                "created"                  => 1752835112514,
                "documentType"             => "pdf",
                "forceScrollDocument"      => false,
                "id"                       => "qsdfgh-jklm",
                "isDefault"                => false,
                "isDisabled"               => false,
                "name"                     => "PADES HHR",
                "pdfDefaultSignatureImage" => "",
                "pdfVisibleSignatureMode"  => "allowed",
                "signatureType"            => "pades",
                "tenantId"                 => "ten_azertyuiop",
                "updated"                  => 1752835112514,
                "userGriffOverrideEnabled" => false,
                "visual"                   => [
                    "allowVisual" => false
                ]
            ],
            [
                "created"                  => 1700498313764,
                "documentType"             => "pdf",
                "forceScrollDocument"      => true,
                "id"                       => "sip_BZinET7ifDRDSPjk53mzh7Tk",
                "isDefault"                => true,
                "isDisabled"               => false,
                "name"                     => "Signature PAdES ( visualisation obligatoire )",
                "pdfSignatureImageHeight"  => 75.0,
                "pdfSignatureImageText"    => "Signé électroniquement par {{signerName}}\nLe {{date format='dd/MM/yyyy à HH:mm'}}",
                "pdfSignatureImageWidth"   => 132.0,
                "pdfVisibleSignatureMode"  => "noImage",
                "signatureType"            => "pades",
                "tenantId"                 => "ten_azertyuiop",
                "updated"                  => 1750339873021,
                "userGriffOverrideEnabled" => false,
                "visual"                   => [
                    "allowVisual" => false
                ]
            ],
            [
                "created"                   => 1700499900481,
                "documentType"              => "pdf",
                "forceScrollDocument"       => true,
                "id"                        => "sip_CKgxCcMLyT2MMNaMT4wUZSad",
                "isDefault"                 => true,
                "isDisabled"                => false,
                "name"                      => "PAdES (visu non obligatoire)",
                "pdfSignatureImageHeight"   => 90.0,
                "pdfSignatureImageText"     => "Signé électroniquement par {{signerName}}\nLe {{date format='dd/MM/yyyy à HH:mm'}}{{#if signerOrganizationTitle}}\nFonction : {{signerOrganizationTitle}}{{/if}}{{#if signerOrganization}}\nSociété : {{signerOrganization}}{{/if}}",
                "pdfSignatureImageTextFont" => "Arial",
                "pdfSignatureImageTextSize" => 14.0,
                "pdfSignatureImageWidth"    => 137.0,
                "pdfVisibleSignatureMode"   => "allowed",
                "signatureType"             => "pades",
                "tenantId"                  => "ten_azertyuiop",
                "updated"                   => 1748417339987,
                "userGriffOverrideEnabled"  => false,
                "visual"                    => [
                    "allowVisual" => false
                ]
            ],
            [
                "created"                           => 1741682986437,
                "documentType"                      => "word",
                "forceScrollDocument"               => true,
                "id"                                => "sip_rgrfqforlblisbf",
                "isDefault"                         => false,
                "isDisabled"                        => false,
                "name"                              => "XAdES",
                "signaturePolicyDigestAlgorithmKey" => "SHA256",
                "signaturePolicyDigestValueBase64"  => "blablabldbezbfirlvflr",
                "signaturePolicyId"                 => "1.2.250.1.115.200.300.4",
                "signaturePolicyUri"                => "https://test.fr/toto.pdf",
                "signatureType"                     => "xadesDetached",
                "tenantId"                          => "ten_azertyuiop",
                "updated"                           => 1741682986437,
                "userGriffOverrideEnabled"          => false,
                "visual"                            => [
                    "allowVisual" => false
                ]
            ],
            [
                "created"                   => 1700499938801,
                "documentType"              => "word",
                "forceScrollDocument"       => true,
                "id"                        => "sip_MxcShStCtpbGGvAE7hgJHYAg",
                "isDefault"                 => true,
                "isDisabled"                => false,
                "name"                      => "WORD (obligatoire)",
                "pdfDefaultSignatureImage"  => "",
                "pdfSignatureImageText"     => "Signé électroniquement par {{signerName}}\nLe {{date format='dd/MM/yyyy à HH:mm'}}{{#if signerOrganizationTitle}}\nFonction : {{signerOrganizationTitle}}{{/if}}{{#if signerOrganization}}\nSociété : {{signerOrganization}}{{/if}}",
                "pdfSignatureImageTextSize" => 12.0,
                "pdfVisibleSignatureMode"   => "noImage",
                "signatureType"             => "pades",
                "tenantId"                  => "ten_azertyuiop",
                "updated"                   => 1741682934412,
                "visual"                    => [
                    "allowVisual" => false
                ]
            ],
            [
                "created"                   => 1732638288899,
                "documentType"              => "excel",
                "forceScrollDocument"       => true,
                "id"                        => "sip_GsMSk1QxEmAho5th52rWXYSb",
                "isDefault"                 => false,
                "isDisabled"                => true,
                "name"                      => "Excel - DISABLED",
                "pdfSignatureImageText"     => "Signé électroniquement par {{signerName}}\nLe {{date format='dd/MM/yyyy à HH:mm'}}{{#if signerOrganizationTitle}}",
                "pdfSignatureImageTextSize" => 8.0,
                "pdfVisibleSignatureMode"   => "allowed",
                "signatureType"             => "pades",
                "tenantId"                  => "ten_azertyuiop",
                "updated"                   => 1732638288899,
                "visual"                    => [
                    "allowVisual" => false
                ]
            ]
        ];
    }

    public function retrieveConsentPages(): array
    {
        return [
            [
                "allowOrganization"        => true,
                "authenticateUser"         => false,
                "clientId"                 => "julianaTest01Local",
                "created"                  => 1700498314342,
                "emUrl"                    => "https://sgs-em-test01.sunnystamp.com/",
                "hideDownloads"            => false,
                "hideMobileQrCode"         => true,
                "id"                       => "azerty-uiop",
                "isDisabled"               => false,
                "keystoreTypes"            => [
                    "PKCS11"
                ],
                "logoResourceId"           => "res_EmGGVR1qecDAxyMcnVWwLzbt",
                "name"                     => "Signature qualifiée Locale (token ou carte à puce)",
                "primaryColor"             => "",
                "sharedPassphrase"         => "****************",
                "signingMode"              => "local",
                "stepType"                 => "signature",
                "strictCertificateControl" => false,
                "tenantId"                 => "ten_5Q7zXYfHM3xTM9iPP91bEmtK",
                "tsaUrl"                   => "https://tsa.sunnystamp.com/tsa",
                "updated"                  => 1752675507484
            ],
            [
                "allowOrganization" => false,
                "authenticateUser"  => false,
                "clientId"          => "julianaTest01EmailSeal",
                "created"           => 1700498314112,
                "emUrl"             => "https://sgs-em-test01.sunnystamp.com/",
                "hideDownloads"     => false,
                "hideMobileQrCode"  => true,
                "id"                => "cop_Kp3CqJUozfv7dpWoW9boxnG2",
                "isCountryRequired" => false,
                "isDisabled"        => false,
                "logoResourceId"    => "res_5gYvnuW1oU9d9e8yySps3KUw",
                "name"              => "signature simple OTP Email",
                "primaryColor"      => "#5393e0",
                "sharedPassphrase"  => "****************",
                "signingMode"       => "server",
                "stepType"          => "signature",
                "tenantId"          => "ten_5Q7zXYfHM3xTM9iPP91bEmtK",
                "tsaUrl"            => "https://tsa.sunnystamp.com/tsa",
                "updated"           => 1748600700041,
                "verifyEmail"       => true,
                "verifyPhoneNumber" => false
            ],
            [
                "allowOrganization" => false,
                "authenticateUser"  => false,
                "clientId"          => "julianaTest01SansAuth",
                "created"           => 1748360405285,
                "emUrl"             => "https://sgs-em-test01.sunnystamp.com/",
                "hideDownloads"     => false,
                "hideMobileQrCode"  => true,
                "id"                => "cop_MN7FarAegJZzmjGPDE1skP8m",
                "isCountryRequired" => false,
                "isDisabled"        => false,
                "name"              => "Signature avancée sans Auth",
                "primaryColor"      => "",
                "sharedPassphrase"  => "****************",
                "signingMode"       => "server",
                "stepType"          => "signature",
                "tenantId"          => "ten_5Q7zXYfHM3xTM9iPP91bEmtK",
                "tsaUrl"            => "https://tsa.sunnystamp.com/tsa",
                "updated"           => 1748360421667,
                "verifyEmail"       => false,
                "verifyPhoneNumber" => false
            ],
            [
                "allowOrganization" => false,
                "authenticateUser"  => false,
                "created"           => 1700498314486,
                "hideDownloads"     => false,
                "hideMobileQrCode"  => true,
                "id"                => "cop_NGRAC8xiyrfYg9f1b96qEjJ7",
                "isDisabled"        => false,
                "logoResourceId"    => "res_F4j5HeRASKXsTdwxQKj4QFE1",
                "name"              => "Validation",
                "primaryColor"      => "#6b2dfb",
                "sharedPassphrase"  => "****************",
                "stepType"          => "approval",
                "tenantId"          => "ten_5Q7zXYfHM3xTM9iPP91bEmtK",
                "updated"           => 1741698006113
            ],
            [
                "allowOrganization" => false,
                "authenticateUser"  => false,
                "clientId"          => "julianaTest01FranceConnect",
                "created"           => 1700498314234,
                "emUrl"             => "https://sgs-em-test01.sunnystamp.com/",
                "hideDownloads"     => false,
                "hideMobileQrCode"  => true,
                "id"                => "cop_GTiB2hchGTSwjn9pNK5XrRWq",
                "isCountryRequired" => false,
                "isDisabled"        => false,
                "logoResourceId"    => "res_8GFz9bmD5kp4Li5CW4ckVmbp",
                "name"              => "signature avancée FranceConnect",
                "primaryColor"      => "#6f33fe",
                "sharedPassphrase"  => "****************",
                "signingMode"       => "server",
                "stepType"          => "signature",
                "tenantId"          => "ten_5Q7zXYfHM3xTM9iPP91bEmtK",
                "tsaUrl"            => "https://tsa.sunnystamp.com/tsa",
                "updated"           => 1741697983978,
                "verifyEmail"       => false,
                "verifyPhoneNumber" => false
            ],
            [
                "allowOrganization" => false,
                "authenticateUser"  => false,
                "clientId"          => "julianaTest01Etsi",
                "created"           => 1700498314167,
                "emUrl"             => "https://sgs-em-test01.sunnystamp.com/",
                "hideDownloads"     => false,
                "hideMobileQrCode"  => true,
                "id"                => "cop_CK8WUzNKthkRkSPoFbg5Aeqw",
                "isCountryRequired" => false,
                "isDisabled"        => false,
                "logoResourceId"    => "res_Mt9svSPwWQCJxcC8qVcePBNy",
                "name"              => "Signature avancée avec vérif PI (ETSI)",
                "primaryColor"      => "",
                "sharedPassphrase"  => "****************",
                "signingMode"       => "server",
                "stepType"          => "signature",
                "tenantId"          => "ten_5Q7zXYfHM3xTM9iPP91bEmtK",
                "tsaUrl"            => "https://tsa.sunnystamp.com/tsa",
                "updated"           => 1709108474743,
                "verifyEmail"       => false,
                "verifyPhoneNumber" => true
            ],
            [
                "allowOrganization" => false,
                "authenticateUser"  => false,
                "clientId"          => "julianaTest01Email",
                "created"           => 1700498314044,
                "emUrl"             => "https://sgs-em-test01.sunnystamp.com/",
                "hideDownloads"     => false,
                "hideMobileQrCode"  => true,
                "id"                => "cop_83kSfLBqCPcpbNZinnipfZrn",
                "isCountryRequired" => false,
                "isDisabled"        => false,
                "logoResourceId"    => "res_89tWfDSHKU4GysPmfLZGSHDp",
                "name"              => "Signature avancée OTP Email",
                "primaryColor"      => "",
                "sharedPassphrase"  => "****************",
                "signingMode"       => "server",
                "stepType"          => "signature",
                "tenantId"          => "ten_5Q7zXYfHM3xTM9iPP91bEmtK",
                "tsaUrl"            => "https://tsa.sunnystamp.com/tsa",
                "updated"           => 1709108450615,
                "verifyEmail"       => true,
                "verifyPhoneNumber" => false
            ],
            [
                "allowOrganization" => false,
                "authenticateUser"  => false,
                "clientId"          => "julianaTest01SMS",
                "created"           => 1700498314395,
                "emUrl"             => "https://sgs-em-test01.sunnystamp.com/",
                "hideDownloads"     => false,
                "hideMobileQrCode"  => true,
                "id"                => "cop_LJh6rTz2PhJoUtoRB4dMRAb2",
                "isCountryRequired" => false,
                "isDisabled"        => false,
                "logoResourceId"    => "res_LqXN2YSL79FyaEKeMfU5XUTW",
                "name"              => "signature avancée OTP SMS",
                "primaryColor"      => "",
                "sharedPassphrase"  => "****************",
                "signingMode"       => "server",
                "stepType"          => "signature",
                "tenantId"          => "ten_5Q7zXYfHM3xTM9iPP91bEmtK",
                "tsaUrl"            => "https://tsa.sunnystamp.com/tsa",
                "updated"           => 1709050404098,
                "verifyEmail"       => false,
                "verifyPhoneNumber" => true
            ],
            [
                "allowOrganization" => false,
                "authenticateUser"  => false,
                "clientId"          => "julianaTest01SMSSealing",
                "created"           => 1700498314447,
                "emUrl"             => "https://sgs-em-test01.sunnystamp.com/",
                "hideDownloads"     => false,
                "hideMobileQrCode"  => true,
                "id"                => "cop_JUzppcfSvvmoHtSwjKQ6WnX3",
                "isCountryRequired" => false,
                "isDisabled"        => false,
                "logoResourceId"    => "res_9bZ5M7oH1kbhLJLRPqq6LZJJ",
                "name"              => "signature simple OTP SMS",
                "primaryColor"      => "",
                "sharedPassphrase"  => "****************",
                "signingMode"       => "server",
                "stepType"          => "signature",
                "tenantId"          => "ten_5Q7zXYfHM3xTM9iPP91bEmtK",
                "tsaUrl"            => "https://tsa.sunnystamp.com/tsa",
                "updated"           => 1709050393157,
                "verifyEmail"       => false,
                "verifyPhoneNumber" => true
            ],
            [
                "allowOrganization" => false,
                "authenticateUser"  => false,
                "clientId"          => "julianaTest01Idp",
                "created"           => 1700498314288,
                "emUrl"             => "https://sgs-em-test01.sunnystamp.com/",
                "hideDownloads"     => false,
                "hideMobileQrCode"  => true,
                "id"                => "cop_JkYyf5F6ovPxQ5ANtpsTDGw6",
                "isCountryRequired" => false,
                "isDisabled"        => false,
                "logoResourceId"    => "res_2ABNgykiGTqp9iCyJijwkTEk",
                "name"              => "signature avancée SSO",
                "primaryColor"      => "",
                "sharedPassphrase"  => "****************",
                "signingMode"       => "server",
                "stepType"          => "signature",
                "tenantId"          => "ten_5Q7zXYfHM3xTM9iPP91bEmtK",
                "tsaUrl"            => "https://tsa.sunnystamp.com/tsa",
                "updated"           => 1709050381799,
                "verifyEmail"       => false,
                "verifyPhoneNumber" => false
            ]
        ];
    }

    public function setCurrentUserInformations(): void
    {
        $returnCurlRequest = [
            "approveAllowed"             => true,
            "comanageAllowed"            => false,
            "comments"                   => "",
            "country"                    => "FR",
            "created"                    => 1749632650721,
            "email"                      => "mc-test@maarch92.onmicrosoft.com",
            "firstName"                  => "Test",
            "groupId"                    => "grp_5oUfNyGfuWJUZoefYNQWmfDA",
            "id"                         => "usr_currentUserId",
            "isDisabled"                 => false,
            "lastLogin"                  => 1755509546117,
            "lastName"                   => "Maarch",
            "name"                       => "Test Maarch",
            "organizationTitles"         => [],
            "phoneNumber"                => "",
            "signAllowed"                => true,
            "subject"                    => "a403c783-1686-4a7c-9767-61336efebcf5",
            "tenantId"                   => "ten_currentUserTenantId",
            "updated"                    => 1755509546117,
            "userGroupedInvitationsMode" => true,
            "viewAuthorizedGroups"       => [
                "grp_5oUfNyGfuWJUZoefYNQWmfDA"
            ]
        ];

        $this->goodflagConfig->setUsrId($returnCurlRequest['id']);
        $this->goodflagConfig->setTenantId($returnCurlRequest['tenantId']);
    }

    /**
     * @param GoodflagWorkflowInterface $workflow
     * @return array
     * @throws GoodflagApiCouldNotCreateWorkflowProblem
     */
    public function createWorkflow(GoodflagWorkflowInterface $workflow): array
    {
        if (!empty($this->curlRequestCreateWorkflowError)) {
            throw new GoodflagApiCouldNotCreateWorkflowProblem(
                $this->curlRequestCreateWorkflowError,
                400
            );
        }

        $this->workflowCreated = $workflow;

        return [
            'id'   => 'wfl_cree_test_id',
            'name' => 'Workflow test',
        ];
    }

    /**
     * @param string|null $search
     * @return array
     * @throws GoodflagApiCouldNotRetrieveUsersProblem
     */
    public function retrieveUsers(?string $search): array
    {
        if (!empty($this->curlRequestRetrieveUserError)) {
            throw new GoodflagApiCouldNotRetrieveUsersProblem(
                $this->curlRequestRetrieveUserError,
                400
            );
        }
        return [
            [
                "approveAllowed"             => true,
                "comanageAllowed"            => false,
                "comments"                   => "",
                "country"                    => "FR",
                "created"                    => 1749632650721,
                "email"                      => "mailUser1@toto.fr",
                "firstName"                  => "PrénomUser1",
                "groupId"                    => "grp_groupIdA",
                "id"                         => "usr_UserId1",
                "isDisabled"                 => false,
                "lastLogin"                  => 1756478843142,
                "lastName"                   => "NomUser1",
                "name"                       => "PrénomUser1 NomUser1",
                "organizationTitles"         => [],
                "phoneNumber"                => "",
                "signAllowed"                => true,
                "subject"                    => "subject-id-1",
                "tenantId"                   => "ten_currentTenantId",
                "updated"                    => 1756478843142,
                "userGroupedInvitationsMode" => true,
                "viewAuthorizedGroups"       => [
                    "grp_groupIdA"
                ]
            ],
            [
                "approveAllowed"             => true,
                "comanageAllowed"            => true,
                "comments"                   => "",
                "country"                    => "FR",
                "created"                    => 1750769698939,
                "email"                      => "mailUser2@toto.fr",
                "firstName"                  => "PrénomUser2",
                "groupId"                    => "grp_groupIdB",
                "id"                         => "usr_UserId2",
                "isDisabled"                 => false,
                "lastLogin"                  => 1751527600579,
                "lastName"                   => "NomUser2",
                "name"                       => "PrénomUser2 NomUser2",
                "organizationTitles"         => [],
                "phoneNumber"                => "",
                "signAllowed"                => true,
                "subject"                    => "subject-id-2",
                "tenantId"                   => "ten_currentTenantId",
                "updated"                    => 1751527600579,
                "userGroupedInvitationsMode" => true,
                "viewAuthorizedGroups"       => [
                    "grp_groupIdB"
                ]
            ]
        ];
    }

    /**
     * @param string|null $search
     * @return array
     * @throws GoodflagApiCouldNotRetrieveContactsProblem
     */
    public function retrieveContacts(?string $search): array
    {
        if (!empty($this->curlRequestRetrieveContactError)) {
            throw new GoodflagApiCouldNotRetrieveContactsProblem(
                $this->curlRequestRetrieveContactError,
                400
            );
        }
        return [
            [
                "comments"    => "",
                "country"     => "FR",
                "created"     => 1754488730764,
                "email"       => "contact1@mail.fr",
                "firstName"   => "PrenomContact1",
                "id"          => "con_contactId1",
                "lastName"    => "NOMCONTACT1",
                "name"        => "PrenomContact1 NOMCONTACT1",
                "phoneNumber" => "",
                "tenantId"    => "ten_currentTenantId",
                "updated"     => 1754648808226,
                "userId"      => "usr_currentUserId"
            ],
            [
                "comments"    => "",
                "country"     => "FR",
                "created"     => 1754575878580,
                "email"       => "contact2@mail.fr",
                "firstName"   => "PrenomContact2",
                "id"          => "con_contactId2",
                "lastName"    => "NOMCONTACT2",
                "name"        => "PrenomContact2 NOMCONTACT2",
                "phoneNumber" => "",
                "tenantId"    => "ten_currentTenantId",
                "updated"     => 1754575878580,
                "userId"      => "usr_currentUserId"
            ]
        ];
    }

    public function startWorkflow(GoodflagWorkflowInterface $workflow): array
    {
        $this->workflowStarted = true;
        return [];
    }

    public function updateWorkflowOwner(GoodflagWorkflowInterface $workflow): array
    {
        $this->ownerUpdated = true;
        return [];
    }

    /**
     * @throws GoodflagApiCouldNotCreateBlobProblem
     */
    public function createDocumentBlob(
        GoodflagWorkflowInterface $workflow,
        string $documentPath
    ): array {
        if (!empty($this->curlRequestBlobError)) {
            throw new GoodflagApiCouldNotCreateBlobProblem(
                $this->curlRequestBlobError,
                400
            );
        }

        $this->blobCreated = true;

        return [
            "hash"       => "bSvmZldvO4hK9UF/0+C5QNHB7jyE/agprUMdSGfSYHA=",
            "id"         => "blb_cree_id",
            "tenantId"   => "ten_exempletenantId",
            "workflowId" => "wfl_cree_test_id"
        ];
    }

    /**
     * @throws GoodflagApiCouldNotCreatePartsProblem
     */
    public function createDocumentPart(
        GoodflagWorkflowInterface $workflow,
        GoodflagInstanceConfigInterface $templateGoodflag,
        string $blobId,
        string $documentFilename,
        bool $isAnnexDocument
    ): array {
        if (!empty($this->curlRequestPartError)) {
            throw new GoodflagApiCouldNotCreatePartsProblem(
                $this->curlRequestPartError,
                400
            );
        }

        $this->partCreated = true;

        if ($isAnnexDocument) {
            $this->nbPartAnnex++;
        } else {
            $this->nbPartToSign++;
        }

        return [
            "documents" => [
                [
                    "id" => "doc_iddocumentgoodflag"
                ]
            ]
        ];
    }

    public function addSignaturePositionsToDocumentPart(
        string $documentId,
        array $signaturePositions
    ): bool {
        // TODO: Implement addSignaturePositionsToDocumentPart() method.
        return true;
    }

    /**
     * @throws GoodflagApiCouldNotRetrieveContactsProblem
     */
    public function retrieveSpecificContact(string $contactId): array
    {
        if (!empty($this->curlRequestRetrieveContactError)) {
            throw new GoodflagApiCouldNotRetrieveContactsProblem(
                $this->curlRequestRetrieveContactError,
                400
            );
        }

        return [
            "comments"    => "",
            "country"     => "FR",
            "created"     => 1754488730764,
            "email"       => "contact@email.com",
            "firstName"   => "PrénomContact",
            "id"          => $contactId,
            "lastName"    => "NOMCONTACT",
            "name"        => "PrénomContact NOMCONTACT",
            "phoneNumber" => "",
            "tenantId"    => "ten_exempletenantId",
            "updated"     => 1754648808226,
            "userId"      => "usr_exempleUsrId"
        ];
    }

    /**
     * @throws GoodflagApiCouldNotRetrieveUsersProblem
     */
    public function retrieveSpecificUser(string $userId): array
    {
        if (!empty($this->curlRequestRetrieveUserError)) {
            throw new GoodflagApiCouldNotRetrieveUsersProblem(
                $this->curlRequestRetrieveUserError,
                400
            );
        }

        return [
            "approveAllowed"             => true,
            "comanageAllowed"            => false,
            "comments"                   => "",
            "country"                    => "FR",
            "created"                    => 1749632650721,
            "email"                      => "mailUser@mail.fr",
            "firstName"                  => "PrenomUser",
            "groupId"                    => "grp_currentGroupId",
            "id"                         => "usr_recipientUserId",
            "isDisabled"                 => false,
            "lastLogin"                  => 1756889870541,
            "lastName"                   => "NomUser",
            "name"                       => "PrenomUser NomUser",
            "organizationTitles"         => [],
            "phoneNumber"                => "",
            "signAllowed"                => true,
            "subject"                    => "current-subject-id",
            "tenantId"                   => "ten_currentTenantId",
            "updated"                    => 1756889870541,
            "userGroupedInvitationsMode" => true,
            "viewAuthorizedGroups"       => [
                "grp_currentGroupId"
            ]
        ];
    }

    public function createNewUser(UserInterface $user): string
    {
        return '';
    }

    public function archiveWorkflow(GoodflagWorkflowInterface $workflow): array
    {
        $this->workflowArchived = true;
        return [];
    }


    /**
     * @throws GoodflagApiCouldNotRetrieveWorkflowProblem
     */
    public function retrieveWorkflow(string $workflowId): array
    {
        if (!empty($this->curlRequestRetrieveWorkflowError)) {
            throw new GoodflagApiCouldNotRetrieveWorkflowProblem(
                $this->curlRequestRetrieveWorkflowError,
                400
            );
        }
        return $this->currentWorkflow;
    }

    public function createWebhook(string $endPoint, array $notifiedEvents): array
    {
        $this->webhookCreated = true;
        return [];
    }

    /**
     * @param string $search
     * @return bool
     * @throws GoodflagApiCouldNotRetrieveWebhookProblem
     */
    public function isWebhookExists(string $search): bool
    {
        if (!empty($this->curlRequestWebhookError)) {
            throw new GoodflagApiCouldNotRetrieveWebhookProblem(
                $this->curlRequestWebhookError,
                400
            );
        }
        return $this->webhookExists;
    }

    /**
     * @throws GoodflagApiCouldNotRetrieveWebhookEventProblem
     */
    public function retrieveWebhookEvent(string $webhookEventId): array
    {
        if (!empty($this->curlRequestRetrieveWebhookEventError)) {
            throw new GoodflagApiCouldNotRetrieveWebhookEventProblem(
                $this->curlRequestRetrieveWebhookEventError,
                400
            );
        }
        return $this->webhookEvent;
    }

    public function downloadDocuments(GoodflagWorkflowInterface $workflow): string
    {
        // TODO: Implement downloadDocuments() method.
        return "";
    }

    /**
     * @throws GoodflagApiCouldNotDownloadEvidenceCertificateProblem
     */
    public function downloadEvidenceCertificate(GoodflagWorkflowInterface $workflow): string
    {
        if (!empty($this->curlRequestWebhookErrorDownloadCertificate)) {
            throw new GoodflagApiCouldNotDownloadEvidenceCertificateProblem(
                $this->curlRequestWebhookErrorDownloadCertificate,
                400
            );
        }

        return "content_certificate";
    }

    public function retrieveDocument(string $documentId): array
    {
        return [
            "confidentiality"      => false,
            "created"              => 1756384833060,
            "displayedParts"       => [
                [
                    "contentType" => "application/pdf",
                    "filename"    => "pj_file.pdf",
                    "hash"        => "4cqgVy3lS63DDLHW0HcekVEHh6Vjpf5Bq4AHddlA9Xs=",
                    "isOriginal"  => false,
                    "size"        => 267331
                ]
            ],
            "groupId"              => "grp_currentGroupId",
            "id"                   => "doc_document_id",
            "orderIndex"           => 1,
            "parts"                => [
                [
                    "contentType" => "application/pdf",
                    "filename"    => "pj_file.pdf",
                    "hash"        => "4cqgVy3lS63DDLHW0HcekVEHh6Vjpf5Bq4AHddlA9Xs=",
                    "isOriginal"  => false,
                    "size"        => 267331
                ]
            ],
            "signatureProfileId"   => "sip_currentSignatureProfileId",
            "tenantId"             => "ten_currentTenantId",
            "updated"              => 1756384887315,
            "userId"               => "usr_currentUserId",
            "viewAuthorizedGroups" => [
                "grp_currentGroupId"
            ],
            "viewAuthorizedUsers"  => [],
            "workflowId"           => "wfl_workflow_id",
            "workflowName"         => "Current Workflow Name"
        ];
    }

    public function downloadDocumentPart(string $documentId, string $hashPart): string
    {
        return "content_signed_of_part";
    }

    public function fetchDocumentWorkflow(MainResourceInterface|AttachmentInterface $resource): array
    {
        // TODO: Implement fetchDocumentWorkflow() method.
        return [];
    }
}
