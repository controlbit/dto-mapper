<?php
declare(strict_types=1);

namespace ControlBit\Dto\MetaData\Class;

use ControlBit\Dto\Attribute\Dto;
use ControlBit\Dto\Attribute\Identifier;
use ControlBit\Dto\Bag\ArgumentBag;
use ControlBit\Dto\Bag\AttributeBag;
use ControlBit\Dto\Bag\MethodBag;
use ControlBit\Dto\Bag\PropertyBag;
use ControlBit\Dto\Contract\AttributedInterface;
use ControlBit\Dto\MetaData\Method\MethodMetadata;
use ControlBit\Dto\MetaData\Property\PropertyMetadata;

/**
 * @template T of object
 */
final readonly class ClassMetadata implements AttributedInterface
{
    public function __construct(

        /**
         * @var class-string<T>
         */
        private string       $fqcn,
        private AttributeBag $attributes,
        private PropertyBag  $properties,
        private MethodBag    $methodsMetadata,
        private ArgumentBag  $argumentBag,
    ) {
    }

    /**
     * @return class-string<T>
     */
    public function getFqcn(): string
    {
        return $this->fqcn;
    }

    public function getProperties(): PropertyBag
    {
        return $this->properties;
    }

    public function getProperty(string $propertyName): ?PropertyMetadata
    {
        return $this->properties->get($propertyName);
    }

    public function getMethod(string $methodName): ?MethodMetadata
    {
        return $this->methodsMetadata->get($methodName);
    }

    public function getAttributes(): AttributeBag
    {
        return $this->attributes;
    }

    public function getArguments(): ArgumentBag
    {
        return $this->argumentBag;
    }

    public function getIdentifierProperty(): ?PropertyMetadata
    {
        foreach ($this->properties as $property) {
            if ($property->getAttributes()->has(Identifier::class)) {
                return $property;
            }
        }

        return null;
    }

    public function hasPromotedMember(string $memberName): bool
    {
        return $this->argumentBag->get($memberName)?->isPromoted();
    }

    public function hasArgument(string $memberName): bool
    {
        return $this->argumentBag->has($memberName);
    }

    public function getRequiredViaConstructor(): array
    {
        return $this->attributes->get(Dto::class)?->getWithConstructor() ?? [];
    }
}