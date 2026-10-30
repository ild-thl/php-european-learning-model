<?php

declare(strict_types=1);

namespace IsyThl\EuropeanLearningModel\Tests\Core;

use IsyThl\EuropeanLearningModel\Core\ElmVocabularySchemes;
use IsyThl\EuropeanLearningModel\Core\RecognitionAgreement;
use IsyThl\EuropeanLearningModel\Exception\InvalidCredentialException;
use IsyThl\EuropeanLearningModel\Tests\Support\SerializationAssertions;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class RecognitionAgreementTest extends TestCase {
    use SerializationAssertions;

    /** @return array<string, array{0: array<string, mixed>}> */
    public static function validTargets(): array {
        $type = [
            'id' => 'urn:epass:recognition-agreement-type:mobility',
            'type' => 'Concept',
            'inScheme' => [
                'id' => ElmVocabularySchemes::RECOGNITION_AGREEMENT,
                'type' => 'ConceptScheme',
            ],
            'prefLabel' => ['en' => ['Mobility agreement']],
            'notation' => 'mobility',
        ];

        return [
            'complete agreement' => [[
                'id' => 'urn:epass:recognition-agreement:1',
                'type' => 'RecognitionAgreement',
                'identifier' => [
                    'id' => 'urn:epass:identifier:agreement',
                    'type' => 'Identifier',
                    'notation' => 'RA-2025-01',
                ],
                'title' => ['en' => ['Learning mobility agreement']],
                'sendingOrganisation' => [
                    'id' => 'urn:epass:organisation:sending',
                    'type' => 'Organisation',
                    'legalName' => ['en' => ['Sending School']],
                    'location' => [[
                        'id' => 'urn:epass:location:sending',
                        'type' => 'Location',
                        'address' => [[
                            'id' => 'urn:epass:address:sending',
                            'type' => 'Address',
                            'countryCode' => ['id' => 'urn:country:DE', 'type' => 'Concept'],
                        ]],
                    ]],
                ],
                'recognitionCondition' => ['en' => ['Complete the agreed learning outcomes.']],
                'recognitionPeriod' => [
                    'id' => 'urn:epass:period:recognition',
                    'type' => 'PeriodOfTime',
                    'startDate' => '2025-02-01T00:00:00Z',
                    'endDate' => '2025-03-01T00:00:00Z',
                ],
                'returnCondition' => ['en' => ['Complete any missed coursework.']],
                'destinationEntitlement' => [
                    'id' => 'urn:epass:learning-entitlement:destination',
                    'type' => 'LearningEntitlement',
                    'title' => ['en' => ['Continue in the next school year']],
                    'awardedBy' => [
                        'id' => 'urn:epass:awarding-process:destination',
                        'type' => 'AwardingProcess',
                    ],
                ],
                'dcType' => $type,
                'description' => ['en' => ['Agreement for the spring exchange.']],
                'supplementaryDocument' => [[
                    'id' => 'urn:epass:web-resource:agreement',
                    'type' => 'WebResource',
                    'contentUrl' => 'https://example.test/recognition-agreement',
                ]],
                'hostOrganisation' => [[
                    'id' => 'urn:epass:organisation:host',
                    'type' => 'Organisation',
                    'legalName' => ['en' => ['Host School']],
                    'location' => [[
                        'id' => 'urn:epass:location:host',
                        'type' => 'Location',
                        'address' => [[
                            'id' => 'urn:epass:address:host',
                            'type' => 'Address',
                            'countryCode' => ['id' => 'urn:country:FR', 'type' => 'Concept'],
                        ]],
                    ]],
                ]],
                'relatedAgreement' => [[
                    'id' => 'urn:epass:recognition-agreement:related',
                    'type' => 'RecognitionAgreement',
                    'dcType' => $type,
                ]],
                'order' => 1,
            ]],
            'minimal agreement' => [[
                'id' => 'urn:epass:recognition-agreement:2',
                'type' => 'RecognitionAgreement',
                'dcType' => $type,
            ]],
            'legal identifier' => [[
                'id' => 'urn:epass:recognition-agreement:3',
                'type' => 'RecognitionAgreement',
                'identifier' => [
                    'id' => 'urn:epass:legal-identifier:agreement',
                    'type' => 'LegalIdentifier',
                    'notation' => 'DE-RA-1',
                    'spatial' => ['id' => 'urn:country:DE', 'type' => 'Concept'],
                ],
                'dcType' => $type,
            ]],
        ];
    }

    /** @return array<string, array{0: array<string, mixed>}> */
    public static function invalidTargets(): array {
        return [
            'missing type' => [['id' => 'urn:epass:recognition-agreement:1']],
            'missing dcType' => [[
                'id' => 'urn:epass:recognition-agreement:1',
                'type' => 'RecognitionAgreement',
            ]],
            'wrong dcType scheme' => [[
                'id' => 'urn:epass:recognition-agreement:1',
                'type' => 'RecognitionAgreement',
                'dcType' => [
                    'id' => 'urn:epass:recognition-agreement-type:wrong',
                    'type' => 'Concept',
                    'inScheme' => ['id' => 'urn:other-scheme', 'type' => 'ConceptScheme'],
                ],
            ]],
            'unsupported identifier type' => [[
                'id' => 'urn:epass:recognition-agreement:1',
                'type' => 'RecognitionAgreement',
                'dcType' => [
                    'id' => 'urn:epass:recognition-agreement-type:mobility',
                    'type' => 'Concept',
                    'inScheme' => [
                        'id' => ElmVocabularySchemes::RECOGNITION_AGREEMENT,
                        'type' => 'ConceptScheme',
                    ],
                ],
                'identifier' => ['id' => 'urn:identifier:invalid', 'type' => 'Unknown'],
            ]],
            'non-positive order' => [[
                'id' => 'urn:epass:recognition-agreement:1',
                'type' => 'RecognitionAgreement',
                'dcType' => [
                    'id' => 'urn:epass:recognition-agreement-type:mobility',
                    'type' => 'Concept',
                    'inScheme' => [
                        'id' => ElmVocabularySchemes::RECOGNITION_AGREEMENT,
                        'type' => 'ConceptScheme',
                    ],
                ],
                'order' => 0,
            ]],
        ];
    }

    /** @param array<string, mixed> $expected */
    #[DataProvider('validTargets')]
    public function testValidTargetsRoundTripThroughArrayAndJson(array $expected): void {
        $this->assertArrayRoundTrip($expected, [RecognitionAgreement::class, 'fromArray']);
        $this->assertJsonRoundTrip(
            $expected,
            [RecognitionAgreement::class, 'fromArray'],
            static fn (object $object): array => $object->toArray(),
        );
    }

    /** @param array<string, mixed> $invalid */
    #[DataProvider('invalidTargets')]
    public function testInvalidTargetsAreRejected(array $invalid): void {
        $this->expectException(InvalidCredentialException::class);

        RecognitionAgreement::fromArray($invalid);
    }
}
