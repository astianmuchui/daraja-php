<?php

declare(strict_types=1);

namespace Daraja\Schema;

final class Flex
{
    public static function String(mixed $value): string
    {
        if ($value === null)
        {
            return '';
        }

        if (is_string($value))
        {
            return $value;
        }

        return (string) json_encode($value, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRESERVE_ZERO_FRACTION);
    }

    public static function OneOrMany(mixed $value): array
    {
        if ($value === null || $value === [])
        {
            return [];
        }

        return is_array($value) && array_is_list($value) ? $value : [$value];
    }
}
