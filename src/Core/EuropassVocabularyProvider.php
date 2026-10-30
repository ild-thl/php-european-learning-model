<?php

declare(strict_types=1);

namespace IsyThl\EuropeanLearningModel\Core;

use Psr\Http\Client\ClientInterface;
use Psr\Http\Message\RequestFactoryInterface;

final class EuropassVocabularyProvider implements VocabularyProvider {
    public function __construct(
        private readonly ClientInterface $client,
        private readonly RequestFactoryInterface $requests,
        private readonly int $maxResponseBytes = 500_000,
        private readonly int $maxEnrichedConcepts = 30,
        private readonly int $deadlineSeconds = 30,
    ) {
        if ($maxResponseBytes < 1 || $maxEnrichedConcepts < 1 || $deadlineSeconds < 1) {
            throw new \InvalidArgumentException('Vocabulary limits must be positive.');
        }
    }

    public function getScheme(string $schemeId): ?VocabularyScheme {
        $fetcher = new EuropassVocabularyResourceFetcher(
            $this->client,
            $this->requests,
            $this->maxResponseBytes,
            $this->deadlineSeconds,
        );

        return (new RdfVocabularyProvider($fetcher, $this->maxResponseBytes, $this->maxEnrichedConcepts))->getScheme($schemeId);
    }

    public function getConcept(string $conceptId, string $schemeId): ?Concept {
        return $this->getScheme($schemeId)?->find($conceptId);
    }

    public function getConceptByNotation(string $notation, string $schemeId): ?Concept {
        return $this->getScheme($schemeId)?->findByNotation($notation);
    }
}
