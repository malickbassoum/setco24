<?php

use MaarchCourrier\Core\Domain\Problem\ParameterStringCanNotBeEmptyProblem;

class LaunchLadProcess
{
    /**
     * @param  MercureServiceInterface  $mercureService
     */
    public function __construct(
        private readonly MercureServiceInterface $mercureService
    ) {
    }

    public function execute(string $base64FileContent, string $format, ?int $modelId): array
    {
        if (empty($base64FileContent)) {
            throw new ParameterStringCanNotBeEmptyProblem('base64FileContent');
        }

        if (empty($format)) {
            throw new ParameterStringCanNotBeEmptyProblem('format');
        }

        if ($this->mercureService->isEnabled($modelId)) {
            return $this->mercureService->processLad($base64FileContent, $format);
        }

        return [];
    }
}
