<!--- BEGIN HEADER -->
# Changelog

All notable changes to this project will be documented in this file.
<!--- END HEADER -->

<a name="unreleased"></a>
## [Unreleased]


<a name="1.4.0"></a>
## [1.4.0] - 2026-12-16
### 🐞 Bug Fixes
- **fixer:** disable Xdebug when running Pint ([32a7623](https://github.com/guanguans/php-cs-fixer-custom-fixers/commit/32a7623))

### 💅 Code Refactorings
- **command-line-tool:** consolidate dependency contracts and default command ([b2e59b6](https://github.com/guanguans/php-cs-fixer-custom-fixers/commit/b2e59b6))
- **fixer:** simplify code samples in AggregateCommandLineToolFixer ([5a179e5](https://github.com/guanguans/php-cs-fixer-custom-fixers/commit/5a179e5))


<a name="1.3.9"></a>
## [1.3.9] - 2026-12-16
### ✨ Features
- **fixer:** add FtfyFixer command-line tool fixer ([3a6048e](https://github.com/guanguans/php-cs-fixer-custom-fixers/commit/3a6048e))

### 💅 Code Refactorings
- **command-line-tool:** rename useProcessOutput to isUsingProcessOutput ([45fb418](https://github.com/guanguans/php-cs-fixer-custom-fixers/commit/45fb418))


<a name="1.3.8"></a>
## [1.3.8] - 2026-12-16
### ✨ Features
- **fixer:** add SqlFormatterFixer for markdown formatting ([97536bd](https://github.com/guanguans/php-cs-fixer-custom-fixers/commit/97536bd))


<a name="1.3.7"></a>
## [1.3.7] - 2026-12-16
### ✨ Features
- **fixer:** add PanguFixer for command-line tool integration ([99ec583](https://github.com/guanguans/php-cs-fixer-custom-fixers/commit/99ec583))

### 🎨 Styles
- **ecs:** reformat header comment rule configuration ([b147e25](https://github.com/guanguans/php-cs-fixer-custom-fixers/commit/b147e25))

### 📦 Builds
- **deps:** bump dev dependencies and update rector config ([7673ff6](https://github.com/guanguans/php-cs-fixer-custom-fixers/commit/7673ff6))


<a name="1.3.6"></a>
## [1.3.6] - 2026-11-25
### 🐞 Bug Fixes
- **dotenv-linter:** pass --no-backup option to skip temporary file backups ([953eb75](https://github.com/guanguans/php-cs-fixer-custom-fixers/commit/953eb75))
- **utils:** use dedicated subdirectory for temp files ([04d8da6](https://github.com/guanguans/php-cs-fixer-custom-fixers/commit/04d8da6))


<a name="1.3.5"></a>
## [1.3.5] - 2026-11-23
### ✨ Features
- **InlineHtml:** add automatic indentation detection to JsonFixer ([ac422f1](https://github.com/guanguans/php-cs-fixer-custom-fixers/commit/ac422f1))
- **fixer:** add SortPackageJsonFixer for command-line tool ([3de37a5](https://github.com/guanguans/php-cs-fixer-custom-fixers/commit/3de37a5))
- **support:** add Util for scalar value to const fetch rector config ([029276a](https://github.com/guanguans/php-cs-fixer-custom-fixers/commit/029276a))
- **utils:** add detectIndent to infer indentation unit from text ([2f0a8d5](https://github.com/guanguans/php-cs-fixer-custom-fixers/commit/2f0a8d5))

### 💅 Code Refactorings
- **Support:** simplify Utils::jsonSerialize implementation ([454cd73](https://github.com/guanguans/php-cs-fixer-custom-fixers/commit/454cd73))


<a name="1.3.4"></a>
## [1.3.4] - 2026-11-22
### ✨ Features
- **CommandLineTool:** add option to create temporary mirror file in original directory ([5e69c52](https://github.com/guanguans/php-cs-fixer-custom-fixers/commit/5e69c52))
- **command-line-tool:** add TyposFixer support to aggregate fixer ([4d2e678](https://github.com/guanguans/php-cs-fixer-custom-fixers/commit/4d2e678))
- **fixer:** add static configuration to AggregateCommandLineToolFixer ([6c99f7d](https://github.com/guanguans/php-cs-fixer-custom-fixers/commit/6c99f7d))
- **utils:** add config helper for JSON-serializable closures ([41a95f2](https://github.com/guanguans/php-cs-fixer-custom-fixers/commit/41a95f2))

### 💅 Code Refactorings
- apply phpstan ([8c8257e](https://github.com/guanguans/php-cs-fixer-custom-fixers/commit/8c8257e))
- **Fixers:** remove GenericsFixer and associated tests ([9c03787](https://github.com/guanguans/php-cs-fixer-custom-fixers/commit/9c03787))
- **Support:** add __invoke to lazyConfig closure wrapper ([ffb2bb5](https://github.com/guanguans/php-cs-fixer-custom-fixers/commit/ffb2bb5))
- **Utils:** update path and name exclusions in file filter ([46626d5](https://github.com/guanguans/php-cs-fixer-custom-fixers/commit/46626d5))
- **command-line-tool:** extract options configuration into a concern trait ([fbe2d9d](https://github.com/guanguans/php-cs-fixer-custom-fixers/commit/fbe2d9d))
- **command-line-tool:** move command option into ConfigurableOfCommand trait ([4975611](https://github.com/guanguans/php-cs-fixer-custom-fixers/commit/4975611))
- **command-line-tool:** merge post-file-path trait into pre trait ([d3c661c](https://github.com/guanguans/php-cs-fixer-custom-fixers/commit/d3c661c))
- **config:** enable command line tool fixers in non-php config ([505317f](https://github.com/guanguans/php-cs-fixer-custom-fixers/commit/505317f))
- **fixer:** extract dummy SplFileInfo creation into reusable traits ([4bbe6b9](https://github.com/guanguans/php-cs-fixer-custom-fixers/commit/4bbe6b9))


<a name="1.3.3"></a>
## [1.3.3] - 2026-11-19
### ✨ Features
- **CommandLineTool:** add code samples to AggregateCommandLineToolFixer ([0afb0de](https://github.com/guanguans/php-cs-fixer-custom-fixers/commit/0afb0de))

### 💅 Code Refactorings
- **AggregateGenericsFixer:** extend AbstractInlineHtmlFixer and add proxy fixer support ([e1c1cf3](https://github.com/guanguans/php-cs-fixer-custom-fixers/commit/e1c1cf3))

### ✅ Tests
- **utils:** add test for isTextFile with length parameter ([caeac62](https://github.com/guanguans/php-cs-fixer-custom-fixers/commit/caeac62))


<a name="1.3.2"></a>
## [1.3.2] - 2026-11-18
### ✨ Features
- **generics-fixer:** add code samples for dotenv and Dockerfile fixers ([3d276ec](https://github.com/guanguans/php-cs-fixer-custom-fixers/commit/3d276ec))

### 🐞 Bug Fixes
- **utils:** handle empty files in file reading utility ([5180580](https://github.com/guanguans/php-cs-fixer-custom-fixers/commit/5180580))

### 📖 Documents
- **readme:** improve php-cs-fixer usage section headings ([2ce9582](https://github.com/guanguans/php-cs-fixer-custom-fixers/commit/2ce9582))

### 💅 Code Refactorings
- replace preg_* functions with PhpCsFixer\Preg static methods ([a87dfab](https://github.com/guanguans/php-cs-fixer-custom-fixers/commit/a87dfab))
- **generics-fixer:** add post/pre temporary mirror file path command support ([1816f52](https://github.com/guanguans/php-cs-fixer-custom-fixers/commit/1816f52))
- **set:** rename special-file to non-php ([9dc5b05](https://github.com/guanguans/php-cs-fixer-custom-fixers/commit/9dc5b05))
- **utils:** rename special file helpers and simplify content checks ([0462f51](https://github.com/guanguans/php-cs-fixer-custom-fixers/commit/0462f51))

### ✅ Tests
- **utils:** add test for isTextFile with length parameter ([94adb21](https://github.com/guanguans/php-cs-fixer-custom-fixers/commit/94adb21))


<a name="1.3.1"></a>
## [1.3.1] - 2026-11-16
### 🐞 Bug Fixes
- **utils:** handle empty files in file reading utility ([bff2bc5](https://github.com/guanguans/php-cs-fixer-custom-fixers/commit/bff2bc5))

### 💅 Code Refactorings
- **command-line-tool:** use DependencyName trait in GenericsFixer ([be7e841](https://github.com/guanguans/php-cs-fixer-custom-fixers/commit/be7e841))
- **command-line-tool:** restrict mirror file accessors to private ([ba73ddc](https://github.com/guanguans/php-cs-fixer-custom-fixers/commit/ba73ddc))
- **config:** rename command-line-tool config to special-file ([2788f3f](https://github.com/guanguans/php-cs-fixer-custom-fixers/commit/2788f3f))
- **fixers:** simplify supported file extensions ([45e076e](https://github.com/guanguans/php-cs-fixer-custom-fixers/commit/45e076e))
- **generics-fixer:** extract fixer name into a constant ([a39b129](https://github.com/guanguans/php-cs-fixer-custom-fixers/commit/a39b129))


<a name="1.3.0"></a>
## [1.3.0] - 2026-11-14
### ✨ Features
- **fixer:** add HasTemporaryFile trait for temporary file handling ([e198398](https://github.com/guanguans/php-cs-fixer-custom-fixers/commit/e198398))

### 💅 Code Refactorings
- **command-line-tool:** extract process creation into makeProcess method ([3b67bbb](https://github.com/guanguans/php-cs-fixer-custom-fixers/commit/3b67bbb))
- **command-line-tool:** move empty command validation to options normalizer ([5d55944](https://github.com/guanguans/php-cs-fixer-custom-fixers/commit/5d55944))
- **fixer:** improve error handling for empty configurations ([77ff801](https://github.com/guanguans/php-cs-fixer-custom-fixers/commit/77ff801))
- **fixer:** simplify dummy SplFileInfo creation for inline HTML fixers ([886f550](https://github.com/guanguans/php-cs-fixer-custom-fixers/commit/886f550))
- **fixer:** remove SecondHighestPriority trait and update usage ([a116527](https://github.com/guanguans/php-cs-fixer-custom-fixers/commit/a116527))
- **fixer:** replace filePath with temporaryFile in command handling ([8659c73](https://github.com/guanguans/php-cs-fixer-custom-fixers/commit/8659c73))
- **utils:** enhance file handling and update dependencies ([926fc1b](https://github.com/guanguans/php-cs-fixer-custom-fixers/commit/926fc1b))


<a name="1.2.7"></a>
## [1.2.7] - 2026-11-12
### 💅 Code Refactorings
- **fixer:** adjust fixer priorities and code formatting ([9cbf860](https://github.com/guanguans/php-cs-fixer-custom-fixers/commit/9cbf860))


<a name="1.2.6"></a>
## [1.2.6] - 2026-11-12
### 💅 Code Refactorings
- **Utils:** Simplify argument handling and ECS checks ([1d390c0](https://github.com/guanguans/php-cs-fixer-custom-fixers/commit/1d390c0))


<a name="1.2.5"></a>
## [1.2.5] - 2026-11-12
### 🐞 Bug Fixes
- **AbstractInlineHtmlFixer:** Ensure compatibility with Easy Coding Standard ([26b0579](https://github.com/guanguans/php-cs-fixer-custom-fixers/commit/26b0579))
- **config:** Update case and lang exclusions in configuration ([ffdb7f0](https://github.com/guanguans/php-cs-fixer-custom-fixers/commit/ffdb7f0))

### 📦 Builds
- **deps:** Upgrade development dependencies to latest versions ([01edb36](https://github.com/guanguans/php-cs-fixer-custom-fixers/commit/01edb36))


<a name="1.2.4"></a>
## [1.2.4] - 2026-10-12
### 📦 Builds
- **deps:** Update dependencies to latest versions ([b9013af](https://github.com/guanguans/php-cs-fixer-custom-fixers/commit/b9013af))

### 🤖 Continuous Integrations
- **config:** Enhance coding standards with new fixers and rules ([8123326](https://github.com/guanguans/php-cs-fixer-custom-fixers/commit/8123326))


<a name="1.2.3"></a>
## [1.2.3] - 2026-09-10
### ✨ Features
- **deps:** Add custom ecs configuration files ([3215114](https://github.com/guanguans/php-cs-fixer-custom-fixers/commit/3215114))

### 📦 Builds
- **deps:** Update PHP version requirements and dependencies ([5ce6d44](https://github.com/guanguans/php-cs-fixer-custom-fixers/commit/5ce6d44))


<a name="1.2.2"></a>
## [1.2.2] - 2026-09-04
### 📦 Builds
- **deps:** Add user-php command and update ECS configuration ([28a1b24](https://github.com/guanguans/php-cs-fixer-custom-fixers/commit/28a1b24))
- **deps:** Remove unused dependencies and update composer.json ([eee643a](https://github.com/guanguans/php-cs-fixer-custom-fixers/commit/eee643a))
- **deps:** Bump development dependencies in composer.json ([20ca864](https://github.com/guanguans/php-cs-fixer-custom-fixers/commit/20ca864))
- **deps:** bump actions/stale from 10 to 11 ([5d82469](https://github.com/guanguans/php-cs-fixer-custom-fixers/commit/5d82469))
- **deps:** bump actions/setup-go from 6 to 7 ([6a2a0a5](https://github.com/guanguans/php-cs-fixer-custom-fixers/commit/6a2a0a5))
- **deps:** bump actions/setup-node from 6 to 7 ([284de43](https://github.com/guanguans/php-cs-fixer-custom-fixers/commit/284de43))
- **deps:** bump actions/cache from 5 to 6 ([4fc7aa2](https://github.com/guanguans/php-cs-fixer-custom-fixers/commit/4fc7aa2))
- **deps:** bump actions/checkout from 6 to 7 ([25ca849](https://github.com/guanguans/php-cs-fixer-custom-fixers/commit/25ca849))
- **deps:** bump codecov/codecov-action from 6 to 7 ([e9d5bc3](https://github.com/guanguans/php-cs-fixer-custom-fixers/commit/e9d5bc3))
- **deps:** bump dependabot/fetch-metadata from 2 to 3 ([e0a8343](https://github.com/guanguans/php-cs-fixer-custom-fixers/commit/e0a8343))
- **deps:** bump codecov/codecov-action from 5 to 6 ([82c515f](https://github.com/guanguans/php-cs-fixer-custom-fixers/commit/82c515f))
- **deps-dev:** update rector/jack requirement || ^1.0 ([f6d3c72](https://github.com/guanguans/php-cs-fixer-custom-fixers/commit/f6d3c72))

### 🤖 Continuous Integrations
- **config:** Update config files ([aa88c35](https://github.com/guanguans/php-cs-fixer-custom-fixers/commit/aa88c35))
- **config:** Update config files ([0accba8](https://github.com/guanguans/php-cs-fixer-custom-fixers/commit/0accba8))
- **config:** Update pest config files ([53733a5](https://github.com/guanguans/php-cs-fixer-custom-fixers/commit/53733a5))
- **config:** Update config files ([85452f3](https://github.com/guanguans/php-cs-fixer-custom-fixers/commit/85452f3))


<a name="1.2.1"></a>
## [1.2.1] - 2026-03-26
### 📦 Builds
- **deps:** Update composer.json for stability and suggestions ([95ebc14](https://github.com/guanguans/php-cs-fixer-custom-fixers/commit/95ebc14))

### 🤖 Continuous Integrations
- **config:** Update github config files ([ff446cb](https://github.com/guanguans/php-cs-fixer-custom-fixers/commit/ff446cb))
- **config:** Update config files ([e867cc4](https://github.com/guanguans/php-cs-fixer-custom-fixers/commit/e867cc4))


<a name="1.2.0"></a>
## [1.2.0] - 2026-03-19
### ✨ Features
- **deps:** update php-cs-fixer and illuminate/support versions ([323991e](https://github.com/guanguans/php-cs-fixer-custom-fixers/commit/323991e))

### 📦 Builds
- **deps-dev:** update shipmonk/dead-code-detector requirement || ^0.15 ([#3](https://github.com/guanguans/php-cs-fixer-custom-fixers/issues/3)) ([d953027](https://github.com/guanguans/php-cs-fixer-custom-fixers/commit/d953027))


<a name="1.1.4"></a>
## [1.1.4] - 2026-02-12
### 🐞 Bug Fixes
- **custom-fixers:** Add 'commented_out_function' fixer to configuration ([30f432e](https://github.com/guanguans/php-cs-fixer-custom-fixers/commit/30f432e))


<a name="1.1.3"></a>
## [1.1.3] - 2026-02-10
### 🐞 Bug Fixes
- **fixers:** Update annotations and add new rules ([c7a7481](https://github.com/guanguans/php-cs-fixer-custom-fixers/commit/c7a7481))

### 💅 Code Refactorings
- apply rector ([6aa733c](https://github.com/guanguans/php-cs-fixer-custom-fixers/commit/6aa733c))


<a name="1.1.2"></a>
## [1.1.2] - 2026-02-01
### 🐞 Bug Fixes
- **command-line-tool:** Override extensionPatterns to return an empty list ([38f97b2](https://github.com/guanguans/php-cs-fixer-custom-fixers/commit/38f97b2))


<a name="1.1.1"></a>
## [1.1.1] - 2026-02-01
### 🐞 Bug Fixes
- **dependencies:** Update composer dependencies to latest versions ([2bea16c](https://github.com/guanguans/php-cs-fixer-custom-fixers/commit/2bea16c))
- **fixers:** Add support for text file detection in TyposFixer ([02ddacb](https://github.com/guanguans/php-cs-fixer-custom-fixers/commit/02ddacb))
- **fixers:** Correct installation command for libxml2 on Linux ([f56c161](https://github.com/guanguans/php-cs-fixer-custom-fixers/commit/f56c161))

### 📖 Documents
- **README:** Add note about custom fixers for php-cs-fixer ([ac95df5](https://github.com/guanguans/php-cs-fixer-custom-fixers/commit/ac95df5))


<a name="1.1.0"></a>
## [1.1.0] - 2026-01-11
### ✨ Features
- **fixers:** Add TyposFixer and corresponding test cases ([7dde147](https://github.com/guanguans/php-cs-fixer-custom-fixers/commit/7dde147))
- **fixers:** Add TyposFixer and configuration for typo detection ([c731c71](https://github.com/guanguans/php-cs-fixer-custom-fixers/commit/c731c71))

### 🤖 Continuous Integrations
- **config:** Update config files ([3b5f134](https://github.com/guanguans/php-cs-fixer-custom-fixers/commit/3b5f134))
- **config:** Update environment variables for PHP CS Fixer ([aa9e196](https://github.com/guanguans/php-cs-fixer-custom-fixers/commit/aa9e196))


<a name="1.0.6"></a>
## [1.0.6] - 2026-01-06
### ✨ Features
- **fixers:** Add initial fixers and rules files ([03a2555](https://github.com/guanguans/php-cs-fixer-custom-fixers/commit/03a2555))

### 🐞 Bug Fixes
- **autoload:** Allow nullable boolean for debugging parameter ([6aea741](https://github.com/guanguans/php-cs-fixer-custom-fixers/commit/6aea741))

### 🎨 Styles
- apply php-cs-fixer ([19345ca](https://github.com/guanguans/php-cs-fixer-custom-fixers/commit/19345ca))

### 📦 Builds
- **deps-dev:** update rector/jack requirement || ^0.5 ([#2](https://github.com/guanguans/php-cs-fixer-custom-fixers/issues/2)) ([99d0200](https://github.com/guanguans/php-cs-fixer-custom-fixers/commit/99d0200))


<a name="1.0.5"></a>
## [1.0.5] - 2025-12-26
### ✨ Features
- **configurable:** Add ConfigurableOfSkipPaths trait ([dc64eee](https://github.com/guanguans/php-cs-fixer-custom-fixers/commit/dc64eee))
- **fixers:** Add dependencyCommands method to retrieve commands ([4685592](https://github.com/guanguans/php-cs-fixer-custom-fixers/commit/4685592))
- **fixers:** Implement installationCommand method for command line tools ([a92e9de](https://github.com/guanguans/php-cs-fixer-custom-fixers/commit/a92e9de))

### 🐞 Bug Fixes
- **fixers:** Ensure unique allowed values for line endings ([2e0fe99](https://github.com/guanguans/php-cs-fixer-custom-fixers/commit/2e0fe99))

### 💅 Code Refactorings
- apply inspection ([794af4d](https://github.com/guanguans/php-cs-fixer-custom-fixers/commit/794af4d))
- **exceptions:** Rename InvalidConfigurationException to InvalidFixerConfigurationException ([85b80e4](https://github.com/guanguans/php-cs-fixer-custom-fixers/commit/85b80e4))
- **fixers:** Improve output handling and extend file extensions ([c93c3b0](https://github.com/guanguans/php-cs-fixer-custom-fixers/commit/c93c3b0))
- **fixers:** Rename HasFinalFile trait to HasFile and update references ([ee213ad](https://github.com/guanguans/php-cs-fixer-custom-fixers/commit/ee213ad))
- **fixers:** Rename installationCommand to installDependencyCommand ([9c3801e](https://github.com/guanguans/php-cs-fixer-custom-fixers/commit/9c3801e))

### ✅ Tests
- **tests:** Rename variables and clean up test files ([99d0573](https://github.com/guanguans/php-cs-fixer-custom-fixers/commit/99d0573))


<a name="1.0.4"></a>
## [1.0.4] - 2025-12-19
### ✨ Features
- **fixer-definition:** Add FileSpecificCodeSample class and update usage ([7567618](https://github.com/guanguans/php-cs-fixer-custom-fixers/commit/7567618))
- **fixers:** Add ConfigurableOfSingleBlankLineAtEof trait ([93c861a](https://github.com/guanguans/php-cs-fixer-custom-fixers/commit/93c861a))

### 🐞 Bug Fixes
- **CommandLineTool:** Handle missing command line tool warning ([e22a03d](https://github.com/guanguans/php-cs-fixer-custom-fixers/commit/e22a03d))

### 💅 Code Refactorings
- **fixers:** Rename fixedCode to format and restructure logic ([8b57ddd](https://github.com/guanguans/php-cs-fixer-custom-fixers/commit/8b57ddd))

### ✅ Tests
- **composer:** Update autoloading, test base class, and scripts for PhpCsFixer integration ([e75d8e4](https://github.com/guanguans/php-cs-fixer-custom-fixers/commit/e75d8e4))
- **fixers:** Add new fixer tests ([555e044](https://github.com/guanguans/php-cs-fixer-custom-fixers/commit/555e044))


<a name="1.0.3"></a>
## [1.0.3] - 2025-12-17
### ✨ Features
- **configurable:** Add Configurable trait and refactor related classes ([c39e0d1](https://github.com/guanguans/php-cs-fixer-custom-fixers/commit/c39e0d1))
- **contract:** Add InstallDependencyContract interface ([8718d05](https://github.com/guanguans/php-cs-fixer-custom-fixers/commit/8718d05))
- **fixers:** Introduce Configurable trait and refactor related classes ([092cd7c](https://github.com/guanguans/php-cs-fixer-custom-fixers/commit/092cd7c))

### 🐞 Bug Fixes
- **ComposerScripts:** Update exit strategy for validation checks ([b2d3d9a](https://github.com/guanguans/php-cs-fixer-custom-fixers/commit/b2d3d9a))

### 💅 Code Refactorings
- apply phpstan ([3ccc330](https://github.com/guanguans/php-cs-fixer-custom-fixers/commit/3ccc330))
- apply inspection ([b7abbfc](https://github.com/guanguans/php-cs-fixer-custom-fixers/commit/b7abbfc))
- **SqlOfPhpmyadminSqlParserFixer:** Refactor configuration options for SQL formatter ([c62495c](https://github.com/guanguans/php-cs-fixer-custom-fixers/commit/c62495c))


<a name="1.0.2"></a>
## [1.0.2] - 2025-12-15
### 🐞 Bug Fixes
- **composer.json:** Fix invalid package information ([579f08a](https://github.com/guanguans/php-cs-fixer-custom-fixers/commit/579f08a))


<a name="1.0.1"></a>
## [1.0.1] - 2025-12-15
### 💅 Code Refactorings
- **commandline-tool:** Refactor command line option handling with normalization and validation ([fa350ab](https://github.com/guanguans/php-cs-fixer-custom-fixers/commit/fa350ab))
- **fixers:** Enhance final file deletion logic and add isSequential method ([46b0ef1](https://github.com/guanguans/php-cs-fixer-custom-fixers/commit/46b0ef1))
- **fixers:** Rename Concerns namespace to Concern ([fa09e24](https://github.com/guanguans/php-cs-fixer-custom-fixers/commit/fa09e24))
- **fixers:** Add EXTENSIONS constant to relevant fixers ([426b0b9](https://github.com/guanguans/php-cs-fixer-custom-fixers/commit/426b0b9))
- **fixers:** Update required options and code samples ([652d5cc](https://github.com/guanguans/php-cs-fixer-custom-fixers/commit/652d5cc))
- **fixers:** improve fixers document generation ([a695561](https://github.com/guanguans/php-cs-fixer-custom-fixers/commit/a695561))
- **scripts:** Implement checkDocument method for validation ([707ffa3](https://github.com/guanguans/php-cs-fixer-custom-fixers/commit/707ffa3))
- **xmllint-fixer:** Rename wrap_attrs_min_num to wrap_attributes_min_attrs in XmllintFixer ([d9cf606](https://github.com/guanguans/php-cs-fixer-custom-fixers/commit/d9cf606))

### 📦 Builds
- **deps:** update dependencies and configuration ([c07bb91](https://github.com/guanguans/php-cs-fixer-custom-fixers/commit/c07bb91))


<a name="1.0.0"></a>
## 1.0.0 - 2025-12-13
### ✨ Features
- wip ([7f454f9](https://github.com/guanguans/php-cs-fixer-custom-fixers/commit/7f454f9))
- Build the basic skeleton ([844d4d2](https://github.com/guanguans/php-cs-fixer-custom-fixers/commit/844d4d2))
- **extensions:** add methods for default extensions retrieval ([5ebae90](https://github.com/guanguans/php-cs-fixer-custom-fixers/commit/5ebae90))
- **fixers:** implement MakeStaticable trait for static instantiation ([1e8783b](https://github.com/guanguans/php-cs-fixer-custom-fixers/commit/1e8783b))

### 💅 Code Refactorings
- apply inspection ([ce1e939](https://github.com/guanguans/php-cs-fixer-custom-fixers/commit/ce1e939))
- **fixers:** rename fixers ([af88967](https://github.com/guanguans/php-cs-fixer-custom-fixers/commit/af88967))
- **project:** finalize exceptions, improve ZhLintFixer, and update fixer config ([72b7e0a](https://github.com/guanguans/php-cs-fixer-custom-fixers/commit/72b7e0a))
- **utils:** Move Utils to Support namespace and update imports ([27ee71a](https://github.com/guanguans/php-cs-fixer-custom-fixers/commit/27ee71a))

### 📦 Builds
- **deps:** bump actions/cache from 4 to 5 ([89a0ce1](https://github.com/guanguans/php-cs-fixer-custom-fixers/commit/89a0ce1))

### Pull Requests
- Merge pull request [#1](https://github.com/guanguans/php-cs-fixer-custom-fixers/issues/1) from guanguans/dependabot/github_actions/actions/cache-5


[Unreleased]: https://github.com/guanguans/php-cs-fixer-custom-fixers/compare/1.4.0...HEAD
[1.4.0]: https://github.com/guanguans/php-cs-fixer-custom-fixers/compare/1.3.9...1.4.0
[1.3.9]: https://github.com/guanguans/php-cs-fixer-custom-fixers/compare/1.3.8...1.3.9
[1.3.8]: https://github.com/guanguans/php-cs-fixer-custom-fixers/compare/1.3.7...1.3.8
[1.3.7]: https://github.com/guanguans/php-cs-fixer-custom-fixers/compare/1.3.6...1.3.7
[1.3.6]: https://github.com/guanguans/php-cs-fixer-custom-fixers/compare/1.3.5...1.3.6
[1.3.5]: https://github.com/guanguans/php-cs-fixer-custom-fixers/compare/1.3.4...1.3.5
[1.3.4]: https://github.com/guanguans/php-cs-fixer-custom-fixers/compare/1.3.3...1.3.4
[1.3.3]: https://github.com/guanguans/php-cs-fixer-custom-fixers/compare/1.3.2...1.3.3
[1.3.2]: https://github.com/guanguans/php-cs-fixer-custom-fixers/compare/1.3.1...1.3.2
[1.3.1]: https://github.com/guanguans/php-cs-fixer-custom-fixers/compare/1.3.0...1.3.1
[1.3.0]: https://github.com/guanguans/php-cs-fixer-custom-fixers/compare/1.2.7...1.3.0
[1.2.7]: https://github.com/guanguans/php-cs-fixer-custom-fixers/compare/1.2.6...1.2.7
[1.2.6]: https://github.com/guanguans/php-cs-fixer-custom-fixers/compare/1.2.5...1.2.6
[1.2.5]: https://github.com/guanguans/php-cs-fixer-custom-fixers/compare/1.2.4...1.2.5
[1.2.4]: https://github.com/guanguans/php-cs-fixer-custom-fixers/compare/1.2.3...1.2.4
[1.2.3]: https://github.com/guanguans/php-cs-fixer-custom-fixers/compare/1.2.2...1.2.3
[1.2.2]: https://github.com/guanguans/php-cs-fixer-custom-fixers/compare/1.2.1...1.2.2
[1.2.1]: https://github.com/guanguans/php-cs-fixer-custom-fixers/compare/1.2.0...1.2.1
[1.2.0]: https://github.com/guanguans/php-cs-fixer-custom-fixers/compare/1.1.4...1.2.0
[1.1.4]: https://github.com/guanguans/php-cs-fixer-custom-fixers/compare/1.1.3...1.1.4
[1.1.3]: https://github.com/guanguans/php-cs-fixer-custom-fixers/compare/1.1.2...1.1.3
[1.1.2]: https://github.com/guanguans/php-cs-fixer-custom-fixers/compare/1.1.1...1.1.2
[1.1.1]: https://github.com/guanguans/php-cs-fixer-custom-fixers/compare/1.1.0...1.1.1
[1.1.0]: https://github.com/guanguans/php-cs-fixer-custom-fixers/compare/1.0.6...1.1.0
[1.0.6]: https://github.com/guanguans/php-cs-fixer-custom-fixers/compare/1.0.5...1.0.6
[1.0.5]: https://github.com/guanguans/php-cs-fixer-custom-fixers/compare/1.0.4...1.0.5
[1.0.4]: https://github.com/guanguans/php-cs-fixer-custom-fixers/compare/1.0.3...1.0.4
[1.0.3]: https://github.com/guanguans/php-cs-fixer-custom-fixers/compare/1.0.2...1.0.3
[1.0.2]: https://github.com/guanguans/php-cs-fixer-custom-fixers/compare/1.0.1...1.0.2
[1.0.1]: https://github.com/guanguans/php-cs-fixer-custom-fixers/compare/1.0.0...1.0.1
