<?php

declare(strict_types=1);

namespace Daraja\Schema;

class B2BExpressCheckoutResponsePayload extends Payload
{
    public function __construct(
        public string $code = '',
        public string $status = '',
    ) {
    }
}
