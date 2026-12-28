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

use GuzzleHttp\Client;
use GuzzleHttp\Psr7\Response;
use Hyperf\Guzzle\ClientFactory;
use Hyperf\Tracer\Adapter\HttpClientFactory;
use Mockery;
use Mockery\Adapter\Phpunit\MockeryPHPUnitIntegration;
use PHPUnit\Framework\TestCase;

/**
 * @internal
 * @coversNothing
 */
final class HttpClientFactoryTest extends TestCase
{
    use MockeryPHPUnitIntegration;

    public function testContentLengthHeaderIsString(): void
    {
        $requestOptions = [];
        $client = Mockery::mock(Client::class);
        $client->shouldReceive('post')
            ->once()
            ->withArgs(static function (string $url, array $options) use (&$requestOptions): bool {
                $requestOptions = $options;
                return $url === 'https://zipkin.test/api/v2/spans';
            })
            ->andReturn(new Response(202));

        $clientFactory = Mockery::mock(ClientFactory::class);
        $clientFactory->shouldReceive('create')->once()->andReturn($client);

        $reporter = (new HttpClientFactory($clientFactory))->build([
            'endpoint_url' => 'https://zipkin.test/api/v2/spans',
        ]);
        $reporter('payload');

        $this->assertSame('7', $requestOptions['headers']['Content-Length']);
    }
}
