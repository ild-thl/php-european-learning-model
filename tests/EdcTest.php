<?php

declare(strict_types=1);

namespace IsyThl\EuropeanLearningModel\Tests;

use DateTimeImmutable;
use IsyThl\EuropeanLearningModel\Core\Address;
use IsyThl\EuropeanLearningModel\Core\Concept;
use IsyThl\EuropeanLearningModel\Core\ConceptScheme;
use IsyThl\EuropeanLearningModel\Core\ElmVocabularySchemes;
use IsyThl\EuropeanLearningModel\Core\LegalIdentifier;
use IsyThl\EuropeanLearningModel\Core\LocalizedString;
use IsyThl\EuropeanLearningModel\Core\Location;
use IsyThl\EuropeanLearningModel\Core\Organisation;
use IsyThl\EuropeanLearningModel\Core\Validation\InMemoryProfileResourceRegistry;
use IsyThl\EuropeanLearningModel\Core\Validation\StandardsValidationResult;
use IsyThl\EuropeanLearningModel\Core\Validation\StandardsValidatorInterface;
use IsyThl\EuropeanLearningModel\Edc\Claim;
use IsyThl\EuropeanLearningModel\Edc\Credential;
use IsyThl\EuropeanLearningModel\Edc\CredentialSubject;
use IsyThl\EuropeanLearningModel\Edc\DisplayParameter;
use IsyThl\EuropeanLearningModel\Edc\EdcDocumentValidator;
use IsyThl\EuropeanLearningModel\Edc\EdcProfile;
use PHPUnit\Framework\TestCase;

final class EdcTest extends TestCase {

    public function test_profiles_expose_pinned_schema_and_resource_identity(): void {
        self::assertSame(
            'http://data.europa.eu/snb/model/ap/edc-generic-no-cv',
            EdcProfile::GENERIC_NO_CV->value,
        );
        self::assertSame('EDC-generic-no-cv.rdf', EdcProfile::GENERIC_NO_CV->resourceName());
        self::assertSame('EDC-generic-full.rdf', EdcProfile::GENERIC_FULL->resourceName());
    }

    public function test_no_cv_validator_accepts_a_valid_no_cv_document(): void {
        $document = $this->fixture();
        $document['credentialSchema']['id'] = EdcProfile::GENERIC_NO_CV->value;

        $validator = new EdcDocumentValidator(EdcProfile::GENERIC_NO_CV);
        $validator->validate($document);

        self::assertSame(EdcProfile::GENERIC_NO_CV, $validator->profile());
    }

    public function test_profile_validator_rejects_document_with_wrong_schema(): void {
        $this->expectExceptionMessage('Credential schema has an unsupported identifier.');

        (new EdcDocumentValidator(EdcProfile::GENERIC_NO_CV))->validate($this->fixture());
    }

    public function test_profile_validator_runs_standards_validation_against_selected_profile_resource(): void {
        $document = $this->fixture();
        $document['credentialSchema']['id'] = EdcProfile::GENERIC_NO_CV->value;
        $capturedDocument = null;
        $capturedResource = null;
        $standardsValidator = new class ($capturedDocument, $capturedResource) implements StandardsValidatorInterface
        {
            public function __construct(private mixed &$document, private mixed &$resource) {
            }

            public function validate(string $document, string $profileResource): StandardsValidationResult {
                $this->document = $document;
                $this->resource = $profileResource;

                return StandardsValidationResult::valid();
            }
        };
        $profileResources = new InMemoryProfileResourceRegistry([
            EdcProfile::GENERIC_NO_CV->resourceName() => 'pinned-shacl-profile',
        ]);
        $validator = new EdcDocumentValidator(EdcProfile::GENERIC_NO_CV, $standardsValidator, $profileResources);

        $validator->validate($document);

        self::assertSame(json_encode($document, JSON_THROW_ON_ERROR | JSON_UNESCAPED_SLASHES), $capturedDocument);
        self::assertSame('pinned-shacl-profile', $capturedResource);
    }

