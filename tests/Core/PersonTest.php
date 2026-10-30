<?php

declare(strict_types=1);

namespace IsyThl\EuropeanLearningModel\Tests\Core;

use IsyThl\EuropeanLearningModel\Core\Person;
use IsyThl\EuropeanLearningModel\Exception\InvalidCredentialException;
use IsyThl\EuropeanLearningModel\Tests\Support\CredentialFixtures;
use IsyThl\EuropeanLearningModel\Tests\Support\SerializationAssertions;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class PersonTest extends TestCase {
    use SerializationAssertions;

    /** @return array<string, array{0: array<string, mixed>}> */
    public static function validTargets(): array {
        return [
            'default' => [
                [
                    'id' => 'urn:epass:person:1',
                    'type' => 'Person',
                    'fullName' => ['en' => ['Ana Andromeda']],
                    'familyName' => ['en' => ['Andromeda']],
                    'givenName' => ['en' => ['Ana']],
                    'birthName' => [['en' => ['Birthname']]],
                    'patronymicName' => [['en' => ['PatronymicName']]],
                    'identifier' => [[
                        'id' => 'urn:epass:identifier:4',
                        'type' => 'Identifier',
                        'notation' => '87654321',
                        'schemeName' => 'Student Card ID',
                    ]],
                    'nationalID' => [
                        'id' => 'urn:epass:legalIdentifier:3',
                        'type' => 'LegalIdentifier',
                        'notation' => 'IT-12345678',
                        'spatial' => [
                            'id' => 'http://publications.europa.eu/resource/authority/country/ITA',
                            'type' => 'Concept',
                            'inScheme' => [
                                'id' => 'http://publications.europa.eu/resource/authority/country',
                                'type' => 'ConceptScheme',
                            ],
                            'prefLabel' => ['en' => ['Italy']],
                            'notation' => 'country',
                        ],
                    ],
                    'dateOfBirth' => '1999-10-02T00:00:00Z',
                    'placeOfBirth' => [
                        'id' => 'urn:epass:location:2',
                        'type' => 'Location',
                        'address' => [[
                            'id' => 'urn:epass:address:4',
                            'type' => 'Address',
                            'countryCode' => [
                                'id' => 'http://publications.europa.eu/resource/authority/country/ITA',
                                'type' => 'Concept',
                                'inScheme' => [
                                    'id' => 'http://publications.europa.eu/resource/authority/country',
                                    'type' => 'ConceptScheme',
                                ],
                                'prefLabel' => ['en' => ['Italy']],
                                'notation' => 'country',
                            ],
                            'fullAddress' => [
                                'id' => 'urn:epass:note:8',
                                'type' => 'Note',
                                'noteLiteral' => ['en' => ['Rome']],
                            ],
                        ]],
                    ],
                    'gender' => [
                        'id' => 'http://publications.europa.eu/resource/authority/human-sex/FEMALE',
                        'type' => 'Concept',
                        'inScheme' => [
                            'id' => 'http://publications.europa.eu/resource/authority/human-sex',
                            'type' => 'ConceptScheme',
                        ],
                        'prefLabel' => ['en' => ['female']],
                        'notation' => 'human-sex',
                    ],
                    'location' => [
                        'id' => 'urn:epass:location:3',
                        'type' => 'Location',
                        'address' => [[
                            'id' => 'urn:epass:address:5',
                            'type' => 'Address',
                            'countryCode' => [
                                'id' => 'http://publications.europa.eu/resource/authority/country/ITA',
                                'type' => 'Concept',
                            ],
                        ]],
                    ],
                    'contactPoint' => [[
                        'id' => 'urn:epass:contactPoint:3',
                        'type' => 'ContactPoint',
                        'address' => [[
                            'id' => 'urn:epass:address:3',
                            'type' => 'Address',
                            'countryCode' => [
                                'id' => 'http://publications.europa.eu/resource/authority/country/ITA',
                                'type' => 'Concept',
                                'inScheme' => [
                                    'id' => 'http://publications.europa.eu/resource/authority/country',
                                    'type' => 'ConceptScheme',
                                ],
                                'prefLabel' => ['en' => ['Italy']],
                                'notation' => 'country',
                            ],
                            'fullAddress' => [
                                'id' => 'urn:epass:note:7',
                                'type' => 'Note',
                                'noteLiteral' => ['en' => ['Via da Vinci, 12, Rome']],
                            ],
                        ]],
                        'emailAddress' => [[
                            'id' => 'mailto:ana.andromeda@email.com',
                            'type' => 'Mailbox',
                        ]],
                        'description' => ['en' => ['Contact the instructor']],
                        'additionalNote' => [[
                            'id' => 'urn:epass:note:contact',
                            'type' => 'Note',
                            'noteLiteral' => ['en' => ['Weekdays']],
                        ]],
                        'phone' => [[
                            'id' => 'urn:epass:phone:1',
                            'type' => 'Phone',
                            'countryDialing' => '+49',
                            'areaDialing' => '30',
                            'phoneNumber' => '+493012345',
                            'dialNumber' => '12345',
                            'order' => 1,
                        ]],
                        'contactForm' => [[
                            'id' => 'urn:epass:form:1',
                            'type' => 'WebResource',
                            'contentUrl' => 'https://example.com/contact',
                        ]],
                        'order' => 1,
                    ]],
                    'memberOf' => [[
                        'id' => 'urn:epass:organisation:1',
                        'type' => 'Organisation',
                        'legalName' => ['en' => ['Example Organisation']],
                        'location' => [[
                            'id' => 'urn:epass:location:1',
                            'type' => 'Location',
                            'address' => [[
                                'id' => 'urn:epass:address:1',
                                'type' => 'Address',
                                'countryCode' => [
                                    'id' => 'http://publications.europa.eu/resource/authority/country/ITA',
                                    'type' => 'Concept',
                                ],
                            ]],
                        ]],
                    ]],
                    'citizenshipCountry' => [[
                        'id' => 'http://publications.europa.eu/resource/authority/country/ITA',
                        'type' => 'Concept',
                        'inScheme' => [
                            'id' => 'http://publications.europa.eu/resource/authority/country',
                            'type' => 'ConceptScheme',
                        ],
                        'prefLabel' => ['en' => ['Italy']],
                        'notation' => 'country',
                    ]],
                    'hasCredential' => [CredentialFixtures::validCredential()],
                    'hasFamilyRelationship' => [[
                        'id' => 'http://data.europa.eu/snb/family-relationship/c_2eae4440',
                        'type' => 'Concept',
                    ]],
                    'order' => 1,
                    'modified' => '2024-06-01T12:00:00Z',
                    'groupMemberOf' => [[
                        'id' => 'urn:epass:group:person',
                        'type' => 'Group',
                        'prefLabel' => ['en' => ['Review panel']],
                    ]],
                ],
            ],
            'minimal' => [
                [
                    'id' => 'urn:epass:person:1',
                    'type' => 'Person',
                ],
            ],
        ];
    }

    /** @return array<string, array{0: array<string, mixed>}> */
    public static function invalidTargets(): array {
        return [
            'missing type' => [
                ['id' => 'urn:epass:person:1'],
                InvalidCredentialException::class,
            ],
            'empty claims' => [
                ['id' => 'urn:epass:person:1', 'type' => 'Person', 'hasClaim' => []],
                InvalidCredentialException::class,
            ],
            'invalid phone type' => [
                [
                    'id' => 'urn:epass:person:1',
                    'type' => 'Person',
                    'contactPoint' => [[
                        'id' => 'urn:epass:contactPoint:1',
                        'type' => 'ContactPoint',
                        'phone' => [['id' => 'urn:epass:phone:1', 'type' => 'Unknown']],
                    ]],
                ],
                InvalidCredentialException::class,
            ],
        ];
    }

    /** @param array<string, mixed> $expected */
    #[DataProvider('validTargets')]
    public function testEachValidTargetRoundTripsThroughArrayDeserialization(array $expected): void {
        $this->assertArrayRoundTrip($expected, [Person::class, 'fromArray']);
    }

    /** @param array<string, mixed> $expected */
    #[DataProvider('validTargets')]
    public function testEachValidTargetRoundTripsThroughJsonEncoding(array $expected): void {
        $this->assertJsonRoundTrip(
            $expected,
            [Person::class, 'fromArray'],
            static fn (object $object): array => $object->toArray(),
        );
    }

    /** @param array<string, mixed> $invalid */
    #[DataProvider('invalidTargets')]
    public function testInvalidTargetsAreRejected(array $invalid, string $expectedException): void {
        $this->expectException($expectedException);

        Person::fromArray($invalid);
    }
}
