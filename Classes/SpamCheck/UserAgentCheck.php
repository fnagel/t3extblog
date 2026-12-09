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
 * Checks if the client sends a user agent.
 *
 * @todo Remove this in next major version!
 * @deprecated
 */
#[AutoconfigureTag(name: 't3extblog.spam_check')]
class UserAgentCheck implements SpamCheckInterface
{
    public function getIdentifier(): string
    {
        return 'userAgent';
    }

    public function isSpam(ServerRequestInterface $request, array $settings): bool
    {
        // Only called if SPAM points are configured for this check
        trigger_error(
            'The "userAgent" SPAM check setting is deprecated and will be removed.'
            . ' Use the "browser" SPAM check setting instead, which includes the user agent check.',
            E_USER_DEPRECATED
        );

        return $request->getHeaderLine('User-Agent') === '';
    }
}
