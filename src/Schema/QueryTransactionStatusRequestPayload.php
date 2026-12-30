<?php

declare(strict_types=1);

namespace Daraja\Schema;

class QueryTransactionStatusRequestPayload extends Payload
{
    public function __construct(
        public string $Initiator = '',
        public string $SecurityCredential = '',
        public string $CommandID = '',
        public string $TransactionID = '',
        public string $PartyA = '',
        public string $IdentifierType = '',
        public string $ResultURL = '',
        public string $QueueTimeOutURL = '',
        public string $Remarks = '',
        public string $Occasion = '',
    ) {
    }
}
