<?php

declare(strict_types=1);

namespace Daraja\Schema;

class Result extends Payload
{
    public function __construct(
        public string $ResultType = '',
        public string $ResultCode = '',
        public string $ResultDesc = '',
        public string $OriginatorConversationID = '',
        public string $ConversationID = '',
        public string $TransactionID = '',
        public ResultParameters $ResultParameters = new ResultParameters(),
        public ReferenceData $ReferenceData = new ReferenceData(),
    ) {
    }
}
