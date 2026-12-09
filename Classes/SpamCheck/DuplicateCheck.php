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
 * Checks for duplicate text in comment author, title and text.
 */
#[AutoconfigureTag(name: 't3extblog.spam_check')]
class DuplicateCheck extends AbstractSpamCheck
{
    public function getIdentifier(): string
    {
        return 'duplicate';
    }

    public function isSpam(ServerRequestInterface $request, array $settings): bool
    {
        $comment = $this->getComment($request);

        // Ignore empty fields, e.g. the optional title
        $values = array_filter(
            [$comment['author'] ?? null, $comment['title'] ?? null, $comment['text'] ?? null],
            static fn (mixed $value): bool => is_string($value) && $value !== ''
        );

        return count($values) !== count(array_unique($values));
    }
}
