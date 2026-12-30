<?php

declare(strict_types=1);

namespace Daraja\Schema;

class BusinessToBuyGoodsTransactionRequestPayload extends Payload
{
    public function __construct(
        public string $Initiator = '',
        public string $SecurityCredential = '',
        public string $CommandID = '',
        public string $SenderIdentifierType = '',
        public string $RecieverIdentifierType = '',
        public string $Amount = '',
        public string $PartyA = '',
        public string $PartyB = '',
        public string $AccountReference = '',
        public string $Requester = '',
        public string $Remarks = '',
        public string $QueueTimeOutURL = '',
        public string $ResultURL = '',
    ) {
    }
}
