<?php

namespace FelixNagel\T3extblog\SpamCheck;

/**
 * This file is part of the "t3extblog" Extension for TYPO3 CMS.
 *
 * For the full copyright and license information, please read the
 * LICENSE.txt file that was distributed with this source code.
 */

use Psr\Http\Message\ServerRequestInterface;
use TYPO3\CMS\Core\Utility\ArrayUtility;

/**
 * Provides access to the submitted form data.
 */
abstract class AbstractSpamCheck implements SpamCheckInterface
{
    /**
     * Merged GET / POST parameters of the fake "tx_t3extblog" namespace (e.g. honeypot fields, see SpamCheck partial).
     */
    public static function getArguments(ServerRequestInterface $request): array
    {
        $arguments = $request->getQueryParams()['tx_t3extblog'] ?? [];
        ArrayUtility::mergeRecursiveWithOverrule($arguments, $request->getParsedBody()['tx_t3extblog'] ?? []);

        return $arguments;
    }

    protected function getComment(ServerRequestInterface $request): array
    {
        return $request->getParsedBody()['tx_t3extblog_blogsystem']['newComment'] ?? [];
    }
}
