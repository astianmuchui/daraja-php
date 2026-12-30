<?php

declare(strict_types=1);

namespace Daraja\Schema;

class ResultParameter extends Payload
{
    public function __construct(
        public string $Key = '',
        public string $Value = '',
    ) {
    }
}
