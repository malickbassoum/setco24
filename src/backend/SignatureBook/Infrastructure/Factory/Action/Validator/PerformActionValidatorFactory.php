<?php

/**
 * Copyright Maarch since 2008 under licence GPLv3.
 * See LICENCE.txt file at the root folder for more details.
 * This file is part of Maarch software.
 *
 */

/**
 * @brief Perform Action Validator Factory class
 * @author dev@maarch.org
 */

namespace MaarchCourrier\SignatureBook\Infrastructure\Factory\Action\Validator;

use MaarchCourrier\Basket\Infrastructure\Repository\BasketRepository;
use MaarchCourrier\Basket\Infrastructure\Repository\RedirectBasketRepository;
use MaarchCourrier\Basket\Infrastructure\Service\BasketClauseService;
use MaarchCourrier\Group\Infrastructure\Repository\GroupRepository;
use MaarchCourrier\MainResource\Infrastructure\Repository\MainResourceRepository;
use MaarchCourrier\SignatureBook\Application\Action\Validator\PerformActionValidator;
use MaarchCourrier\SignatureBook\Infrastructure\Repository\VisaWorkflowRepository;
use MaarchCourrier\User\Infrastructure\Repository\UserRepository;
use MaarchCourrier\User\Infrastructure\UserFactory;

class PerformActionValidatorFactory
{
    public function create(): PerformActionValidator
    {
        return new PerformActionValidator(
            new BasketRepository(),
            new BasketClauseService(),
            new GroupRepository(),
            new MainResourceRepository(new UserRepository()),
            new VisaWorkflowRepository(new UserFactory()),
            new RedirectBasketRepository()
        );
    }
}
