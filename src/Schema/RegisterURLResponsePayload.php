<?php

declare(strict_types=1);

namespace Daraja\Schema;

class RegisterURLResponsePayload extends Payload
{
    public function __construct(
        public string $OriginatorConversationID = '',
        public string $OriginatorCoversationID = '',
        public string $ResponseDescription = '',
    ) {
    }
}
