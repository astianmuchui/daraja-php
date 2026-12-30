<?php

declare(strict_types=1);

namespace Daraja\Schema;

class ResultParameters extends Payload
{
    public function __construct(
        public ResultParameterList $ResultParameter = new ResultParameterList(),
    ) {
    }
}
