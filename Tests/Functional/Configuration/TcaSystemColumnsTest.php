<?php

declare(strict_types=1);

namespace FelixNagel\T3extblog\Tests\Functional\Configuration;

/*
 * This file is part of the "t3extblog" Extension for TYPO3 CMS.
 *
 * For the full copyright and license information, please read the
 * LICENSE.txt file that was distributed with this source code.
 */

use FelixNagel\T3extblog\Tests\Functional\AbstractFunctionalTestCase;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use TYPO3\CMS\Backend\Utility\BackendUtility;
use TYPO3\CMS\Core\Localization\LanguageServiceFactory;

/**
 * The system columns crdate and tstamp need a TCA column so Extbase maps them, but they must
 * still be rendered as formatted date in the backend (e.g. list module) and not as raw timestamp.
 */
final class TcaSystemColumnsTest extends AbstractFunctionalTestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        $GLOBALS['LANG'] = $this->get(LanguageServiceFactory::class)->create('default');
    }

    public static function systemColumnsDataProvider(): array
    {
        $data = [];
        foreach (['tx_t3blog_post', 'tx_t3blog_cat', 'tx_t3blog_com', 'tx_t3blog_com_nl', 'tx_t3blog_blog_nl'] as $table) {
            foreach (['crdate', 'tstamp'] as $field) {
                $data[$table . '.' . $field] = [$table, $field];
            }
        }

        return $data;
    }

    #[Test]
    #[DataProvider('systemColumnsDataProvider')]
    public function systemDateColumnsAreRenderedAsFormattedDateInBackend(string $table, string $field): void
    {
        $timestamp = 1741392000;

        self::assertSame(
            BackendUtility::datetime($timestamp),
            BackendUtility::getProcessedValueExtra($table, $field, (string)$timestamp)
        );
    }
}
