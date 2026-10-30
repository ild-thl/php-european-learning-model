<?php

declare(strict_types=1);

namespace IsyThl\EuropeanLearningModel\Core;

use IsyThl\EuropeanLearningModel\Edc\LearningEntitlement;
use IsyThl\EuropeanLearningModel\Exception\InvalidCredentialException;

final class RecognitionAgreement extends Entity {
    /**
     * @param list<WebResource>|null $supplementaryDocument
     * @param list<Organisation>|null $hostOrganisation
     * @param list<RecognitionAgreement>|null $relatedAgreement
     */
    public function __construct(
        string $id,
        public readonly Concept $dcType,
        public readonly ?Identifier $identifier = null,
        public readonly ?LocalizedString $title = null,
        public readonly ?Organisation $sendingOrganisation = null,
        public readonly ?LocalizedString $recognitionCondition = null,
        public readonly ?PeriodOfTime $recognitionPeriod = null,
        public readonly ?LocalizedString $returnCondition = null,
        public readonly ?LearningEntitlement $destinationEntitlement = null,
        public readonly ?LocalizedString $description = null,
        public readonly ?array $supplementaryDocument = null,
        public readonly ?array $hostOrganisation = null,
        public readonly ?array $relatedAgreement = null,
        public readonly ?int $order = null,
    ) {
        parent::__construct($id);
        ConceptAssertions::assertScheme($dcType, ElmVocabularySchemes::RECOGNITION_AGREEMENT, 'dcType');

        if ($this->order !== null && $this->order < 1) {
            throw new InvalidCredentialException('A recognition agreement order must be a positive integer.');
        }
    }

    /** @return array<string, mixed> */
    public function toArray(): array {
        $this->beginSerialization();

        try {
            $data = [
                'id' => $this->id,
                'type' => 'RecognitionAgreement',
            ];
            if ($this->identifier !== null) {
                $data['identifier'] = $this->identifier->toArray();
            }
            if ($this->title !== null) {
                $data['title'] = $this->title->toArray();
            }
            if ($this->sendingOrganisation !== null) {
                $data['sendingOrganisation'] = $this->sendingOrganisation->toArray();
            }
            if ($this->recognitionCondition !== null) {
                $data['recognitionCondition'] = $this->recognitionCondition->toArray();
            }
            if ($this->recognitionPeriod !== null) {
                $data['recognitionPeriod'] = $this->recognitionPeriod->toArray();
            }
            if ($this->returnCondition !== null) {
                $data['returnCondition'] = $this->returnCondition->toArray();
            }
            if ($this->destinationEntitlement !== null) {
                $data['destinationEntitlement'] = $this->destinationEntitlement->toArray();
            }
            $data['dcType'] = $this->dcType->toArray();
            if ($this->description !== null) {
                $data['description'] = $this->description->toArray();
            }
            if ($this->supplementaryDocument !== null) {
                $data['supplementaryDocument'] = array_map(
                    static fn (WebResource $document): array => $document->toArray(),
                    $this->supplementaryDocument,
                );
            }
            if ($this->hostOrganisation !== null) {
                $data['hostOrganisation'] = array_map(
                    static fn (Organisation $organisation): array => $organisation->toArray(),
                    $this->hostOrganisation,
                );
            }
            if ($this->relatedAgreement !== null) {
                $data['relatedAgreement'] = array_map(
                    static fn (self $agreement): array => $agreement->toArray(),
                    $this->relatedAgreement,
                );
            }
            if ($this->order !== null) {
                $data['order'] = $this->order;
            }

            return $data;
        } finally {
            $this->endSerialization();
        }
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self {
        if (($data['type'] ?? null) !== 'RecognitionAgreement') {
            throw new InvalidCredentialException('Data is not a RecognitionAgreement.');
        }
        if (!isset($data['id'])) {
            throw new InvalidCredentialException('A recognition agreement requires an id.');
        }
        if (!isset($data['dcType'])) {
            throw new InvalidCredentialException('A recognition agreement requires a dcType.');
        }

        return new self(
            $data['id'],
            Concept::fromArray($data['dcType']),
            isset($data['identifier']) ? self::identifierFromArray($data['identifier']) : null,
            isset($data['title']) ? LocalizedString::fromArray($data['title']) : null,
            isset($data['sendingOrganisation']) ? Organisation::fromArray($data['sendingOrganisation']) : null,
            isset($data['recognitionCondition']) ? LocalizedString::fromArray($data['recognitionCondition']) : null,
            isset($data['recognitionPeriod']) ? PeriodOfTime::fromArray($data['recognitionPeriod']) : null,
            isset($data['returnCondition']) ? LocalizedString::fromArray($data['returnCondition']) : null,
            isset($data['destinationEntitlement']) ? LearningEntitlement::fromArray($data['destinationEntitlement']) : null,
            isset($data['description']) ? LocalizedString::fromArray($data['description']) : null,
            isset($data['supplementaryDocument']) ? array_map(
                static fn (array $document): WebResource => WebResource::fromArray($document),
                $data['supplementaryDocument'],
            ) : null,
            isset($data['hostOrganisation']) ? array_map(
                static fn (array $organisation): Organisation => Organisation::fromArray($organisation),
                $data['hostOrganisation'],
            ) : null,
            isset($data['relatedAgreement']) ? array_map(
                static fn (array $agreement): self => self::fromArray($agreement),
                $data['relatedAgreement'],
            ) : null,
            isset($data['order']) ? $data['order'] : null,
        );
    }

    /** @param array<string, mixed> $data */
    private static function identifierFromArray(array $data): Identifier {
        return match ($data['type'] ?? null) {
            'Identifier' => Identifier::fromArray($data),
            'LegalIdentifier' => LegalIdentifier::fromArray($data),
            default => throw new InvalidCredentialException('A recognition agreement identifier must be an Identifier or LegalIdentifier.'),
        };
    }
}
