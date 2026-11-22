<?php

declare(strict_types=1);

namespace ControlBit\Dto\Attribute;

/**
 * Denotes when Given Object is DTO, on property, when mapping, or
 * with argument, on Controller injection, when using Symfony.
 */
#[\Attribute(\Attribute::TARGET_CLASS | \Attribute::TARGET_PROPERTY | \Attribute::TARGET_PARAMETER | \Attribute::IS_REPEATABLE)]
class Dto
{
    /**
     * @param  class-string|null  $class
     * @param  class-string|null  $entityClass
     * @param  string[]           $withConstructor
     */
    public function __construct(
        public readonly ?string  $class = null,
        private readonly ?string $entityClass = null,
        private readonly array   $withConstructor = [],
    ) {
    }

    /**
     * @return class-string|null
     */
    public function getClass(): ?string
    {
        return $this->class;
    }

    /**
     * @return class-string|null
     */
    public function getEntityClass(): ?string
    {
        return $this->entityClass;
    }

    /**
     * @return string[]
     */
    public function getWithConstructor(): array
    {
        return $this->withConstructor;
    }
}