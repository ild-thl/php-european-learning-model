<?php

declare(strict_types=1);

namespace IsyThl\EuropeanLearningModel\Core;

use IsyThl\EuropeanLearningModel\Exception\InvalidCredentialException;

final class Group extends Entity {
    /**
     * @param list<LocalizedString>|null $altLabel
     * @param list<Concept>|null $dcType
     * @param list<Location>|null $location
     * @param list<Note>|null $additionalNote
     * @param list<ContactPoint>|null $contactPoint
     * @param list<Agent|Person|Organisation>|null $member
     */
    public function __construct(
        string $id,
        public readonly LocalizedString $prefLabel,
        public readonly ?array $altLabel = null,
        public readonly ?array $dcType = null,
        public readonly ?array $location = null,
        public readonly ?array $additionalNote = null,
        public readonly ?array $contactPoint = null,
        public readonly ?array $member = null,
        public readonly ?int $order = null,
    ) {
        parent::__construct($id);

        foreach ($this->prefLabel->toArray() as $values) {
            if (count($values) > 1) {
                throw new InvalidCredentialException('A group can have only one preferred label per language.');
            }
        }
        if ($this->order !== null && $this->order < 1) {
            throw new InvalidCredentialException('A group order must be a positive integer.');
        }
        if (
            $this->member !== null && array_filter(
                $this->member,
                static fn ($member): bool => !$member instanceof Agent && !$member instanceof Person && !$member instanceof Organisation,
            ) !== []
        ) {
            throw new InvalidCredentialException('A group member must be an Agent, Person, or Organisation.');
        }
        if ($this->altLabel !== null) {
            $preferredValues = self::localizedValues($this->prefLabel);
            foreach ($this->altLabel as $label) {
                if (!$label instanceof LocalizedString) {
                    throw new InvalidCredentialException('Group alternative labels must be localized strings.');
                }
                if (array_intersect($preferredValues, self::localizedValues($label)) !== []) {
                    throw new InvalidCredentialException('A group label cannot be both preferred and alternative.');
                }
            }
        }
    }

    /** @return array<string, mixed> */
    public function toArray(): array {
        $this->beginSerialization();

        try {
            $data = [
                'id' => $this->id,
                'type' => 'Group',
                'prefLabel' => $this->prefLabel->toArray(),
            ];
            if ($this->altLabel !== null) {
                $data['altLabel'] = array_map(
                    static fn (LocalizedString $label): array => $label->toArray(),
                    $this->altLabel,
                );
            }
            if ($this->dcType !== null) {
                $data['dcType'] = array_map(
                    static fn (Concept $type): array => $type->toArray(),
                    $this->dcType,
                );
            }
            if ($this->location !== null) {
                $data['location'] = array_map(
                    static fn (Location $location): array => $location->toArray(),
                    $this->location,
                );
            }
            if ($this->additionalNote !== null) {
                $data['additionalNote'] = array_map(
                    static fn (Note $note): array => $note->toArray(),
                    $this->additionalNote,
                );
            }
            if ($this->contactPoint !== null) {
                $data['contactPoint'] = array_map(
                    static fn (ContactPoint $contactPoint): array => $contactPoint->toArray(),
                    $this->contactPoint,
                );
            }
            if ($this->member !== null) {
                $data['member'] = array_map(
                    static fn (Agent|Person|Organisation $member): array => $member->toArray(),
                    $this->member,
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
        if (($data['type'] ?? null) !== 'Group') {
            throw new InvalidCredentialException('Data is not a Group.');
        }
        if (!isset($data['id'])) {
            throw new InvalidCredentialException('A group requires an id.');
        }
        if (!isset($data['prefLabel']) || !is_array($data['prefLabel'])) {
            throw new InvalidCredentialException('A group requires a preferred label.');
        }

        return new self(
            $data['id'],
            LocalizedString::fromArray($data['prefLabel']),
            isset($data['altLabel']) ? array_map(
                static fn (array $label): LocalizedString => LocalizedString::fromArray($label),
                $data['altLabel'],
            ) : null,
            isset($data['dcType']) ? array_map(
                static fn (array $type): Concept => Concept::fromArray($type),
                $data['dcType'],
            ) : null,
            isset($data['location']) ? array_map(
                static fn (array $location): Location => Location::fromArray($location),
                $data['location'],
            ) : null,
            isset($data['additionalNote']) ? array_map(
                static fn (array $note): Note => Note::fromArray($note),
                $data['additionalNote'],
            ) : null,
            isset($data['contactPoint']) ? array_map(
                static fn (array $contactPoint): ContactPoint => ContactPoint::fromArray($contactPoint),
                $data['contactPoint'],
            ) : null,
            isset($data['member']) ? array_map(
                static fn (array $member): Agent|Person|Organisation => self::memberFromArray($member),
                $data['member'],
            ) : null,
            isset($data['order']) ? $data['order'] : null,
        );
    }

    /** @param array<string, mixed> $data */
    private static function memberFromArray(array $data): Agent|Person|Organisation {
        return match ($data['type'] ?? null) {
            'Agent' => Agent::fromArray($data),
            'Person' => Person::fromArray($data),
            'Organisation' => Organisation::fromArray($data),
            default => throw new InvalidCredentialException('A group member must be an Agent, Person, or Organisation.'),
        };
    }

    /** @return list<string> */
    private static function localizedValues(LocalizedString $localizedString): array {
        $values = [];
        foreach ($localizedString->toArray() as $language => $translations) {
            foreach ($translations as $translation) {
                $values[] = strtolower($language) . "\0" . $translation;
            }
        }

        return $values;
    }
}
