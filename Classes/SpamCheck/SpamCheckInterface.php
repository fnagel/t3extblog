<?php

namespace FelixNagel\T3extblog\SpamCheck;

/**
 * This file is part of the "t3extblog" Extension for TYPO3 CMS.
 *
 * For the full copyright and license information, please read the
 * LICENSE.txt file that was distributed with this source code.
 */

use Psr\Http\Message\ServerRequestInterface;

/**
 * A single SPAM check, processed by the SpamCheckService.
 *
 * Implementations need to be tagged: #[AutoconfigureTag(name: 't3extblog.spam_check')]
 * Extend AbstractSpamCheck for easy access to the submitted form data.
 */
interface SpamCheckInterface
{
    /**
     * Key of the spam check settings (TypoScript) holding the SPAM points of this check, 0 = disabled.
     */
    public function getIdentifier(): string;

    /**
     * @param array $settings Spam check settings (TypoScript)
     */
    public function isSpam(ServerRequestInterface $request, array $settings): bool;
}
