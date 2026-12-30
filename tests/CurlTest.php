<?php

declare(strict_types=1);

namespace Daraja\Tests;

use Daraja\Http\Curl;
use PHPUnit\Framework\TestCase;
use RuntimeException;

final class CurlTest extends TestCase
{
    private static mixed $server;
    private static string $address;

    public static function setUpBeforeClass(): void
    {
        $socket = stream_socket_server('tcp://127.0.0.1:0');
        self::$address = stream_socket_get_name($socket, false);
        fclose($socket);

        self::$server = proc_open([PHP_BINARY, '-S', self::$address, __DIR__ . '/server/echo.php'], [1 => ['file', '/dev/null', 'w'], 2 => ['file', '/dev/null', 'w']], $pipes);

        for ($i = 0; $i < 100 && !@fsockopen('tcp://' . self::$address); $i++)
        {
            usleep(20000);
        }
    }

    public static function tearDownAfterClass(): void
    {
        proc_terminate(self::$server);
    }

    public function testItSendsTheMethodHeadersAndBody(): void
    {
        [$status, $text] = (new Curl())->Send('POST', 'http://' . self::$address . '/pay', ['Authorization' => 'Bearer abc', 'Content-Type' => 'application/json'], '{"Amount":"1"}');

        $this->assertSame(201, $status);
        $this->assertSame(['POST', '/pay', 'Bearer abc', '{"Amount":"1"}'], json_decode($text, true));
    }

    public function testItThrowsWhenTheServerIsUnreachable(): void
    {
        $this->expectException(RuntimeException::class);
        (new Curl(2))->Send('GET', 'http://127.0.0.1:1/', []);
    }
}
