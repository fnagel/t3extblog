<?php

namespace FelixNagel\T3extblog\SpamCheck;

/**
 * This file is part of the "t3extblog" Extension for TYPO3 CMS.
 *
 * For the full copyright and license information, please read the
 * LICENSE.txt file that was distributed with this source code.
 */

use Psr\Http\Message\ServerRequestInterface;
use Symfony\Component\DependencyInjection\Attribute\AutoconfigureTag;

/**
 * Checks the time between the first form interaction and the form submit.
 *
 * The seconds are measured client side and written into a hidden field (see SpamCheck partial and Form.js),
 * so this works with cached pages and does not depend on the client clock. An empty field indicates
 * a client without JavaScript or without any real user interaction (focus or input events).
 *
 * The field name is neutral on purpose to not attract bots looking for typical SPAM protection fields.
 */
#[AutoconfigureTag(name: 't3extblog.spam_check')]
class CompletionTimeCheck extends AbstractSpamCheck
{
    /**
     * Hidden field name within the "tx_t3extblog" namespace, see SpamCheck partial.
     */
    protected const FIELD = 'token';

    /**
     * Minimum time in seconds, if not configured via "completionTimeMinimum" setting.
     */
    protected const DEFAULT_MINIMUM = 3;

    public function getIdentifier(): string
    {
        return 'completionTime';
    }

    public function isSpam(ServerRequestInterface $request, array $settings): bool
    {
        $seconds = $this->getArguments($request)[self::FIELD] ?? null;

        if (!is_string($seconds) || !ctype_digit($seconds)) {
            return true;
        }

        return (int)$seconds < (int)($settings['completionTimeMinimum'] ?? self::DEFAULT_MINIMUM);
    }
}
