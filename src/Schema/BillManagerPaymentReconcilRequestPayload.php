<?php

declare(strict_types=1);

namespace Daraja\Schema;

class BillManagerPaymentReconcilRequestPayload extends Payload
{
    public function __construct(
        public string $transactionId = '',
        public string $paidAmount = '',
        public string $msisdn = '',
        public string $dateCreated = '',
        public string $accountReference = '',
        public string $shortCode = '',
    ) {
    }
}
