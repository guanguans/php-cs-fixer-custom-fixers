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

use Guanguans\PhpCsFixerCustomFixers\Contract\DependencyCommandContract;
use Guanguans\PhpCsFixerCustomFixers\Contract\DependencyNameContract;
use Guanguans\PhpCsFixerCustomFixers\Fixer\Concern\DependencyName;
use Guanguans\PhpCsFixerCustomFixers\FixerDefinition\FileSpecificCodeSample;

/**
 * @see https://github.com/sql-formatter-org/sql-formatter
 */
final class SqlFormatterFixer extends AbstractCommandLineToolFixer implements DependencyCommandContract, DependencyNameContract
{
    use DependencyName;

    /**
     * @codeCoverageIgnore
     */
    public function dependencyCommand(): string
    {
        switch (\PHP_OS_FAMILY) {
            case 'Darwin':
            case 'Windows':
            case 'Linux':
            default:
                return 'npm install -g sql-formatter';
        }
    }

    /**
     * @return list<string>
     */
    protected function defaultExtensions(): array
    {
        return [/** @see SortListItemOfSameScalarTypeRector */ 'sql'];
    }

    /**
     * @return list<\Guanguans\PhpCsFixerCustomFixers\FixerDefinition\FileSpecificCodeSample>
     *
     * @noinspection SqlResolve
     */
    protected function codeSamples(): array
    {
        return [
            new FileSpecificCodeSample(
                $sql = <<<'SQL_WRAP'
                    SELECT customer_id, customer_name, COUNT(order_id) as total
                    FROM customers INNER JOIN orders ON customers.customer_id = orders.customer_id
                    GROUP BY customer_id, customer_name
                    HAVING COUNT(order_id) > 5
                    ORDER BY COUNT(order_id) DESC;

                    SQL_WRAP,
                $this,
            ),
            new FileSpecificCodeSample($sql, $this, [self::OPTIONS => ['--language' => 'mysql']]),
        ];
    }

    /**
     * @return list<string>
     */
    protected function defaultCommand(): array
    {
        $this->presetEnvironment();

        return [$this->getDependencyName()];
    }

    protected function requiredOptions(): array
    {
        return [
            '--fix' => true,
        ];
    }

    /**
     * @see \Symfony\Component\Process\ExecutableFinder::find()
     * @see vendor/bin/sql-formatter
     */
    private function presetEnvironment(): void
    {
        $vendorBinDir = implode(\DIRECTORY_SEPARATOR, [getcwd(), 'vendor', 'bin']);

        foreach (['PATH', 'Path'] as $name) {
            $value = getenv($name);

            if ($value && str_contains($value, $vendorBinDir)) {
                $newValue = collect(explode(\PATH_SEPARATOR, $value))
                    ->reject(static fn (string $dir): bool => $dir === $vendorBinDir)
                    ->push($vendorBinDir)
                    ->implode(\PATH_SEPARATOR);

                putenv("$name=$newValue");

                break;
            }
        }
    }
}
