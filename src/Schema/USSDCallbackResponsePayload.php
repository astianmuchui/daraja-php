<?php

declare(strict_types=1);

namespace Daraja\Schema;

class USSDCallbackResponsePayload extends Payload
{
    public function __construct(
        public string $resultCode = '',
        public string $resultDesc = '',
        public string $requestId = '',
        public string $amount = '',
        public string $paymentReference = '',
        public string $resultType = '',
        public string $conversationID = '',
        public string $transactionId = '',
        public string $status = '',
    ) {
    }
}
