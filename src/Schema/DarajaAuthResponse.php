<?php

declare(strict_types=1);

namespace Daraja\Schema;

class DarajaAuthResponse extends Payload
{
    public function __construct(
        public string $access_token = '',
        public string $expires_in = '',
    ) {
    }
}
