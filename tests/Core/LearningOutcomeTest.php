<?php

declare(strict_types=1);

namespace IsyThl\EuropeanLearningModel\Tests\Core;

use IsyThl\EuropeanLearningModel\Core\Concept;
use IsyThl\EuropeanLearningModel\Core\ConceptScheme;
use IsyThl\EuropeanLearningModel\Core\ElmVocabularySchemes;
use IsyThl\EuropeanLearningModel\Core\LearningOutcome;
use IsyThl\EuropeanLearningModel\Core\LocalizedString;
use PHPUnit\Framework\TestCase;

final class LearningOutcomeTest extends TestCase {
    public function test_related_skill_accepts_concepts_from_any_framework(): void {
        $outcome = new LearningOutcome(
            'urn:uuid:outcome-1',
            new LocalizedString(['en' => 'Give feedback']),
            relatedSkill: [
                new Concept(
                    'https://example.test/greta/1',
                    new LocalizedString(['en' => 'Give feedback']),
                ),
                new Concept(
                    'http://data.europa.eu/snb/dcf/25831c2',
                    new LocalizedString(['en' => 'Digital competence']),
                    new ConceptScheme(ElmVocabularySchemes::DCF_SKILLS),
                ),
            ],
        );

        $this->assertSame(
            ['https://example.test/greta/1', 'http://data.europa.eu/snb/dcf/25831c2'],
            array_column($outcome->toArray()['relatedSkill'], 'id'),
        );
    }
}
