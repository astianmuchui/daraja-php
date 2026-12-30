<?php

declare(strict_types=1);

namespace Daraja\Http;

interface Transport
{
    public function Send(string $method, string $url, array $headers, string $body = ''): array;
}