    public function test_profile_validator_rejects_standards_validation_failure(): void {
        $standardsValidator = new class implements StandardsValidatorInterface
        {
            public function validate(string $document, string $profileResource): StandardsValidationResult {
                return StandardsValidationResult::invalid(['credentialSubject.hasClaim is required']);
            }
        };
        $profileResources = new InMemoryProfileResourceRegistry([
            EdcProfile::GENERIC_FULL->resourceName() => 'pinned-shacl-profile',
        ]);
        $validator = new EdcDocumentValidator(EdcProfile::GENERIC_FULL, $standardsValidator, $profileResources);

        $this->expectExceptionMessage('EDC SHACL validation failed: credentialSubject.hasClaim is required');
        $validator->validateJson(json_encode($this->fixture(), JSON_THROW_ON_ERROR));
    }

    public function test_profile_validator_requires_standards_validator_and_resources_together(): void {
        $this->expectExceptionMessage('Standards validation requires both a validator and profile resources.');

        new EdcDocumentValidator(EdcProfile::GENERIC_FULL, new class implements StandardsValidatorInterface
        {
            public function validate(string $document, string $profileResource): StandardsValidationResult {
                return StandardsValidationResult::valid();
            }
        });
    }

    public function test_credential_rejects_organisation_without_eidas_legal_identifier_as_issuer(): void {
        $this->expectExceptionMessage('A credential issuer requires an eIDAS legal identifier.');

        $this->createCredential(new Organisation(
            'issuer-1',
            new LocalizedString(['en' => 'Issuer']),
            [$this->location()],
        ));
    }

    public function test_credential_accepts_organisation_with_eidas_legal_identifier_as_issuer(): void {
        $issuer = new Organisation(
            'issuer-1',
            new LocalizedString(['en' => 'Issuer']),
            [$this->location()],
            eidasIdentifier: new LegalIdentifier(
                'legal-identifier-1',
                'DE-123',
                new Concept('country-DE'),
            ),
        );

        self::assertSame($issuer->toArray(), $this->createCredential($issuer)->toArray()['issuer']);
    }

    public function test_credential_deserialization_requires_plural_credential_profiles(): void {
        $document = $this->fixture();
        $document['credentialProfile'] = $document['credentialProfiles'][0];
        unset($document['credentialProfiles']);

        $this->expectExceptionMessage('Credential is missing a credential profile.');
        Credential::fromArray($document);
    }

    /** @return array<string, mixed> */
    private function fixture(): array {
        $subject = new CredentialSubject(
            'subject-1',
            [new class ('claim-1') extends Claim
            {
                public function toArray(): array {
                    return ['id' => $this->id, 'type' => 'Claim'];
                }

                public static function fromArray(array $data): self {
                    return new self($data['id']);
                }
            }],
            new LocalizedString(['en' => 'Ada']),
            new LocalizedString(['en' => 'Lovelace']),
            new LocalizedString(['en' => 'Ada Lovelace']),
        );
        $language = new Concept(
            'http://publications.europa.eu/resource/authority/language/ENG',
            new LocalizedString(['en' => 'English']),
            new ConceptScheme(ElmVocabularySchemes::LANGUAGE),
            'language',
        );

        return (new Credential(
            'credential-1',
            $subject,
            new DisplayParameter('display-1', $language, $language, new LocalizedString(['en' => 'Title'])),
            new DateTimeImmutable('2024-01-01T00:00:00+00:00'),
        ))->toArray();
    }

    private function createCredential(Organisation $issuer): Credential {
        $language = new Concept(
            'http://publications.europa.eu/resource/authority/language/ENG',
            new LocalizedString(['en' => 'English']),
            new ConceptScheme(ElmVocabularySchemes::LANGUAGE),
            'language',
        );

        return new Credential(
            'credential-1',
            new CredentialSubject(
                'subject-1',
                [new class ('claim-1') extends Claim
                {
                    public function toArray(): array {
                        return ['id' => $this->id, 'type' => 'Claim'];
                    }

                    public static function fromArray(array $data): self {
                        return new self($data['id']);
                    }
                }],
            ),
            new DisplayParameter('display-1', $language, $language, new LocalizedString(['en' => 'Title'])),
            new DateTimeImmutable('2024-01-01T00:00:00+00:00'),
            issuer: $issuer,
        );
    }

    private function location(): Location {
        return new Location(
            'location-1',
            [new Address('address-1', new Concept('country-DE'))],
        );
    }
}
