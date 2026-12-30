<?php

declare(strict_types=1);

namespace Daraja\Schema;

class BillManagerReceiptAcknowledgementPayload extends Payload
{
    public function __construct(
        public string $paymentDate = '',
        public string $paidAmount = '',
        public string $accountReference = '',
        public string $transactionId = '',
        public string $phoneNumber = '',
        public string $fullName = '',
        public string $invoiceName = '',
        public string $externalReference = '',
    ) {
    }
}
