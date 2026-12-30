<?php

declare(strict_types=1);

namespace Daraja\Http;

use RuntimeException;

final class Curl implements Transport
{
    public function __construct(private int $timeout = 30)
    {
    }

    public function Send(string $method, string $url, array $headers, string $body = ''): array
    {
        $lines = [];

        foreach ($headers as $name => $value)
        {
            $lines[] = "$name: $value";
        }

        $curl = curl_init($url);

        curl_setopt_array($curl, [
            CURLOPT_CUSTOMREQUEST => $method,
            CURLOPT_HTTPHEADER => $lines,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_CONNECTTIMEOUT => $this->timeout,
            CURLOPT_TIMEOUT => $this->timeout,
        ]);

        if ($body !== '')
        {
            curl_setopt($curl, CURLOPT_POSTFIELDS, $body);
        }

        $response = curl_exec($curl);

        if ($response === false)
        {
            throw new RuntimeException('daraja: ' . curl_error($curl));
        }

        return [curl_getinfo($curl, CURLINFO_RESPONSE_CODE), (string) $response];
    }
}
