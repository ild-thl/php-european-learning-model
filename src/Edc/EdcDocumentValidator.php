<?php

declare(strict_types=1);

namespace IsyThl\EuropeanLearningModel\Edc;

use InvalidArgumentException;
use IsyThl\EuropeanLearningModel\Core\Validation\ProfileResourceRegistryInterface;
use IsyThl\EuropeanLearningModel\Core\Validation\StandardsValidationResult;
use IsyThl\EuropeanLearningModel\Core\Validation\StandardsValidatorInterface;
use IsyThl\EuropeanLearningModel\Exception\InvalidCredentialException;

final class EdcDocumentValidator {

    private readonly CredentialDocumentValidator $validator;

    public function __construct(
        private readonly EdcProfile $profile = EdcProfile::GENERIC_FULL,
        private readonly ?StandardsValidatorInterface $standardsValidator = null,
        private readonly ?ProfileResourceRegistryInterface $profileResources = null,
    ) {
        if (($standardsValidator === null) !== ($profileResources === null)) {
            throw new InvalidArgumentException('Standards validation requires both a validator and profile resources.');
        }

        $this->validator = new CredentialDocumentValidator($profile->value);
    }

    /** @param array<string, mixed> $document */
    public function validate(array $document): void {
        $this->validator->validate($document);
        $this->validateStandards(json_encode($document, JSON_THROW_ON_ERROR | JSON_UNESCAPED_SLASHES));
    }

    public function validateJson(string $json): void {
        $this->validator->validateJson($json);
        $this->validateStandards($json);
    }

    public function profile(): EdcProfile {
        return $this->profile;
    }

    private function validateStandards(string $document): void {
        if ($this->standardsValidator === null || $this->profileResources === null) {
            return;
        }

        $result = $this->standardsValidator->validate(
            $document,
            $this->profileResources->get($this->profile->resourceName()),
        );
        if (! $result->valid) {
            throw new InvalidCredentialException(self::formatErrors($result));
        }
    }

    private static function formatErrors(StandardsValidationResult $result): string {
        if ($result->errors === []) {
            return 'EDC SHACL validation failed without a diagnostic.';
        }

        return 'EDC SHACL validation failed: ' . implode('; ', $result->errors);
    }
}
