<?php

declare(strict_types=1);

namespace Daraja\Schema;

class BillManagerCancelInvoiceRequestPayload extends Payload
{
    public function __construct(
        public string $externalReference = '',
    ) {
    }
}
