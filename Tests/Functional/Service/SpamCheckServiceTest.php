<?php

declare(strict_types=1);

namespace FelixNagel\T3extblog\Tests\Functional\Service;

/*
 * This file is part of the "t3extblog" Extension for TYPO3 CMS.
 *
 * For the full copyright and license information, please read the
 * LICENSE.txt file that was distributed with this source code.
 */

use FelixNagel\T3extblog\Service\SpamCheckServiceInterface;
use FelixNagel\T3extblog\Tests\Functional\AbstractFunctionalTestCase;
use PHPUnit\Framework\Attributes\Test;
use TYPO3\CMS\Core\Http\ServerRequest;

/**
 * Makes sure all SPAM checks are registered via the "t3extblog.spam_check" tag.
 */
final class SpamCheckServiceTest extends AbstractFunctionalTestCase
{
    protected function tearDown(): void
    {
        unset($GLOBALS['TYPO3_REQUEST']);
        parent::tearDown();
    }

    #[Test]
    public function allTaggedSpamChecksAreProcessed(): void
    {
        // Every check fails: no honeypot fields, no checkbox, no cookie, no browser headers, link and duplicate text,
        // no completion time
        $GLOBALS['TYPO3_REQUEST'] = (new ServerRequest('http://example.com/', 'POST'))
            ->withParsedBody([
                'tx_t3extblog_blogsystem' => [
                    'newComment' => [
                        'author' => 'Visit https://example.com',
                        'title' => '',
                        'text' => 'Visit https://example.com',
                    ],
                ],
            ]);

        // Powers of two, so the sum shows which checks were processed (deprecated "userAgent" check is skipped)
        $result = $this->get(SpamCheckServiceInterface::class)->process([
            'enable' => 1,
            'honeypot' => 1,
            'isHumanCheckbox' => 2,
            'cookie' => 4,
            'link' => 8,
            'duplicate' => 16,
            'browser' => 32,
            'completionTime' => 64,
        ]);

        self::assertSame(127, $result);
    }
}
