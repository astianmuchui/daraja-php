<?php

declare(strict_types=1);

namespace Daraja\Schema;

class BillManagerSingleInvoiceRequestPayload extends Payload
{
    public function __construct(
        public string $externalReference = '',
        public string $billedFullName = '',
        public string $billedPhoneNumber = '',
        public string $billedPeriod = '',
        public string $invoiceName = '',
        public string $dueDate = '',
        public string $accountReference = '',
        public string $amount = '',
        public array $invoiceItems = [],
    ) {
    }
}
