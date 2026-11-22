<?php
declare(strict_types=1);

namespace ControlBit\Dto\MetaData\Argument;

use ControlBit\Dto\Bag\AttributeBag;
use ControlBit\Dto\Bag\TypeBag;
use ControlBit\Dto\Contract\AttributedInterface;

final readonly class ArgumentMetadata implements AttributedInterface
{
    public function __construct(
        private string       $name,
        private TypeBag      $type,
        private AttributeBag $attributes,
        private bool         $isOptional,
        private mixed        $defaultValue,
        private bool         $isPromoted,
    ) {
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getType(): TypeBag
    {
        return $this->type;
    }

    public function getAttributes(): AttributeBag
    {
        return $this->attributes;
    }

    public function isOptional(): bool
    {
        return $this->isOptional;
    }

    public function getDefaultValue(): mixed
    {
        return $this->defaultValue;
    }

    public function isPromoted(): bool
    {
        return $this->isPromoted;
    }
}