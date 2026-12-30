<?php

declare(strict_types=1);

namespace Daraja\Schema;

class BillManagerPaymentsReconGenericResponse extends Payload
{
    public function __construct(
        public string $resmsg = '',
        public string $rescode = '',
    ) {
    }
}
