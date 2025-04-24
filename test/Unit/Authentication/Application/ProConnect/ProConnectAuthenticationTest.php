<?php

/**
 * Copyright Maarch since 2008 under licence GPLv3.
 * See LICENCE.txt file at the root folder for more details.
 * This file is part of Maarch software.
 *
 */

/**
 * @brief ProConnect Authentication Test class
 * @author dev@maarch.org
 */

namespace MaarchCourrier\Tests\Unit\Authentication\Application\ProConnect;

use MaarchCourrier\Authentication\Application\ProConnect\ProConnectAuthentication;
use MaarchCourrier\Authentication\Application\ProConnect\ProConnectConfiguration;
use MaarchCourrier\Authentication\Domain\ProConnect\Problem\AuthorizationCodeIsEmptyProblem;
use MaarchCourrier\Authentication\Domain\ProConnect\Problem\NoMatchingUserFoundProblem;
use MaarchCourrier\Authentication\Domain\ProConnect\Problem\NonceParameterIsEmptyProblem;
use MaarchCourrier\Authentication\Domain\ProConnect\Problem\NoUniqueUserMailProblem;
use MaarchCourrier\Authentication\Domain\ProConnect\Problem\ProConnectConfigNotFoundProblem;
use MaarchCourrier\Authentication\Domain\ProConnect\Problem\ProConnectCouldNotGenerateTokenProblem;
use MaarchCourrier\Authentication\Domain\ProConnect\Problem\ProConnectCouldNotRetrieveUserInfosProblem;
use MaarchCourrier\Authentication\Domain\ProConnect\Problem\ProConnectInvalidTokenProblem;
use MaarchCourrier\Authentication\Domain\ProConnect\Problem\ProConnectIsDisabledProblem;
use MaarchCourrier\Tests\Unit\Authentication\Mock\ProConnect\ProConnectApiServiceMock;
use MaarchCourrier\Tests\Unit\Core\Mock\ConfigurationRepositoryMock;
use MaarchCourrier\Tests\Unit\User\Mock\UserRepositoryMock;
use PHPUnit\Framework\TestCase;
use Psr\Log\NullLogger;

class ProConnectAuthenticationTest extends TestCase
{
    public ConfigurationRepositoryMock $configurationRepositoryMock;
    public ProConnectApiServiceMock $proConnectApiServiceMock;
    public UserRepositoryMock $userRepositoryMock;
    public ProConnectAuthentication $proConnectAuthentication;
    public ?string $authorizationCode;
    public ?string $nonce;

    public function setUp(): void
    {
        $this->configurationRepositoryMock = new ConfigurationRepositoryMock();
        $this->proConnectApiServiceMock = new ProConnectApiServiceMock();
        $this->userRepositoryMock = new UserRepositoryMock();

        $logger = new NullLogger();
        $proConnectConfiguration = new ProConnectConfiguration($this->configurationRepositoryMock);

        $this->proConnectAuthentication = new ProConnectAuthentication(
            $logger,
            $proConnectConfiguration,
            $this->proConnectApiServiceMock,
            $this->userRepositoryMock
        );

        $this->authorizationCode = "authorizationCodeTest";
        $this->nonce = "nonceTest";
        $this->proConnectApiServiceMock->tokenValidity = true;

        $this->configurationRepositoryMock->configurationValue = [
            'enabled'      => true,
            'url'          => 'fca.integ01.dev-agentconnect.fr',
            'clientId'     => 'testClientId',
            'clientSecret' => 'testClientSecret'
        ];
    }

    /**
     * @return void
     * @throws AuthorizationCodeIsEmptyProblem
     * @throws NoMatchingUserFoundProblem
     * @throws NoUniqueUserMailProblem
     * @throws NonceParameterIsEmptyProblem
     * @throws ProConnectConfigNotFoundProblem
     * @throws ProConnectInvalidTokenProblem
     * @throws ProConnectIsDisabledProblem
     */
    public function testCannotExecuteIfAuthorizationCodeDontExist(): void
    {
        $this->authorizationCode = null;

        $this->expectException(AuthorizationCodeIsEmptyProblem::class);
        $this->proConnectAuthentication->execute($this->authorizationCode, $this->nonce);
    }

