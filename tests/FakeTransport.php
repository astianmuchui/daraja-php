<?php

declare(strict_types=1);

namespace Daraja\Tests;

use Daraja\Http\Transport;
use RuntimeException;

final class FakeTransport implements Transport
{
    public array $Sent = [];
    public int $Logins = 0;

    public function __construct(
        private array $replies = [],
        private array $login = [200, '{"access_token":"token-1","expires_in":"3599"}'],
    ) {
    }

    public function Send(string $method, string $url, array $headers, string $body = ''): array
    {
        if (str_contains($url, '/oauth/'))
        {
            $this->Logins++;
            $this->Sent[] = compact('method', 'url', 'headers', 'body');

            return $this->login;
        }

        $this->Sent[] = compact('method', 'url', 'headers', 'body');
        $reply = array_shift($this->replies) ?? [200, '{}'];

        if ($reply instanceof RuntimeException)
        {
            throw $reply;
        }

        return $reply;
    }

    public function Last(): array
    {
        return $this->Sent[array_key_last($this->Sent)];
    }
}
