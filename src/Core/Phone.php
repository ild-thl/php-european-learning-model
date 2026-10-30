<?php

declare(strict_types=1);

namespace IsyThl\EuropeanLearningModel\Core;

use IsyThl\EuropeanLearningModel\Exception\InvalidCredentialException;

final class Phone extends Entity {
    public function __construct(
        string $id,
        public readonly ?string $countryDialing = null,
        public readonly ?string $areaDialing = null,
        public readonly ?string $phoneNumber = null,
        public readonly ?string $dialNumber = null,
        public readonly ?int $order = null,
    ) {
        parent::__construct($id);
    }

    /** @return array<string, mixed> */
    public function toArray(): array {
        $data = ['id' => $this->id, 'type' => 'Phone'];
        foreach (['countryDialing', 'areaDialing', 'phoneNumber', 'dialNumber', 'order'] as $property) {
            if ($this->$property !== null) {
                $data[$property] = $this->$property;
            }
        }

        return $data;
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self {
        if (!isset($data['id'], $data['type']) || $data['type'] !== 'Phone') {
            throw new InvalidCredentialException('Data is not a Phone.');
        }

        return new self(
            $data['id'],
            $data['countryDialing'] ?? null,
            $data['areaDialing'] ?? null,
            $data['phoneNumber'] ?? null,
            $data['dialNumber'] ?? null,
            $data['order'] ?? null,
        );
    }
}