    /**
     * @return void
     * @throws AuthorizationCodeIsEmptyProblem
     * @throws NoMatchingUserFoundProblem
     * @throws NoUniqueUserMailProblem
     * @throws NonceParameterIsEmptyProblem
     * @throws ProConnectConfigNotFoundProblem
     * @throws ProConnectInvalidTokenProblem
     * @throws ProConnectIsDisabledProblem
     */
    public function testCannotExecuteIfNonceParameterDontExist(): void
    {
        $this->nonce = null;

        $this->expectException(NonceParameterIsEmptyProblem::class);
        $this->proConnectAuthentication->execute($this->authorizationCode, $this->nonce);
    }

    /**
     * @return void
     * @throws AuthorizationCodeIsEmptyProblem
     * @throws NoMatchingUserFoundProblem
     * @throws NoUniqueUserMailProblem
     * @throws NonceParameterIsEmptyProblem
     * @throws ProConnectConfigNotFoundProblem
     * @throws ProConnectInvalidTokenProblem
     * @throws ProConnectIsDisabledProblem
     */
    public function testCannotExecuteIfGenerationTokenFail(): void
    {
        $this->proConnectApiServiceMock->errorOnTokenGeneration = true;

        $this->expectException(ProConnectCouldNotGenerateTokenProblem::class);
        $this->proConnectAuthentication->execute($this->authorizationCode, $this->nonce);
    }

    /**
     * @return void
     * @throws AuthorizationCodeIsEmptyProblem
     * @throws NoMatchingUserFoundProblem
     * @throws NoUniqueUserMailProblem
     * @throws NonceParameterIsEmptyProblem
     * @throws ProConnectConfigNotFoundProblem
     * @throws ProConnectInvalidTokenProblem
     * @throws ProConnectIsDisabledProblem
     */
    public function testCannotExecuteIfAccessTokenIsNotValid(): void
    {
        $this->proConnectApiServiceMock->tokenValidity = false;

        $this->expectException(ProConnectInvalidTokenProblem::class);
        $this->proConnectAuthentication->execute($this->authorizationCode, $this->nonce);
    }

    /**
     * @return void
     * @throws AuthorizationCodeIsEmptyProblem
     * @throws NoMatchingUserFoundProblem
     * @throws NoUniqueUserMailProblem
     * @throws NonceParameterIsEmptyProblem
     * @throws ProConnectConfigNotFoundProblem
     * @throws ProConnectInvalidTokenProblem
     * @throws ProConnectIsDisabledProblem
     */
    public function testCannotExecuteIfGetUserInfosFail(): void
    {
        $this->proConnectApiServiceMock->errorOnGetUserInfos = true;

        $this->expectException(ProConnectCouldNotRetrieveUserInfosProblem::class);
        $this->proConnectAuthentication->execute($this->authorizationCode, $this->nonce);
    }

    /**
     * @return void
     * @throws AuthorizationCodeIsEmptyProblem
     * @throws NoMatchingUserFoundProblem
     * @throws NoUniqueUserMailProblem
     * @throws NonceParameterIsEmptyProblem
     * @throws ProConnectConfigNotFoundProblem
     * @throws ProConnectInvalidTokenProblem
     * @throws ProConnectIsDisabledProblem
     */
    public function testCannotExecuteIfMultipleUsersAreFound(): void
    {
        $this->userRepositoryMock->userLinkProConnectWithEmail = true;
        $this->userRepositoryMock->multiUsersWithSameEmail = true;

        $this->expectException(NoUniqueUserMailProblem::class);
        $this->proConnectAuthentication->execute($this->authorizationCode, $this->nonce);
    }

    /**
     * @return void
     * @throws AuthorizationCodeIsEmptyProblem
     * @throws NoMatchingUserFoundProblem
     * @throws NoUniqueUserMailProblem
     * @throws NonceParameterIsEmptyProblem
     * @throws ProConnectConfigNotFoundProblem
     * @throws ProConnectInvalidTokenProblem
     * @throws ProConnectIsDisabledProblem
     */
    public function testCannotExecuteIfNoUsersAreFound(): void
    {
        $this->userRepositoryMock->userLinkProConnectWithEmail = false;
        $this->userRepositoryMock->userLinkProConnectWithSub = false;

        $this->expectException(NoMatchingUserFoundProblem::class);
        $this->proConnectAuthentication->execute($this->authorizationCode, $this->nonce);
    }

