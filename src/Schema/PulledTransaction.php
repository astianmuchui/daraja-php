<?php

declare(strict_types=1);

namespace Daraja\Schema;

class PulledTransaction extends Payload
{
    public function __construct(
        public string $transactionId = '',
        public string $trxDate = '',
        public string $msisdn = '',
        public string $sender = '',
        public string $transactiontype = '',
        public string $billreference = '',
        public string $amount = '',
        public string $organizationname = '',
    ) {
    }
}
