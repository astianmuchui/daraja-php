<?php

declare(strict_types=1);

namespace Daraja\Schema;

class CallbackPayload extends Payload
{
    public function __construct(
        public Result $Result = new Result(),
    ) {
    }
}
