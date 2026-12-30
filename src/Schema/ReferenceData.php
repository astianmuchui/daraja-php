<?php

declare(strict_types=1);

namespace Daraja\Schema;

class ReferenceData extends Payload
{
    public function __construct(
        public ReferenceItemList $ReferenceItem = new ReferenceItemList(),
    ) {
    }
}
