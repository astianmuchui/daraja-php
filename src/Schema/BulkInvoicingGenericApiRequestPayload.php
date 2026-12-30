<?php

declare(strict_types=1);

namespace Daraja\Schema;

class BulkInvoicingGenericApiRequestPayload extends Payload
{
    public function __construct(
        public array $invoices = [],
    ) {
    }
}
