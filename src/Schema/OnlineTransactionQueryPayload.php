<?php

declare(strict_types=1);

namespace Daraja\Schema;

class OnlineTransactionQueryPayload extends Payload
{
    public function __construct(
        public string $BusinessShortCode = '',
        public string $Password = '',
        public string $Timestamp = '',
        public string $CheckoutRequestID = '',
    ) {
    }
}
