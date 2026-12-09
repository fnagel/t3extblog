<?php

declare(strict_types=1);

namespace FelixNagel\T3extblog\Tests\Unit\SpamCheck;

/*
 * This file is part of the "t3extblog" Extension for TYPO3 CMS.
 *
 * For the full copyright and license information, please read the
 * LICENSE.txt file that was distributed with this source code.
 */

use FelixNagel\T3extblog\SpamCheck\LinkCheck;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use TYPO3\CMS\Core\Http\ServerRequest;
use TYPO3\TestingFramework\Core\Unit\UnitTestCase;

#[CoversClass(LinkCheck::class)]
final class LinkCheckTest extends UnitTestCase
{
    #[Test]
    #[DataProvider('provideTextsWithLinks')]
    public function textWithLinkIsSpam(string $text): void
    {
        self::assertTrue($this->isSpam(['text' => $text]));
    }

    public static function provideTextsWithLinks(): array
    {
        return [
            'http url'    => ['Check out http://example.com for more'],
            'https url'   => ['Visit https://example.com today'],
            'bare scheme' => ['See ftp://files.example.com'],
            'uppercase'   => ['Visit HTTPS://EXAMPLE.COM today'],
            'www'         => ['Visit www.example.com today'],
            'bbcode'      => ['[url=https://example.com]cheap stuff[/url]'],
            'html anchor' => ['<a href="https://example.com">cheap stuff</a>'],
        ];
    }

    #[Test]
    #[DataProvider('provideTextsWithoutLinks')]
    public function textWithoutLinkIsNoSpam(string $text): void
    {
        self::assertFalse($this->isSpam(['text' => $text]));
    }

    public static function provideTextsWithoutLinks(): array
    {
        return [
            'plain text'         => ['Just a normal comment without any links'],
            'empty string'       => [''],
            'email address'      => ['Contact me at user@example.com'],
            'colon'              => ['Note: this is a normal comment.'],
            'time'               => ['See you at 10:30 tomorrow.'],
            'emoticon'           => ['Great post :-)'],
            'domain without www' => ['I read it on example.com'],
            'word ending in www' => ['Awww. Thanks!'],
        ];
    }

    #[Test]
    public function missingTextIsNoSpam(): void
    {
        self::assertFalse($this->isSpam([]));
    }

    private function isSpam(array $comment): bool
    {
        $request = (new ServerRequest('http://example.com/', 'POST'))
            ->withParsedBody(['tx_t3extblog_blogsystem' => ['newComment' => $comment]]);

        return (new LinkCheck())->isSpam($request, []);
    }
}
