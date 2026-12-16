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

namespace Guanguans\PhpCsFixerCustomFixers\Fixer\Concern;

/**
 * @see \Guanguans\PhpCsFixerCustomFixers\Contract\DependencyContract
 *
 * @mixin \Guanguans\PhpCsFixerCustomFixers\Contract\DependencyContract
 */
trait DependencyComposerCommand
{
    /**
     * @see \PhpCsFixer\ConfigurationException\InvalidFixerConfigurationException
     *
     * @codeCoverageIgnore
     */
    public function dependencyCommand(): string
    {
        $dependencyName = $this->dependencyName();
        \assert(
            str_contains($dependencyName, '/'),
            "[{$this->getName()}] The dependency name [$dependencyName] is an invalid Composer package name."
        );

        switch (\PHP_OS_FAMILY) {
            case 'Darwin':
            case 'Windows':
            case 'Linux':
            default:
                return "composer require --dev $dependencyName";
        }
    }
}
