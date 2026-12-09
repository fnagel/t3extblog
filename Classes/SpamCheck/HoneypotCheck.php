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
 * Checks the hidden honeypot fields, see SpamCheck partial.
 */
#[AutoconfigureTag(name: 't3extblog.spam_check')]
class HoneypotCheck extends AbstractSpamCheck
{
    public function getIdentifier(): string
    {
        return 'honeypot';
    }

    public function isSpam(ServerRequestInterface $request, array $settings): bool
    {
        $arguments = $this->getArguments($request);

        foreach (['author', 'link', 'text'] as $field) {
            if (($arguments[$field] ?? null) !== '') {
                return true;
            }
        }

        return ($arguments['timestamp'] ?? null) !== '1368283172';
    }
}
