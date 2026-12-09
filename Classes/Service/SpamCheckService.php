<?php

namespace FelixNagel\T3extblog\Service;

/**
 * This file is part of the "t3extblog" Extension for TYPO3 CMS.
 *
 * For the full copyright and license information, please read the
 * LICENSE.txt file that was distributed with this source code.
 */

use FelixNagel\T3extblog\Event;
use FelixNagel\T3extblog\Utility\FrontendUtility;
use Psr\EventDispatcher\EventDispatcherInterface;
use TYPO3\CMS\Core\Utility\ArrayUtility;

/**
 * Handles spam check.
 */
class SpamCheckService implements SpamCheckServiceInterface
{
    public function __construct(protected readonly EventDispatcherInterface $eventDispatcher)
    {
    }

    /**
     * Checks GET / POST parameter for SPAM.
     *
     * @SuppressWarnings("PHPMD.CyclomaticComplexity")
     * @SuppressWarnings("PHPMD.NPathComplexity")
     */
    public function process(array $settings): int
    {
        // @todo Replace this with a request argument
        $request = FrontendUtility::getRequest();

        $spamPoints = 0;
        $arguments = $request->getQueryParams()['tx_t3extblog'] ?? [];
        ArrayUtility::mergeRecursiveWithOverrule($arguments, $request->getParsedBody()['tx_t3extblog'] ?? []);

        if (!$settings['enable']) {
            return $spamPoints;
        }

        if ($settings['honeypot'] && !$this->checkHoneyPotFields($arguments)) {
            $spamPoints += (int) $settings['honeypot'];
        }

        if ($settings['isHumanCheckbox'] && (!isset($arguments['human']) && empty($arguments['human']))) {
            $spamPoints += (int) $settings['isHumanCheckbox'];
        }

        if ($settings['cookie'] && !isset($_COOKIE['fe_typo_user'])) {
            $spamPoints += (int) $settings['cookie'];
        }

        if ($settings['userAgent'] && FrontendUtility::getNormalizedParams()->getHttpUserAgent() === '') {
            $spamPoints += (int) $settings['userAgent'];
        }

        $comment = $request->getParsedBody()['tx_t3extblog_blogsystem']['newComment'] ?? [];

        if (isset($settings['link']) && $settings['link'] &&
            isset($comment['text']) && $this->checkTextForLinks($comment['text'])
        ) {
            $spamPoints += (int) $settings['link'];
        }

        if (isset($settings['duplicate']) && $settings['duplicate'] && $this->checkForDuplicateStrings($comment)) {
            $spamPoints += (int) $settings['duplicate'];
        }

        /** @var Event\SpamCheckEvent $event */
        $event = $this->eventDispatcher->dispatch(
            new Event\SpamCheckEvent($settings, $arguments, $spamPoints)
        );

        return $event->getSpamPoints();
    }

    /**
     * Checks honeypot fields.
     */
    protected function checkHoneyPotFields(array $arguments): bool
    {
        if (!isset($arguments['author']) || strlen($arguments['author']) > 0) {
            return false;
        }

        if (!isset($arguments['link']) || strlen($arguments['link']) > 0) {
            return false;
        }

        if (!isset($arguments['text']) || strlen($arguments['text']) > 0) {
            return false;
        }

        if (!isset($arguments['timestamp']) || $arguments['timestamp'] !== '1368283172') {
            return false;
        }

        return true;
    }

    protected function checkTextForLinks(string $string): bool
    {
        return preg_match('#\b(https?://|ftp://|www\.)#i', $string) > 0;
    }

    protected function checkForDuplicateStrings(array $comment): bool
    {
        $duplicateFields = [
            $comment['author'],
            $comment['title'],
            $comment['text'],
        ];

        return count($duplicateFields) !== count(array_unique($duplicateFields));
    }
}
