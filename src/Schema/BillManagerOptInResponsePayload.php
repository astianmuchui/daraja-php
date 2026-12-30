<?php

declare(strict_types=1);

namespace Daraja\Schema;

class BillManagerOptInResponsePayload extends Payload
{
    public function __construct(
        public string $app_key = '',
        public string $resmsg = '',
        public string $rescode = '',
    ) {
    }
}
