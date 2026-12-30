<?php

declare(strict_types=1);

namespace Daraja\Schema;

class AccountBalanceQueryResponsePayload extends Payload
{
    public function __construct(
        public string $OriginatorConversationID = '',
        public string $ConversationID = '',
        public string $ResponseCode = '',
        public string $ResponseDescription = '',
    ) {
    }
}
