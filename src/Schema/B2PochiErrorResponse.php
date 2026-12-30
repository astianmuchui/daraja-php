<?php

declare(strict_types=1);

namespace Daraja\Schema;

class B2PochiErrorResponse extends Payload
{
    public function __construct(
        public string $requestId = '',
        public string $errorCode = '',
        public string $errorMessage = '',
    ) {
    }
}
