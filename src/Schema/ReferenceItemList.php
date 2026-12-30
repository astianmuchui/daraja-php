<?php

declare(strict_types=1);

namespace Daraja\Schema;

class ReferenceItemList extends FlexList
{
    protected static function Item(array $data): Payload
    {
        return ReferenceItem::From($data);
    }

    public function Get(string $key): string
    {
        foreach ($this->Items as $item)
        {
            if ($item->Key === $key)
            {
                return $item->Value;
            }
        }

        return '';
    }
}
