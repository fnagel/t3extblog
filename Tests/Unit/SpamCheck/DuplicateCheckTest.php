<?php

declare(strict_types=1);

namespace FelixNagel\T3extblog\Tests\Unit\SpamCheck;

/*
 * This file is part of the "t3extblog" Extension for TYPO3 CMS.
 *
 * For the full copyright and license information, please read the
 * LICENSE.txt file that was distributed with this source code.
 */

use FelixNagel\T3extblog\SpamCheck\DuplicateCheck;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use TYPO3\CMS\Core\Http\ServerRequest;
use TYPO3\TestingFramework\Core\Unit\UnitTestCase;

#[CoversClass(DuplicateCheck::class)]
final class DuplicateCheckTest extends UnitTestCase
{
    #[Test]
    #[DataProvider('provideDuplicates')]
    public function duplicateStringsAreSpam(array $comment): void
    {
        self::assertTrue($this->isSpam($comment));
    }

    public static function provideDuplicates(): array
    {
        return [
            'author and title' => [['author' => 'Spam', 'title' => 'Spam', 'text' => 'Text']],
            'title and text'   => [['author' => 'Author', 'title' => 'Spam', 'text' => 'Spam']],
            'author and text'  => [['author' => 'Spam', 'title' => '', 'text' => 'Spam']],
        ];
    }

    #[Test]
    #[DataProvider('provideNoDuplicates')]
    public function uniqueStringsAreNoSpam(array $comment): void
    {
        self::assertFalse($this->isSpam($comment));
    }

    public static function provideNoDuplicates(): array
    {
        return [
            'all different'  => [['author' => 'Author', 'title' => 'Title', 'text' => 'Text']],
            'empty title'    => [['author' => 'Author', 'title' => '', 'text' => 'Text']],
            'missing fields' => [['author' => 'Author']],
            'no comment'     => [[]],
        ];
    }

    private function isSpam(array $comment): bool
    {
        $request = (new ServerRequest('http://example.com/', 'POST'))
            ->withParsedBody(['tx_t3extblog_blogsystem' => ['newComment' => $comment]]);

        return (new DuplicateCheck())->isSpam($request, []);
    }
}
