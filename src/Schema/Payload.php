<?php

declare(strict_types=1);

namespace Daraja\Schema;

use InvalidArgumentException;
use JsonSerializable;
use ReflectionClass;
use ReflectionNamedType;

abstract class Payload implements JsonSerializable
{
    public static function From(array|string $data): static
    {
        if (is_string($data))
        {
            $data = json_decode($data, true);
        }

        if (!is_array($data))
        {
            throw new InvalidArgumentException('daraja: the payload is not a JSON object');
        }

        $values = [];

        foreach ((new ReflectionClass(static::class))->getConstructor()->getParameters() as $param)
        {
            $name = $param->getName();
            $type = $param->getType();

            if (!isset($data[$name]) || !$type instanceof ReflectionNamedType)
            {
                continue;
            }

            $values[$name] = self::Cast($type->getName(), $data[$name], $name);
        }

        return new static(...$values);
    }

    private static function Cast(string $type, mixed $value, string $name): mixed
    {
        if ($type === 'string')
        {
            return Flex::String($value);
        }

        if (is_subclass_of($type, FlexList::class))
        {
            return $type::From($value);
        }

        if (!is_array($value))
        {
            throw new InvalidArgumentException("daraja: $name must be an object or a list");
        }

        return is_subclass_of($type, self::class) ? $type::From($value) : $value;
    }

    public function ToArray(): array
    {
        return json_decode(json_encode($this, JSON_THROW_ON_ERROR), true);
    }

    public function jsonSerialize(): array
    {
        return get_object_vars($this);
    }
}
