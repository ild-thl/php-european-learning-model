<?php

declare(strict_types=1);

namespace IsyThl\EuropeanLearningModel\Tests\Core;

use IsyThl\EuropeanLearningModel\Core\Agent;
use IsyThl\EuropeanLearningModel\Exception\InvalidCredentialException;
use IsyThl\EuropeanLearningModel\Tests\Support\SerializationAssertions;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class AgentTest extends TestCase {
    use SerializationAssertions;

    /** @return array<string, array{0: array<string, mixed>}> */
    public static function validTargets(): array {
        return [
            'with label' => [[
                'id' => 'urn:epass:agent:1',
                'type' => 'Agent',
                'prefLabel' => ['en' => ['Grace Hopper']],
                'identifier' => [[
                    'id' => 'https://example.test/instructors/grace-hopper',
                    'type' => 'Identifier',
                    'notation' => 'Instructor profile',
                ]],
                'altLabel' => [['en' => ['Amazing Grace']]],
                'groupMemberOf' => [[
                    'id' => 'urn:epass:group:agent',
                    'type' => 'Group',
                    'prefLabel' => ['en' => ['Engineering team']],
                ]],
            ]],
            'minimal' => [[
                'id' => 'urn:epass:agent:2',
                'type' => 'Agent',
            ]],
        ];
    }

    /** @return array<string, array{0: array<string, mixed>, 1: class-string<\Throwable>}> */
    public static function invalidTargets(): array {
        return [
            'wrong type' => [
                ['id' => 'urn:epass:agent:1', 'type' => 'Person'],
                InvalidCredentialException::class,
            ],
            'missing id' => [
                ['type' => 'Agent'],
                InvalidCredentialException::class,
            ],
        ];
    }

    /** @param array<string, mixed> $expected */
    #[DataProvider('validTargets')]
    public function testValidTargetsRoundTripThroughArrayAndJson(array $expected): void {
        $this->assertArrayRoundTrip($expected, [Agent::class, 'fromArray']);
        $this->assertJsonRoundTrip(
            $expected,
            [Agent::class, 'fromArray'],
            static fn (object $object): array => $object->toArray(),
        );
    }

    /** @param array<string, mixed> $invalid */
    #[DataProvider('invalidTargets')]
    public function testInvalidTargetsAreRejected(array $invalid, string $expectedException): void {
        $this->expectException($expectedException);

        Agent::fromArray($invalid);
    }
}
