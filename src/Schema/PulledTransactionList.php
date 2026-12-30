<?php

declare(strict_types=1);

namespace Daraja\Schema;

class PulledTransactionList extends FlexList
{
    protected static function Item(array $data): Payload
    {
        return PulledTransaction::From($data);
    }

    public static function From(mixed $value): static
    {
        if (is_array($value) && array_is_list($value) && is_array($value[0] ?? null) && array_is_list($value[0]))
        {
            $value = array_merge(...$value);
        }

        return parent::From($value);
    }
}
