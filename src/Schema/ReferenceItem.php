<?php

declare(strict_types=1);

namespace Daraja\Schema;

class ReferenceItem extends Payload
{
    public function __construct(
        public string $Key = '',
        public string $Value = '',
    ) {
    }
}
