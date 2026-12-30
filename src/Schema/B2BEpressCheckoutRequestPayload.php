<?php

declare(strict_types=1);

namespace Daraja\Schema;

class B2BEpressCheckoutRequestPayload extends Payload
{
    public function __construct(
        public string $primaryShortCode = '',
        public string $receiverShortCode = '',
        public string $amount = '',
        public string $paymentRef = '',
        public string $callbackUrl = '',
        public string $partnerName = '',
        public string $RequestRefID = '',
    ) {
    }
}
