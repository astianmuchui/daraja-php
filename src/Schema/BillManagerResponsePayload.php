<?php

declare(strict_types=1);

namespace Daraja\Schema;

class BillManagerResponsePayload extends Payload
{
    public function __construct(
        public string $Status_Message = '',
        public string $resmsg = '',
        public string $rescode = '',
    ) {
    }
}
