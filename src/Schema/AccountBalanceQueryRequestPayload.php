<?php

declare(strict_types=1);

namespace Daraja\Schema;

class AccountBalanceQueryRequestPayload extends Payload
{
    public function __construct(
        public string $Initiator = '',
        public string $SecurityCredential = '',
        public string $CommandID = '',
        public string $PartyA = '',
        public string $IdentifierType = '',
        public string $Remarks = '',
        public string $QueueTimeOutURL = '',
        public string $ResultURL = '',
    ) {
    }
}
