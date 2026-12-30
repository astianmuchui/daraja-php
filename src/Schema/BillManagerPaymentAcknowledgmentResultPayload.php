<?php

declare(strict_types=1);

namespace Daraja\Schema;

class BillManagerPaymentAcknowledgmentResultPayload extends Payload
{
    public function __construct(
        public string $statusCode = '',
        public string $statusMessage = '',
        public string $transactionId = '',
        public string $accountReference = '',
    ) {
    }
}
