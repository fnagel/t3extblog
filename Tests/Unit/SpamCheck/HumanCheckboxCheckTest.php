<?php

declare(strict_types=1);

namespace FelixNagel\T3extblog\Tests\Unit\SpamCheck;

/*
 * This file is part of the "t3extblog" Extension for TYPO3 CMS.
 *
 * For the full copyright and license information, please read the
 * LICENSE.txt file that was distributed with this source code.
 */

use FelixNagel\T3extblog\SpamCheck\HumanCheckboxCheck;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Test;
use TYPO3\CMS\Core\Http\ServerRequest;
use TYPO3\TestingFramework\Core\Unit\UnitTestCase;

#[CoversClass(HumanCheckboxCheck::class)]
final class HumanCheckboxCheckTest extends UnitTestCase
{
    #[Test]
    public function checkedCheckboxIsNoSpam(): void
    {
        self::assertFalse($this->isSpam(['human' => '1']));
    }

    #[Test]
    public function missingCheckboxIsSpam(): void
    {
        self::assertTrue($this->isSpam([]));
    }

    #[Test]
    public function emptyCheckboxIsSpam(): void
    {
        self::assertTrue($this->isSpam(['human' => '']));
    }

    #[Test]
    public function checkedCheckboxInQueryIsNoSpam(): void
    {
        $request = (new ServerRequest('http://example.com/', 'POST'))
            ->withQueryParams(['tx_t3extblog' => ['human' => '1']]);

        self::assertFalse((new HumanCheckboxCheck())->isSpam($request, []));
    }

    private function isSpam(array $arguments): bool
    {
        $request = (new ServerRequest('http://example.com/', 'POST'))
            ->withParsedBody(['tx_t3extblog' => $arguments]);

        return (new HumanCheckboxCheck())->isSpam($request, []);
    }
}
