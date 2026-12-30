<?php

declare(strict_types=1);

namespace Daraja\Schema;

use ArrayIterator;
use Countable;
use InvalidArgumentException;
use IteratorAggregate;
use JsonSerializable;

abstract class FlexList implements Countable, IteratorAggregate, JsonSerializable
{
    public function __construct(public array $Items = [])
    {
    }

    abstract protected static function Item(array $data): Payload;

    public static function From(mixed $value): static
    {
        $items = [];

        foreach (Flex::OneOrMany($value) as $item)
        {
            if (!is_array($item))
            {
                throw new InvalidArgumentException('daraja: expected a list of objects');
            }

            $items[] = static::Item($item);
        }

        return new static($items);
    }

    public function count(): int
    {
        return count($this->Items);
    }

    public function getIterator(): ArrayIterator
    {
        return new ArrayIterator($this->Items);
    }

    public function jsonSerialize(): array
    {
        return $this->Items;
    }
}
