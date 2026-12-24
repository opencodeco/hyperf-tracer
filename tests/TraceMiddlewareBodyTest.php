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
namespace HyperfTest\Tracer\Middleware;

use GuzzleHttp\Psr7\BufferStream;
use GuzzleHttp\Psr7\Utils;
use Hyperf\Contract\ConfigInterface;
use Hyperf\Tracer\Middleware\TraceMiddleware;
use Hyperf\Tracer\SpanTagManager;
use Hyperf\Tracer\SwitchManager;
use Mockery;
use OpenTracing\Tracer;
use PHPUnit\Framework\TestCase;
use Psr\Http\Message\StreamInterface;

/**
 * @internal
 * @covers \Hyperf\Tracer\Middleware\TraceMiddleware
 */
final class TraceMiddlewareBodyTest extends TestCase
{
    public function testSeekableBodyIsReadAndCursorIsPreserved(): void
    {
        $body = Utils::streamFor('payload');
        $body->seek(3);

        $this->assertSame('payload', $this->readBody($body));
        $this->assertSame(3, $body->tell());
    }

    public function testNonSeekableBodyIsNotConsumed(): void
    {
        $body = new BufferStream();
        $body->write('payload');

        $this->assertSame('', $this->readBody($body));
        $this->assertSame('payload', (string) $body);
    }

    private function readBody(StreamInterface $body): string
    {
        $middleware = new class(Mockery::mock(Tracer::class), new SwitchManager(), new SpanTagManager(), Mockery::mock(ConfigInterface::class)->allows('get')->andReturn([])->getMock()) extends TraceMiddleware {
            public function read(StreamInterface $body): string
            {
                return $this->readBody($body);
            }
        };

        return $middleware->read($body);
    }
}
