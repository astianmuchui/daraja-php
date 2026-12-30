<?php

declare(strict_types=1);

namespace Daraja\Schema;

class QueryPullTransactionsRequestPayload extends Payload
{
    public function __construct(
        public string $ShortCode = '',
        public string $StartDate = '',
        public string $EndDate = '',
        public string $OffSetValue = '',
    ) {
    }
}
