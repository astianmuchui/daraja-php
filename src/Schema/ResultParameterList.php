<?php

declare(strict_types=1);

namespace Daraja\Schema;

class ResultParameterList extends FlexList
{
    protected static function Item(array $data): Payload
    {
        return ResultParameter::From($data);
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
