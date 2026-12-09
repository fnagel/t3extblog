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
 * Checks the "I am human" checkbox, see IsHuman partial.
 */
#[AutoconfigureTag(name: 't3extblog.spam_check')]
class HumanCheckboxCheck extends AbstractSpamCheck
{
    public function getIdentifier(): string
    {
        return 'isHumanCheckbox';
    }

    public function isSpam(ServerRequestInterface $request, array $settings): bool
    {
        return empty($this->getArguments($request)['human']);
    }
}