    /**
     * @return void
     * @throws AuthorizationCodeIsEmptyProblem
     * @throws NoMatchingUserFoundProblem
     * @throws NoUniqueUserMailProblem
     * @throws NonceParameterIsEmptyProblem
     * @throws ProConnectConfigNotFoundProblem
     * @throws ProConnectInvalidTokenProblem
     * @throws ProConnectIsDisabledProblem
     */
    public function testCanExecuteIfOnlyUserFoundByEmail(): void
    {
        $this->userRepositoryMock->userLinkProConnectWithEmail = true;
        $this->userRepositoryMock->userLinkProConnectWithSub = false;
        $this->userRepositoryMock->multiUsersWithSameEmail = false;

        $user = $this->proConnectAuthentication->execute($this->authorizationCode, $this->nonce);

        $this->assertNotEmpty($user);

        $this->assertSame($this->userRepositoryMock->user->getMail(), $user->getMail());
        $this->assertSame($this->userRepositoryMock->user->getLogin(), $user->getLogin());
    }

    /**
     * @return void
     * @throws AuthorizationCodeIsEmptyProblem
     * @throws NoMatchingUserFoundProblem
     * @throws NoUniqueUserMailProblem
     * @throws NonceParameterIsEmptyProblem
     * @throws ProConnectConfigNotFoundProblem
     * @throws ProConnectInvalidTokenProblem
     * @throws ProConnectIsDisabledProblem
     */
    public function testCanExecuteIfOnlyUserFoundBySub(): void
    {
        $this->userRepositoryMock->userLinkProConnectWithEmail = false;
        $this->userRepositoryMock->userLinkProConnectWithSub = true;
        $this->userRepositoryMock->multiUsersWithSameEmail = false;

        $user = $this->proConnectAuthentication->execute($this->authorizationCode, $this->nonce);

        $this->assertNotEmpty($user);

        $this->assertSame($this->userRepositoryMock->user->getMail(), $user->getMail());
        $this->assertSame($this->userRepositoryMock->user->getLogin(), $user->getLogin());
    }

    /**
     * @return void
     * @throws AuthorizationCodeIsEmptyProblem
     * @throws NoMatchingUserFoundProblem
     * @throws NoUniqueUserMailProblem
     * @throws NonceParameterIsEmptyProblem
     * @throws ProConnectConfigNotFoundProblem
     * @throws ProConnectInvalidTokenProblem
     * @throws ProConnectIsDisabledProblem
     */
    public function testCannotExecuteIfProConnectConfigurationNotFound(): void
    {
        $this->configurationRepositoryMock->doesExist = false;

        $this->expectException(ProConnectConfigNotFoundProblem::class);
        $this->proConnectAuthentication->execute($this->authorizationCode, $this->nonce);
    }

    /**
     * @return void
     * @throws AuthorizationCodeIsEmptyProblem
     * @throws NoMatchingUserFoundProblem
     * @throws NoUniqueUserMailProblem
     * @throws NonceParameterIsEmptyProblem
     * @throws ProConnectConfigNotFoundProblem
     * @throws ProConnectInvalidTokenProblem
     * @throws ProConnectIsDisabledProblem
     */
    public function testCannotExecuteIfProConnectIsNotEnabled(): void
    {
        $this->configurationRepositoryMock->configurationValue = [
            'enabled'      => false,
            'url'          => 'fca.integ01.dev-agentconnect.fr',
            'clientId'     => 'testClientId',
            'clientSecret' => 'testClientSecret'
        ];

        $this->expectException(ProConnectIsDisabledProblem::class);
        $this->proConnectAuthentication->execute($this->authorizationCode, $this->nonce);
    }

    /**
     * @throws NoMatchingUserFoundProblem
     * @throws AuthorizationCodeIsEmptyProblem
     * @throws NonceParameterIsEmptyProblem
     * @throws ProConnectInvalidTokenProblem
     * @throws ProConnectConfigNotFoundProblem
     * @throws ProConnectIsDisabledProblem
     * @throws NoUniqueUserMailProblem
     */
    public function testCanGetIdTokenOnExecutionSuccess(): void {
        $this->userRepositoryMock->userLinkProConnectWithEmail = false;
        $this->userRepositoryMock->userLinkProConnectWithSub = true;
        $this->userRepositoryMock->multiUsersWithSameEmail = false;

        $user = $this->proConnectAuthentication->execute($this->authorizationCode, $this->nonce);
        $this->assertNotEmpty($user);

        $idToken = $this->proConnectAuthentication->getIdToken();
        $this->assertSame($this->proConnectApiServiceMock->idToken, $idToken);
    }
}
