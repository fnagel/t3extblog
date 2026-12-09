<?php

declare(strict_types=1);

namespace FelixNagel\T3extblog\Tests\Unit\SpamCheck;

/*
 * This file is part of the "t3extblog" Extension for TYPO3 CMS.
 *
 * For the full copyright and license information, please read the
 * LICENSE.txt file that was distributed with this source code.
 */

use FelixNagel\T3extblog\SpamCheck\UserAgentCheck;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\IgnoreDeprecations;
use PHPUnit\Framework\Attributes\Test;
use TYPO3\CMS\Core\Http\ServerRequest;
use TYPO3\TestingFramework\Core\Unit\UnitTestCase;

/**
 * @deprecated Remove together with UserAgentCheck in version 11
 */
#[CoversClass(UserAgentCheck::class)]
#[IgnoreDeprecations]
final class UserAgentCheckTest extends UnitTestCase
{
    #[Test]
    public function requestWithUserAgentIsNoSpam(): void
    {
        $this->expectUserAgentDeprecation();
        $request = new ServerRequest('http://example.com/', 'POST', 'php://input', ['User-Agent' => 'Mozilla/5.0']);

        self::assertFalse((new UserAgentCheck())->isSpam($request, []));
    }

    #[Test]
    public function requestWithoutUserAgentIsSpam(): void
    {
        $this->expectUserAgentDeprecation();
        $request = new ServerRequest('http://example.com/', 'POST');

        self::assertTrue((new UserAgentCheck())->isSpam($request, []));
    }

    private function expectUserAgentDeprecation(): void
    {
        $this->expectUserDeprecationMessageMatches('/"userAgent" SPAM check setting is deprecated/');
    }
}
