<?php

declare(strict_types=1);

namespace Daraja\Schema;

class LipaNaMpesaOnlineRequestPayload extends Payload
{
    public function __construct(
        public string $BusinessShortCode = '',
        public string $Password = '',
        public string $Timestamp = '',
        public string $TransactionType = '',
        public string $Amount = '',
        public string $PartyA = '',
        public string $PartyB = '',
        public string $PhoneNumber = '',
        public string $CallBackURL = '',
        public string $AccountReference = '',
        public string $TransactionDesc = '',
    ) {
    }
}
