<?php

declare(strict_types=1);

namespace FelixNagel\T3extblog\Tests\Unit\SpamCheck;

/*
 * This file is part of the "t3extblog" Extension for TYPO3 CMS.
 *
 * For the full copyright and license information, please read the
 * LICENSE.txt file that was distributed with this source code.
 */

use FelixNagel\T3extblog\SpamCheck\HoneypotCheck;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use TYPO3\CMS\Core\Http\ServerRequest;
use TYPO3\TestingFramework\Core\Unit\UnitTestCase;

#[CoversClass(HoneypotCheck::class)]
final class HoneypotCheckTest extends UnitTestCase
{
    private const VALID_ARGUMENTS = [
        'author'    => '',
        'link'      => '',
        'text'      => '',
        'timestamp' => '1368283172',
    ];

    #[Test]
    public function emptyFieldsWithCorrectTimestampAreNoSpam(): void
    {
        self::assertFalse($this->isSpam(self::VALID_ARGUMENTS));
    }

    #[Test]
    #[DataProvider('provideInvalidArguments')]
    public function invalidFieldsAreSpam(array $arguments): void
    {
        self::assertTrue($this->isSpam($arguments));
    }

    public static function provideInvalidArguments(): array
    {
        return [
            'author filled'   => [['author' => 'Bot Name'] + self::VALID_ARGUMENTS],
            'link filled'     => [['link' => 'http://spam.example.com'] + self::VALID_ARGUMENTS],
            'text filled'     => [['text' => 'Spam text'] + self::VALID_ARGUMENTS],
            'array value'     => [['text' => ['Spam text']] + self::VALID_ARGUMENTS],
            'wrong timestamp' => [['timestamp' => '9999999999'] + self::VALID_ARGUMENTS],
            'author missing'  => [array_diff_key(self::VALID_ARGUMENTS, ['author' => ''])],
            'no arguments'    => [[]],
        ];
    }

    #[Test]
    public function queryAndBodyArgumentsAreMerged(): void
    {
        $request = (new ServerRequest('http://example.com/', 'POST'))
            ->withQueryParams(['tx_t3extblog' => ['timestamp' => '1368283172', 'author' => 'Bot Name']])
            ->withParsedBody(['tx_t3extblog' => ['author' => '', 'link' => '', 'text' => '']]);

        self::assertFalse((new HoneypotCheck())->isSpam($request, []));
    }

    private function isSpam(array $arguments): bool
    {
        $request = (new ServerRequest('http://example.com/', 'POST'))
            ->withParsedBody(['tx_t3extblog' => $arguments]);

        return (new HoneypotCheck())->isSpam($request, []);
    }
}
