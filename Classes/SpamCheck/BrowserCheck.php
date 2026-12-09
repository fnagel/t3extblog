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
 * Checks for headers browsers send when submitting a form of the same website.
 */
#[AutoconfigureTag(name: 't3extblog.spam_check')]
class BrowserCheck implements SpamCheckInterface
{
    public function getIdentifier(): string
    {
        return 'browser';
    }

    public function isSpam(ServerRequestInterface $request, array $settings): bool
    {
        if ($request->getHeaderLine('User-Agent') === '' || $request->getHeaderLine('Accept-Language') === '') {
            return true;
        }

        // Not sent by older browsers and for insecure (HTTP) requests
        $fetchSite = $request->getHeaderLine('Sec-Fetch-Site');
        if ($fetchSite !== '' && $fetchSite !== 'same-origin') {
            return true;
        }

        $sourceHost = $this->getSourceHost($request);

        return $sourceHost === null || strcasecmp($sourceHost, $request->getUri()->getHost()) !== 0;
    }

    /**
     * Host of the page the form has been submitted from.
     */
    protected function getSourceHost(ServerRequestInterface $request): ?string
    {
        // Origin is "null" in privacy-sensitive contexts, the Referer could be missing, too
        foreach (['Origin', 'Referer'] as $header) {
            $host = parse_url($request->getHeaderLine($header), PHP_URL_HOST);

            if (is_string($host) && $host !== '') {
                return $host;
            }
        }

        return null;
    }
}
