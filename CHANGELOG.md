# Changelog

All notable package changes are recorded here.

## [0.5.3] - 2026-12-15

- Removed the DCF-only scheme assertion from `LearningOutcome.relatedSkill`, so any concept can be listed there.

## [0.5.2] - 2026-12-01

- Fixed assertion scheme for `LearningActivitySpecification.mode` to use `LEARNING_ASSESSMENT` vocabulary scheme.

## [0.5.1] - 2026-11-30

- Fixed assertion scheme for `LearningAchievementSpecification.mode` to use `LEARNING_ASSESSMENT` vocabulary scheme.

## [0.5.0] - 2026-10-30

- Added Group, Phone, and RecognitionAgreement models and expanded ELM graph
  relationships for people, organisations, contacts, and awarding processes.
- Added an injectable Europass vocabulary provider with bounded retrieval via
  PSR HTTP client and request-factory interfaces; applications retain control
  of HTTP configuration and caching.
- Corrected `Identifier.schemeAgency` and `LegalIdentifier.schemeAgency` to use
  localized values, and aligned credential-profile parsing with the plural
  `credentialProfiles` property.
- Fixed `PeriodOfTime.endDate` deserialization and expanded serialization,
  vocabulary, and validation regression coverage.

## [0.4.0] - 2026-10-21

- Added the generic ELM Agent model and supported it in agent-valued properties.
- Restricted LearningActivity directedBy values to Agent and Organisation.

## [0.3.0] - 2026-10-12

- Added optional standards validation to `EdcDocumentValidator` through
  injected validator and profile-resource registry interfaces.
- Corrected Organisation's eIDAS identifier property and JSON-LD term to
  `eidasIdentifier` and `eIDASIdentifier`, respectively.
- Expanded validation documentation and regression coverage.

## [0.2.0] - 2026-09-28

- Added expanded ELM core models and entity-specific serialization tests.

## [0.1.0] - 2026-09-07

- Added the framework-independent `Core`, `Edc`, and `Loq` package layers under
  the `isy-thl/european-learning-model` package identity.
- Added deterministic unsigned JSON-LD models for EDC credentials and LOQ
  qualification and learning-opportunity documents.
- Added strict EDC document validation for identifiers, language maps, nested
  references, UTC date ordering, typed claims, and generic-full/generic-no-CV
  profile selection.
- Added LOQ validation for persistent identifiers, publisher metadata, default
  language, learning outcomes, EQF, NQF, ISCED-F, and external qualification
  references.
- Added shared typed values and entities for concepts, localization,
  identifiers, dates, notes, credit points, accreditations, awarding
  opportunities, and supplementary web resources.
- Added deterministic vocabulary providers, bounded search adapters, cache
  expiry control, and controlled-scheme ownership coverage.
- Added bundled ELM, EDC, and LOQ profile evidence with local resource
  resolution and no hidden network retrieval.
- Preserved PHP 8.1 compatibility and plain-PHP operation without Moodle,
  QDR, DSS, CSC, signing, or transport dependencies.

## Deferred

- Verified LOQ XML serialization and QDR export remain intentionally deferred.
- Real RDF/JSON-LD/SHACL execution remains an injectable application boundary;
  PHP preflight validation does not claim full SHACL conformance.
- Moodle, QDR delivery, and DSS/CSC signing integrations remain outside this
  package and are planned as separate application or adapter work.
