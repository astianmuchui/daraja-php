<?php

declare(strict_types=1);

namespace Daraja\Schema;

class ReversalRequestPayload extends Payload
{
    public function __construct(
        public string $Initiator = '',
        public string $SecurityCredential = '',
        public string $CommandID = '',
        public string $TransactionID = '',
        public string $Amount = '',
        public string $ReceiverParty = '',
        public string $RecieverIdentifierType = '',
        public string $ResultURL = '',
        public string $QueueTimeOutURL = '',
        public string $Remarks = '',
    ) {
    }
}
