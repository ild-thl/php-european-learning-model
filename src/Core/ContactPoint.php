<?php

declare(strict_types=1);

namespace IsyThl\EuropeanLearningModel\Core;

use IsyThl\EuropeanLearningModel\Exception\InvalidCredentialException;

final class ContactPoint extends Entity {

    public function __construct(
        string $id,
        /** @var list<Address>|null */
        public readonly ?array $address = null,
        /** @var list<EmailAddress>|null */
        public readonly ?array $emailAddress = null,
        public readonly ?LocalizedString $description = null,
        /** @var list<Note>|null */
        public readonly ?array $additionalNote = null,
        /** @var list<Phone>|null */
        public readonly ?array $phone = null,
        /** @var list<WebResource>|null */
        public readonly ?array $contactForm = null,
        public readonly ?int $order = null,
    ) {
        parent::__construct($id);
    }

    /** @return array<string, mixed> */
    public function toArray(): array {
        $data = ['id' => $this->id, 'type' => 'ContactPoint'];
        if ($this->address !== null) {
            $data['address'] = array_map(static fn (Address $address): array => $address->toArray(), $this->address);
        }
        if ($this->emailAddress !== null) {
            $data['emailAddress'] = array_map(static fn (EmailAddress $emailAddress): array => $emailAddress->toArray(), $this->emailAddress);
        }
        if ($this->description !== null) {
            $data['description'] = $this->description->toArray();
        }
        if ($this->additionalNote !== null) {
            $data['additionalNote'] = array_map(static fn (Note $note): array => $note->toArray(), $this->additionalNote);
        }
        if ($this->phone !== null) {
            $data['phone'] = array_map(static fn (Phone $phone): array => $phone->toArray(), $this->phone);
        }
        if ($this->contactForm !== null) {
            $data['contactForm'] = array_map(static fn (WebResource $resource): array => $resource->toArray(), $this->contactForm);
        }
        if ($this->order !== null) {
            $data['order'] = $this->order;
        }
        return $data;
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self {
        if (!isset($data['type']) || $data['type'] !== 'ContactPoint') {
            throw new InvalidCredentialException('Data is not a ContactPoint.');
        }
        if (!isset($data['id'])) {
            throw new InvalidCredentialException('Data is missing a contact point identifier.');
        }

        return new self(
            $data['id'],
            isset($data['address']) ? array_map(static fn (array $address): Address => Address::fromArray($address), $data['address']) : null,
            isset($data['emailAddress'])
                ? array_map(static fn (array $emailAddress): EmailAddress => EmailAddress::fromArray($emailAddress), $data['emailAddress'])
                : null,
            isset($data['description']) ? LocalizedString::fromArray($data['description']) : null,
            isset($data['additionalNote']) ? array_map(static fn (array $note): Note => Note::fromArray($note), $data['additionalNote']) : null,
            isset($data['phone']) ? array_map(static fn (array $phone): Phone => Phone::fromArray($phone), $data['phone']) : null,
            isset($data['contactForm']) ? array_map(static fn (array $resource): WebResource => WebResource::fromArray($resource), $data['contactForm']) : null,
            $data['order'] ?? null,
        );
    }
}
