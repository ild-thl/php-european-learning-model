<?php

declare(strict_types=1);

namespace IsyThl\EuropeanLearningModel\Tests\Core;

use IsyThl\EuropeanLearningModel\Core\Group;
use IsyThl\EuropeanLearningModel\Exception\InvalidCredentialException;
use IsyThl\EuropeanLearningModel\Tests\Support\SerializationAssertions;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class GroupTest extends TestCase {
    use SerializationAssertions;

    /** @return array<string, array{0: array<string, mixed>}> */
    public static function validTargets(): array {
        return [
            'complete group with all supported member types' => [[
                'id' => 'urn:epass:group:1',
                'type' => 'Group',
                'prefLabel' => ['en' => ['Training team']],
                'altLabel' => [['de' => ['Schulungsteam']]],
                'dcType' => [[
                    'id' => 'http://example.test/group-type',
                    'type' => 'Concept',
                ]],
                'location' => [[
                    'id' => 'urn:epass:location:group',
                    'type' => 'Location',
                    'address' => [[
                        'id' => 'urn:epass:address:group',
                        'type' => 'Address',
                        'countryCode' => [
                            'id' => 'http://publications.europa.eu/resource/authority/country/DEU',
                            'type' => 'Concept',
                        ],
                    ]],
                ]],
                'additionalNote' => [[
                    'id' => 'urn:epass:note:group',
                    'type' => 'Note',
                    'noteLiteral' => ['en' => ['Core delivery team']],
                ]],
                'contactPoint' => [[
                    'id' => 'urn:epass:contactPoint:group',
                    'type' => 'ContactPoint',
                    'emailAddress' => [[
                        'id' => 'mailto:team@example.test',
                        'type' => 'Mailbox',
                    ]],
                ]],
                'member' => [
                    [
                        'id' => 'urn:epass:agent:group-member',
                        'type' => 'Agent',
                        'prefLabel' => ['en' => ['Training provider']],
                    ],
                    [
                        'id' => 'urn:epass:person:group-member',
                        'type' => 'Person',
                        'fullName' => ['en' => ['Ada Lovelace']],
                        'hasClaim' => [[
                            'id' => 'urn:epass:learningAchievement:group-member',
                            'type' => 'LearningAchievement',
                            'title' => ['en' => ['Mathematics']],
                            'awardedBy' => [
                                'id' => 'urn:epass:awardingProcess:group-member',
                                'type' => 'AwardingProcess',
                            ],
                            'specifiedBy' => [
                                'id' => 'urn:epass:learningAchievementSpecification:group-member',
                                'type' => 'LearningAchievementSpecification',
                                'title' => ['en' => ['Mathematics qualification']],
                            ],
                        ]],
                    ],
                    [
                        'id' => 'urn:epass:organisation:group-member',
                        'type' => 'Organisation',
                        'legalName' => ['en' => ['Example Institute']],
                        'location' => [[
                            'id' => 'urn:epass:location:organisation',
                            'type' => 'Location',
                            'address' => [[
                                'id' => 'urn:epass:address:organisation',
                                'type' => 'Address',
                                'countryCode' => [
                                    'id' => 'http://publications.europa.eu/resource/authority/country/DEU',
                                    'type' => 'Concept',
                                ],
                            ]],
                        ]],
                    ],
                ],
                'order' => 1,
            ]],
            'minimal group' => [[
                'id' => 'urn:epass:group:2',
                'type' => 'Group',
                'prefLabel' => ['en' => ['Review panel']],
            ]],
        ];
    }

    /** @return array<string, array{0: array<string, mixed>}> */
    public static function invalidTargets(): array {
        return [
            'missing preferred label' => [[
                'id' => 'urn:epass:group:1',
                'type' => 'Group',
            ]],
            'multiple preferred labels in one language' => [[
                'id' => 'urn:epass:group:1',
                'type' => 'Group',
                'prefLabel' => ['en' => ['First', 'Second']],
            ]],
            'preferred label repeated as alternative label' => [[
                'id' => 'urn:epass:group:1',
                'type' => 'Group',
                'prefLabel' => ['en' => ['Review panel']],
                'altLabel' => [['EN' => ['Review panel']]],
            ]],
            'unsupported member type' => [[
                'id' => 'urn:epass:group:1',
                'type' => 'Group',
                'prefLabel' => ['en' => ['Review panel']],
                'member' => [['id' => 'urn:epass:member:1', 'type' => 'Unknown']],
            ]],
            'non-positive order' => [[
                'id' => 'urn:epass:group:1',
                'type' => 'Group',
                'prefLabel' => ['en' => ['Review panel']],
                'order' => 0,
            ]],
        ];
    }

    /** @param array<string, mixed> $expected */
    #[DataProvider('validTargets')]
    public function testValidTargetsRoundTripThroughArrayAndJson(array $expected): void {
        $this->assertArrayRoundTrip($expected, [Group::class, 'fromArray']);
        $this->assertJsonRoundTrip(
            $expected,
            [Group::class, 'fromArray'],
            static fn (object $object): array => $object->toArray(),
        );
    }

    /** @param array<string, mixed> $invalid */
    #[DataProvider('invalidTargets')]
    public function testInvalidTargetsAreRejected(array $invalid): void {
        $this->expectException(InvalidCredentialException::class);

        Group::fromArray($invalid);
    }
}
