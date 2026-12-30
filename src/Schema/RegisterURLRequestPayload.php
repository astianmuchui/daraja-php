<?php

declare(strict_types=1);

namespace Daraja\Schema;

class RegisterURLRequestPayload extends Payload
{
    public function __construct(
        public string $ShortCode = '',
        public string $ResponseType = '',
        public string $ConfirmationURL = '',
        public string $ValidationURL = '',
    ) {
    }
}
