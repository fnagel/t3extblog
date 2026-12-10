<?php

declare(strict_types=1);

namespace FelixNagel\T3extblog\Tests\Unit\SpamCheck;

/*
 * This file is part of the "t3extblog" Extension for TYPO3 CMS.
 *
 * For the full copyright and license information, please read the
 * LICENSE.txt file that was distributed with this source code.
 */

use FelixNagel\T3extblog\SpamCheck\CompletionTimeCheck;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use TYPO3\CMS\Core\Http\ServerRequest;
use TYPO3\TestingFramework\Core\Unit\UnitTestCase;

#[CoversClass(CompletionTimeCheck::class)]
final class CompletionTimeCheckTest extends UnitTestCase
{
    #[Test]
    #[DataProvider('provideValidValues')]
    public function sufficientCompletionTimeIsNoSpam(string $seconds): void
    {
        self::assertFalse($this->isSpam(['token' => $seconds]));
    }

    public static function provideValidValues(): array
    {
        return [
            'minimum' => ['3'],
            'long'    => ['120'],
        ];
    }

    #[Test]
    #[DataProvider('provideInvalidArguments')]
    public function missingOrInvalidCompletionTimeIsSpam(array $arguments): void
    {
        self::assertTrue($this->isSpam($arguments));
    }

    public static function provideInvalidArguments(): array
    {
        return [
            'no arguments'  => [[]],
            'empty (no JS)' => [['token' => '']],
            'too fast'      => [['token' => '2']],
            'zero'          => [['token' => '0']],
            'negative'      => [['token' => '-1']],
            'float'         => [['token' => '3.5']],
            'text'          => [['token' => 'abc']],
            'array value'   => [['token' => ['10']]],
        ];
    }

    #[Test]
    public function minimumIsConfigurable(): void
    {
        self::assertTrue($this->isSpam(['token' => '5'], ['completionTimeMinimum' => '10']));
        self::assertFalse($this->isSpam(['token' => '1'], ['completionTimeMinimum' => '1']));
    }

    #[Test]
    public function bodyArgumentsOverruleQueryArguments(): void
    {
        $request = (new ServerRequest('http://example.com/', 'POST'))
            ->withQueryParams(['tx_t3extblog' => ['token' => '1']])
            ->withParsedBody(['tx_t3extblog' => ['token' => '10']]);

        self::assertFalse((new CompletionTimeCheck())->isSpam($request, []));
    }

    private function isSpam(array $arguments, array $settings = []): bool
    {
        $request = (new ServerRequest('http://example.com/', 'POST'))
            ->withParsedBody(['tx_t3extblog' => $arguments]);

        return (new CompletionTimeCheck())->isSpam($request, $settings);
    }
}
