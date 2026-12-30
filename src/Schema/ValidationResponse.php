<?php

declare(strict_types=1);

namespace Daraja\Schema;

class ValidationResponse extends Payload
{
    public function __construct(
        public string $ResultCode = '',
        public string $ResultDesc = '',
    ) {
    }
}
