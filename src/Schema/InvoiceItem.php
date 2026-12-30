<?php

declare(strict_types=1);

namespace Daraja\Schema;

class InvoiceItem extends Payload
{
    public function __construct(
        public string $itemName = '',
        public string $amount = '',
    ) {
    }
}
