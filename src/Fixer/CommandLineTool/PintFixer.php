<?php

declare(strict_types=1);

/**
 * Copyright (c) 2025-2026 guanguans<ityaozm@gmail.com>
 *
 * For the full copyright and license information, please view
 * the LICENSE file that was distributed with this source code.
 *
 * @see https://github.com/guanguans/php-cs-fixer-custom-fixers
 */

namespace Guanguans\PhpCsFixerCustomFixers\Fixer\CommandLineTool;

use Guanguans\PhpCsFixerCustomFixers\Fixer\Concern\CandidateOfAny;
use Guanguans\PhpCsFixerCustomFixers\Fixer\Concern\DependencyComposerCommand;
use Guanguans\PhpCsFixerCustomFixers\Fixer\Concern\LowestPriority;
use PhpCsFixer\FixerDefinition\VersionSpecification;
use PhpCsFixer\FixerDefinition\VersionSpecificCodeSample;
use function Guanguans\PhpCsFixerCustomFixers\Support\php_binary;

/**
 * @see https://github.com/laravel/pint
 * @see https://github.com/prettier/plugin-php/blob/main/docs/recipes/php-cs-fixer/PrettierPHPFixer.php
 * @see https://github.com/super-linter/super-linter
 */
final class PintFixer extends AbstractCommandLineToolFixer
{
    use CandidateOfAny;
    use DependencyComposerCommand;
    use LowestPriority;

    public function dependencyName(): string
    {
        return \sprintf('laravel/%s', parent::dependencyName());
    }

    /**
     * @noinspection PhpMissingParentCallCommonInspection
     */
    protected function configurePostNormalisation(): void
    {
        $this->configuration[self::ENV] += ['XDEBUG_MODE' => 'off'];
    }

    /**
     * @return list<string>
     */
    protected function defaultExtensions(): array
    {
        return [/** @see SortListItemOfSameScalarTypeRector */ 'php'];
    }

    /**
     * @see \PhpCsFixer\FixerDefinition
     *
     * @return list<\PhpCsFixer\FixerDefinition\VersionSpecificCodeSample>
     */
    protected function codeSamples(): array
    {
        return [
            new VersionSpecificCodeSample(
                $php = <<<'PHP_WRAP'
                    <?php

                    if (!$isFormatted) {

                    }

                    PHP_WRAP,
                $versionSpecification = new VersionSpecification(80200),
            ),
            new VersionSpecificCodeSample($php, $versionSpecification, [self::OPTIONS => ['--no-ansi' => true]]),
        ];
    }

    /**
     * @see \Symfony\Component\Process\PhpProcess::__construct()
     * @see \Symfony\Component\Process\PhpSubprocess::__construct()
     *
     * @return list<string>
     *
     * @noinspection PhpMissingParentCallCommonInspection
     */
    protected function defaultCommand(): array
    {
        return [
            php_binary(), '-d', 'xdebug.mode=off',
            implode(\DIRECTORY_SEPARATOR, ['vendor', 'bin', parent::dependencyName()]),
        ];
    }

    protected function requiredOptions(): array
    {
        return [
            '--no-interaction' => true,
            // '--parallel' => true,
            // '--repair' => true,
        ];
    }
}
