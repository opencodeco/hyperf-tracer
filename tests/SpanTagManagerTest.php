<?php

declare(strict_types=1);
/**
 * This file is part of Hyperf.
 *
 * @link     https://www.hyperf.io
 * @document https://hyperf.wiki
 * @contact  group@hyperf.io
 * @license  https://github.com/hyperf/hyperf/blob/master/LICENSE
 */
namespace HyperfTest\Tracer;

use Hyperf\Tracer\SpanTagManager;
use PHPUnit\Framework\TestCase;

/**
 * @internal
 * @covers \Hyperf\Tracer\SpanTagManager
 */
final class SpanTagManagerTest extends TestCase
{
    public function testBodyTagsAreOptIn(): void
    {
        $manager = new SpanTagManager();

        self::assertFalse($manager->has('request', 'body'));
        self::assertFalse($manager->has('response', 'body'));

        $manager->apply(['request' => ['body' => 'request.body']]);

        self::assertTrue($manager->has('request', 'body'));
        self::assertSame('request.body', $manager->get('request', 'body'));
        self::assertFalse($manager->has('response', 'body'));
    }
}
