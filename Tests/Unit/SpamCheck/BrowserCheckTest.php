<?php

declare(strict_types=1);

namespace FelixNagel\T3extblog\Tests\Unit\SpamCheck;

/*
 * This file is part of the "t3extblog" Extension for TYPO3 CMS.
 *
 * For the full copyright and license information, please read the
 * LICENSE.txt file that was distributed with this source code.
 */

use FelixNagel\T3extblog\SpamCheck\BrowserCheck;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use TYPO3\CMS\Core\Http\ServerRequest;
use TYPO3\TestingFramework\Core\Unit\UnitTestCase;

#[CoversClass(BrowserCheck::class)]
final class BrowserCheckTest extends UnitTestCase
{
    private const BROWSER_HEADERS = [
        'User-Agent'      => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:140.0) Gecko/20100101 Firefox/140.0',
        'Accept-Language' => 'de-DE,de;q=0.9,en;q=0.8',
        'Origin'          => 'https://www.example.com',
        'Referer'         => 'https://www.example.com/blog/post/',
        'Sec-Fetch-Site'  => 'same-origin',
    ];

    #[Test]
    #[DataProvider('provideBrowserHeaders')]
    public function browserHeadersAreNoSpam(array $headers): void
    {
        self::assertFalse($this->isSpam($headers));
    }

    public static function provideBrowserHeaders(): array
    {
        return [
            'all headers'                => [self::BROWSER_HEADERS],
            'without Sec-Fetch-Site'     => [self::without('Sec-Fetch-Site')],
            'only Origin'                => [self::without('Referer')],
            'only Referer'               => [self::without('Origin')],
            'Origin null with Referer'   => [['Origin' => 'null'] + self::BROWSER_HEADERS],
            'host in uppercase'          => [['Origin' => 'https://WWW.EXAMPLE.COM'] + self::BROWSER_HEADERS],
            'Origin with port'           => [['Origin' => 'https://www.example.com:8443'] + self::BROWSER_HEADERS],
        ];
    }

    #[Test]
    #[DataProvider('provideBotHeaders')]
    public function missingOrForeignHeadersAreSpam(array $headers): void
    {
        self::assertTrue($this->isSpam($headers));
    }

    public static function provideBotHeaders(): array
    {
        return [
            'no headers'                 => [[]],
            'without User-Agent'         => [self::without('User-Agent')],
            'without Accept-Language'    => [self::without('Accept-Language')],
            'without Origin and Referer' => [self::without('Origin', 'Referer')],
            'Origin null only'           => [['Origin' => 'null'] + self::without('Referer')],
            'foreign Origin'             => [['Origin' => 'https://spam.example.org'] + self::BROWSER_HEADERS],
            'foreign Referer'            => [['Referer' => 'https://spam.example.org/'] + self::without('Origin')],
            'other subdomain'            => [['Origin' => 'https://example.com'] + self::BROWSER_HEADERS],
            'cross-site request'         => [['Sec-Fetch-Site' => 'cross-site'] + self::BROWSER_HEADERS],
            'same-site request'          => [['Sec-Fetch-Site' => 'same-site'] + self::BROWSER_HEADERS],
            'user initiated request'     => [['Sec-Fetch-Site' => 'none'] + self::BROWSER_HEADERS],
        ];
    }

    private static function without(string ...$headers): array
    {
        return array_diff_key(self::BROWSER_HEADERS, array_flip($headers));
    }

    private function isSpam(array $headers): bool
    {
        $request = new ServerRequest('https://www.example.com/blog/post/', 'POST', 'php://input', $headers);

        return (new BrowserCheck())->isSpam($request, []);
    }
}
