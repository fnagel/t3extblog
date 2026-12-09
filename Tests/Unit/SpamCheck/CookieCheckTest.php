<?php

declare(strict_types=1);

namespace FelixNagel\T3extblog\Tests\Unit\SpamCheck;

/*
 * This file is part of the "t3extblog" Extension for TYPO3 CMS.
 *
 * For the full copyright and license information, please read the
 * LICENSE.txt file that was distributed with this source code.
 */

use FelixNagel\T3extblog\SpamCheck\CookieCheck;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Test;
use TYPO3\CMS\Core\Http\ServerRequest;
use TYPO3\TestingFramework\Core\Unit\UnitTestCase;

#[CoversClass(CookieCheck::class)]
final class CookieCheckTest extends UnitTestCase
{
    #[Test]
    public function requestWithFrontendUserCookieIsNoSpam(): void
    {
        $request = (new ServerRequest('http://example.com/', 'POST'))
            ->withCookieParams(['fe_typo_user' => 'abc']);

        self::assertFalse((new CookieCheck())->isSpam($request, []));
    }

    #[Test]
    public function requestWithoutFrontendUserCookieIsSpam(): void
    {
        $request = (new ServerRequest('http://example.com/', 'POST'))
            ->withCookieParams(['other_cookie' => 'abc']);

        self::assertTrue((new CookieCheck())->isSpam($request, []));
    }
}
