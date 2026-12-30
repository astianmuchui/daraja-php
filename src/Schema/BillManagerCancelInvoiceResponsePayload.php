<?php

declare(strict_types=1);

namespace Daraja\Schema;

class BillManagerCancelInvoiceResponsePayload extends Payload
{
    public function __construct(
        public string $Status_Message = '',
        public string $resmsg = '',
        public string $rescode = '',
        public array $errors = [],
    ) {
    }
}
