<?php

declare(strict_types=1);

namespace FelixNagel\T3extblog\Tests\Unit\Service;

/*
 * This file is part of the "t3extblog" Extension for TYPO3 CMS.
 *
 * For the full copyright and license information, please read the
 * LICENSE.txt file that was distributed with this source code.
 */

use FelixNagel\T3extblog\Event\SpamCheckEvent;
use FelixNagel\T3extblog\Service\SpamCheckService;
use FelixNagel\T3extblog\SpamCheck\SpamCheckInterface;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\MockObject\MockObject;
use Psr\EventDispatcher\EventDispatcherInterface;
use TYPO3\CMS\Core\Http\ServerRequest;
use TYPO3\TestingFramework\Core\Unit\UnitTestCase;

#[CoversClass(SpamCheckService::class)]
final class SpamCheckServiceTest extends UnitTestCase
{
    private EventDispatcherInterface&MockObject $eventDispatcherMock;

    protected function setUp(): void
    {
        parent::setUp();
        $this->eventDispatcherMock = $this->createMock(EventDispatcherInterface::class);
        $this->eventDispatcherMock->method('dispatch')->willReturnArgument(0);

        $GLOBALS['TYPO3_REQUEST'] = (new ServerRequest('http://example.com/', 'POST'))
            ->withQueryParams(['tx_t3extblog' => ['human' => '1', 'author' => 'query']])
            ->withParsedBody(['tx_t3extblog' => ['author' => '']]);
    }

    protected function tearDown(): void
    {
        unset($GLOBALS['TYPO3_REQUEST']);
        parent::tearDown();
    }

    #[Test]
    public function processReturnsZeroWhenSpamCheckIsDisabled(): void
    {
        $check = $this->createMock(SpamCheckInterface::class);
        $check->method('getIdentifier')->willReturn('foo');
        $check->expects(self::never())->method('isSpam');
        $this->eventDispatcherMock->expects(self::never())->method('dispatch');

        $result = $this->createSubject($check)->process(['enable' => false, 'foo' => 5]);

        self::assertSame(0, $result);
    }

    #[Test]
    public function processSumsUpPointsOfChecksDetectingSpam(): void
    {
        $this->eventDispatcherMock->expects(self::once())->method('dispatch');

        $result = $this->createSubject(
            $this->createCheck('foo', true),
            $this->createCheck('bar', false),
            $this->createCheck('baz', true),
        )->process(['enable' => true, 'foo' => 3, 'bar' => 5, 'baz' => '4']);

        self::assertSame(7, $result);
    }

    #[Test]
    public function processSupportsNegativePoints(): void
    {
        $result = $this->createSubject(
            $this->createCheck('foo', true),
            $this->createCheck('bar', true),
        )->process(['enable' => true, 'foo' => 6, 'bar' => -4]);

        self::assertSame(2, $result);
    }

    #[Test]
    public function processSkipsDisabledAndUnconfiguredChecks(): void
    {
        $disabledCheck = $this->createMock(SpamCheckInterface::class);
        $disabledCheck->method('getIdentifier')->willReturn('foo');
        $disabledCheck->expects(self::never())->method('isSpam');

        $unconfiguredCheck = $this->createMock(SpamCheckInterface::class);
        $unconfiguredCheck->method('getIdentifier')->willReturn('bar');
        $unconfiguredCheck->expects(self::never())->method('isSpam');

        $result = $this->createSubject($disabledCheck, $unconfiguredCheck)->process(['enable' => true, 'foo' => 0]);

        self::assertSame(0, $result);
    }

    #[Test]
    public function processPassesRequestAndSettingsToChecks(): void
    {
        $settings = ['enable' => true, 'foo' => 1];

        $check = $this->createMock(SpamCheckInterface::class);
        $check->method('getIdentifier')->willReturn('foo');
        $check->expects(self::once())->method('isSpam')
            ->with(self::identicalTo($GLOBALS['TYPO3_REQUEST']), $settings)
            ->willReturn(true);

        self::assertSame(1, $this->createSubject($check)->process($settings));
    }

    #[Test]
    public function processPassesMergedArgumentsAndSettingsToEvent(): void
    {
        $settings = ['enable' => true, 'foo' => 1];

        $this->eventDispatcherMock->expects(self::once())->method('dispatch')
            ->with(self::callback(
                static fn (SpamCheckEvent $event): bool => $event->getArguments() === ['human' => '1', 'author' => '']
                    && $event->getSettings() === $settings
                    && $event->getSpamPoints() === 1
            ));

        $this->createSubject($this->createCheck('foo', true))->process($settings);
    }

    #[Test]
    public function processReturnsSpamPointsModifiedByEvent(): void
    {
        $eventDispatcher = $this->createMock(EventDispatcherInterface::class);
        $eventDispatcher->method('dispatch')->willReturnCallback(
            static function (SpamCheckEvent $event): SpamCheckEvent {
                $event->setSpamPoints($event->getSpamPoints() + 10);
                return $event;
            }
        );

        $result = (new SpamCheckService($eventDispatcher, [$this->createCheck('foo', true)]))
            ->process(['enable' => true, 'foo' => 3]);

        self::assertSame(13, $result);
    }

    private function createSubject(SpamCheckInterface ...$checks): SpamCheckService
    {
        return new SpamCheckService($this->eventDispatcherMock, $checks);
    }

    private function createCheck(string $identifier, bool $isSpam): SpamCheckInterface
    {
        $check = $this->createStub(SpamCheckInterface::class);
        $check->method('getIdentifier')->willReturn($identifier);
        $check->method('isSpam')->willReturn($isSpam);

        return $check;
    }
}
