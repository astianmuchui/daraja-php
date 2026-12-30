<?php

declare(strict_types=1);

namespace Daraja\Schema;

class QueryPullTransactionsResponsePayload extends Payload
{
    public function __construct(
        public string $ResponseStatus = '',
        public string $ResponseCode = '',
        public string $ResponseMessage = '',
        public string $ResponseDescription = '',
        public string $ResponseRefID = '',
        public string $ShortCode = '',
        public string $StartDate = '',
        public string $EndDate = '',
        public string $OffSetValue = '',
        public PulledTransactionList $Response = new PulledTransactionList(),
    ) {
    }
}
