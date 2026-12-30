<?php

declare(strict_types=1);

namespace Daraja\Schema;

class LipaNaMpesaOnlinePaymentResponsePayload extends Payload
{
    public function __construct(
        public string $MerchantRequestID = '',
        public string $CheckoutRequestID = '',
        public string $ResponseCode = '',
        public string $ResponseDescription = '',
        public string $CustomerMessage = '',
    ) {
    }
}
