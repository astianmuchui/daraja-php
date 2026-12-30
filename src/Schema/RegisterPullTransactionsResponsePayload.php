<?php

declare(strict_types=1);

namespace Daraja\Schema;

class RegisterPullTransactionsResponsePayload extends Payload
{
    public function __construct(
        public string $ResponseRefID = '',
        public string $ResponseStatus = '',
        public string $ShortCode = '',
        public string $ResponseDescription = '',
    ) {
    }
}
