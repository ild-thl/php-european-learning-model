<?php

declare(strict_types=1);

namespace IsyThl\EuropeanLearningModel\Tests\Support;

use DateTimeImmutable;
use IsyThl\EuropeanLearningModel\Core\AwardingProcess;
use IsyThl\EuropeanLearningModel\Core\Concept;
use IsyThl\EuropeanLearningModel\Core\ConceptScheme;
use IsyThl\EuropeanLearningModel\Core\ElmVocabularySchemes;
use IsyThl\EuropeanLearningModel\Core\LocalizedString;
use IsyThl\EuropeanLearningModel\Edc\Credential;
use IsyThl\EuropeanLearningModel\Edc\CredentialSubject;
use IsyThl\EuropeanLearningModel\Edc\DisplayParameter;
use IsyThl\EuropeanLearningModel\Edc\LearningAchievement;

final class CredentialFixtures {
    /** @return array<string, mixed> */
    public static function validCredential(): array {
        $language = new Concept(
            'http://publications.europa.eu/resource/authority/language/ENG',
            new LocalizedString(['en' => 'English']),
            new ConceptScheme(ElmVocabularySchemes::LANGUAGE),
            'language',
        );
        $credentialSubject = new CredentialSubject(
            'urn:epass:credential-subject:test',
            [new LearningAchievement(
                'urn:epass:learning-achievement:test',
                new LocalizedString(['en' => 'Test achievement']),
                new AwardingProcess('urn:epass:awarding-process:test'),
            )],
        );

        return (new Credential(
            'urn:epass:credential:test',
            $credentialSubject,
            new DisplayParameter(
                'urn:epass:display-parameter:test',
                $language,
                $language,
                new LocalizedString(['en' => 'Test credential']),
            ),
            new DateTimeImmutable('2024-01-01T00:00:00+00:00'),
        ))->toArray();
    }
}
