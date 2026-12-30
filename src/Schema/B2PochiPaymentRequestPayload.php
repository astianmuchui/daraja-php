<?php

declare(strict_types=1);

namespace Daraja\Schema;

class B2PochiPaymentRequestPayload extends Payload
{
    public function __construct(
        public string $OriginatorConversationID = '',
        public string $InitiatorName = '',
        public string $SecurityCredential = '',
        public string $CommandID = '',
        public string $Amount = '',
        public string $PartyA = '',
        public string $PartyB = '',
        public string $Remarks = '',
        public string $QueueTimeOutURL = '',
        public string $ResultURL = '',
        public string $Occasion = '',
    ) {
    }
}
