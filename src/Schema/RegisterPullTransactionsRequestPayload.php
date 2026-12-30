<?php

declare(strict_types=1);

namespace Daraja\Schema;

class RegisterPullTransactionsRequestPayload extends Payload
{
    public function __construct(
        public string $ShortCode = '',
        public string $RequestType = '',
        public string $NominatedNumber = '',
        public string $CallBackURL = '',
    ) {
    }
}
