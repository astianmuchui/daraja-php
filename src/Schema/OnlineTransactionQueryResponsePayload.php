<?php

declare(strict_types=1);

namespace Daraja\Schema;

class OnlineTransactionQueryResponsePayload extends Payload
{
    public function __construct(
        public string $ResponseCode = '',
        public string $ResponseDescription = '',
        public string $MerchantRequestID = '',
        public string $CheckoutRequestID = '',
        public string $ResultCode = '',
        public string $ResultDesc = '',
    ) {
    }
}
