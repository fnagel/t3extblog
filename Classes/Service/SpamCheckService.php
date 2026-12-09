<?php

namespace FelixNagel\T3extblog\Service;

/**
 * This file is part of the "t3extblog" Extension for TYPO3 CMS.
 *
 * For the full copyright and license information, please read the
 * LICENSE.txt file that was distributed with this source code.
 */

use FelixNagel\T3extblog\Event;
use FelixNagel\T3extblog\SpamCheck\AbstractSpamCheck;
use FelixNagel\T3extblog\SpamCheck\SpamCheckInterface;
use FelixNagel\T3extblog\Utility\FrontendUtility;
use Psr\EventDispatcher\EventDispatcherInterface;
use Symfony\Component\DependencyInjection\Attribute\AutowireIterator;

/**
 * Handles spam check.
 *
 * Sums up the SPAM points of all checks tagged with "t3extblog.spam_check", see SpamCheckInterface.
 */
class SpamCheckService implements SpamCheckServiceInterface
{
    /**
     * @param iterable<SpamCheckInterface> $spamChecks
     */
    public function __construct(
        protected readonly EventDispatcherInterface $eventDispatcher,
        #[AutowireIterator('t3extblog.spam_check')]
        protected readonly iterable $spamChecks,
    ) {
    }

    /**
     * Checks GET / POST parameter for SPAM.
     */
    public function process(array $settings): int
    {
        if (!$settings['enable']) {
            return 0;
        }

        // @todo Replace this with a request argument
        $request = FrontendUtility::getRequest();

        $spamPoints = 0;
        foreach ($this->spamChecks as $spamCheck) {
            $points = (int)($settings[$spamCheck->getIdentifier()] ?? 0);

            if ($points !== 0 && $spamCheck->isSpam($request, $settings)) {
                $spamPoints += $points;
            }
        }

        /** @var Event\SpamCheckEvent $event */
        $event = $this->eventDispatcher->dispatch(
            new Event\SpamCheckEvent($settings, AbstractSpamCheck::getArguments($request), $spamPoints)
        );

        return $event->getSpamPoints();
    }
}
