<?php

declare(strict_types=1);

namespace IsyThl\EuropeanLearningModel\Core;

use Psr\Http\Client\ClientInterface;
use Psr\Http\Message\RequestFactoryInterface;

final class EuropassVocabularyResourceFetcher implements VocabularyResourceFetcher {
    private readonly float $deadline;

    public function __construct(
        private readonly ClientInterface $client,
        private readonly RequestFactoryInterface $requests,
        private readonly int $maxResponseBytes = 500_000,
        int $deadlineSeconds = 30,
    ) {
        if ($maxResponseBytes < 1 || $deadlineSeconds < 1) {
            throw new \InvalidArgumentException('Vocabulary response and time limits must be positive.');
        }
        $this->deadline = microtime(true) + $deadlineSeconds;
    }

    public function fetch(string $resource): string {
        if (!preg_match('~\Ahttp://data\.europa\.eu/snb/[a-z0-9-]+/[a-zA-Z0-9_-]+\z~D', $resource)) {
            throw new \InvalidArgumentException('Unsupported Europass vocabulary resource.');
        }
        if (microtime(true) >= $this->deadline) {
            throw new \RuntimeException('Vocabulary request deadline exceeded.');
        }

        $url = str_replace('http://data.europa.eu/snb/', 'https://publications.europa.eu/resource/authority/snb/', $resource);
        $request = $this->requests->createRequest('GET', $url)->withHeader('Accept', 'application/rdf+xml');
        $response = $this->client->sendRequest($request);
        $body = $response->getBody();
        try {
            if ($response->getStatusCode() !== 200) {
                throw new \RuntimeException('Europass vocabulary request failed.');
            }
            if ($body->getSize() !== null && $body->getSize() > $this->maxResponseBytes) {
                throw new \RuntimeException('Vocabulary response exceeds size limit.');
            }
            $document = '';
            while (!$body->eof()) {
                if (microtime(true) >= $this->deadline) {
                    throw new \RuntimeException('Vocabulary request deadline exceeded.');
                }
                $chunk = $body->read(min(8192, $this->maxResponseBytes + 1 - strlen($document)));
                if ($chunk === '') {
                    throw new \RuntimeException('Incomplete vocabulary response.');
                }
                $document .= $chunk;
                if (strlen($document) > $this->maxResponseBytes) {
                    throw new \RuntimeException('Vocabulary response exceeds size limit.');
                }
            }

            return $document;
        } finally {
            $body->close();
        }
    }
}
