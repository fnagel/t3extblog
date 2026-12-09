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
 * Checks if the comment text contains at least one link.
 */
#[AutoconfigureTag(name: 't3extblog.spam_check')]
class LinkCheck extends AbstractSpamCheck
{
    public function getIdentifier(): string
    {
        return 'link';
    }

    public function isSpam(ServerRequestInterface $request, array $settings): bool
    {
        $text = $this->getComment($request)['text'] ?? null;

        return is_string($text) && preg_match('#\b(https?://|ftp://|www\.)#i', $text) === 1;
    }
}
