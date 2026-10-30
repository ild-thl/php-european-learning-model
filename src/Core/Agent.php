<?php

declare(strict_types=1);

namespace IsyThl\EuropeanLearningModel\Core;

use DateTimeImmutable;
use IsyThl\EuropeanLearningModel\Exception\InvalidCredentialException;

class Agent extends Entity {
    public function __construct(
        string $id,
        public readonly ?LocalizedString $prefLabel = null,
        /** @var list<Identifier|LegalIdentifier>|null */
        public readonly ?array $identifier = null,
        /** @var list<LocalizedString>|null */
        public readonly ?array $altLabel = null,
        /** @var list<Location>|null */
        public readonly ?array $location = null,
        /** @var list<ContactPoint>|null */
        public readonly ?array $contactPoint = null,
        /** @var list<Note>|null */
        public readonly ?array $additionalNote = null,
        public readonly ?int $order = null,
        public readonly ?DateTimeImmutable $modified = null,
        /** @var list<Group>|null */
        public readonly ?array $groupMemberOf = null,
    ) {
        parent::__construct($id);
    }

    /** @return array<string, mixed> */
    public function toArray(): array {
        $data = [
            'id' => $this->id,
            'type' => 'Agent',
        ];
        if ($this->prefLabel !== null) {
            $data['prefLabel'] = $this->prefLabel->toArray();
        }
        if ($this->identifier !== null) {
            $data['identifier'] = array_map(
                static fn (Identifier|LegalIdentifier $identifier): array => $identifier->toArray(),
                $this->identifier,
            );
        }
        if ($this->altLabel !== null) {
            $data['altLabel'] = array_map(
                static fn (LocalizedString $altLabel): array => $altLabel->toArray(),
                $this->altLabel,
            );
        }
        if ($this->location !== null) {
            $data['location'] = array_map(
                static fn (Location $location): array => $location->toArray(),
                $this->location,
            );
        }
        if ($this->contactPoint !== null) {
            $data['contactPoint'] = array_map(
                static fn (ContactPoint $contactPoint): array => $contactPoint->toArray(),
                $this->contactPoint,
            );
        }
        if ($this->additionalNote !== null) {
            $data['additionalNote'] = array_map(
                static fn (Note $note): array => $note->toArray(),
                $this->additionalNote,
            );
        }
        if ($this->order !== null) {
            $data['order'] = $this->order;
        }
        if ($this->modified !== null) {
            $data['modified'] = DateTimeFormatter::format($this->modified);
        }
        if ($this->groupMemberOf !== null) {
            $data['groupMemberOf'] = array_map(
                static fn (Group $group): array => $group->toArray(),
                $this->groupMemberOf,
            );
        }

        return $data;
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self {
        if (($data['type'] ?? null) !== 'Agent') {
            throw new InvalidCredentialException('Data is not an Agent.');
        }
        if (!isset($data['id'])) {
            throw new InvalidCredentialException('Agent is missing id.');
        }

        return new self(
            $data['id'],
            isset($data['prefLabel']) ? LocalizedString::fromArray($data['prefLabel']) : null,
            isset($data['identifier']) ? array_map(
                static fn (array $identifier): Identifier|LegalIdentifier => Identifier::fromArray($identifier),
                $data['identifier'],
            ) : null,
            isset($data['altLabel']) ? array_map(
                static fn (array $altLabel): LocalizedString => LocalizedString::fromArray($altLabel),
                $data['altLabel'],
            ) : null,
            isset($data['location']) ? array_map(
                static fn (array $location): Location => Location::fromArray($location),
                $data['location'],
            ) : null,
            isset($data['contactPoint']) ? array_map(
                static fn (array $contactPoint): ContactPoint => ContactPoint::fromArray($contactPoint),
                $data['contactPoint'],
            ) : null,
            isset($data['additionalNote']) ? array_map(
                static fn (array $note): Note => Note::fromArray($note),
                $data['additionalNote'],
            ) : null,
            isset($data['order']) ? (int) $data['order'] : null,
            isset($data['modified']) ? new DateTimeImmutable($data['modified']) : null,
            isset($data['groupMemberOf']) ? array_map(
                static fn (array $group): Group => Group::fromArray($group),
                $data['groupMemberOf'],
            ) : null,
        );
    }
}
