<?php
declare(strict_types=1);

namespace ControlBit\Dto\Bag;

use ControlBit\Dto\MetaData\Argument\ArgumentMetadata;

/**
 * @implements \IteratorAggregate<ArgumentMetadata>
 */
final class ArgumentBag implements \IteratorAggregate
{
    /**
     * @var ArgumentMetadata[]
     */
    private array $arguments = [];

    public function add(ArgumentMetadata $argumentMetadata): self
    {
        $this->arguments[] = $argumentMetadata;

        return $this;
    }

    public function has(string $argument): bool
    {
        foreach ($this->arguments as $propertyMetaData) {
            if ($propertyMetaData->getName() === $argument) {
                return true;
            }
        }

        return false;
    }

    public function get(string $argument): ?ArgumentMetadata
    {
        foreach ($this->arguments as $methodMetadata) {
            if ($methodMetadata->getName() === $argument) {
                return $methodMetadata;
            }
        }

        return null;
    }

    public function isEmpty(): bool
    {
        return empty($this->arguments);
    }

    /**
     * @return \Traversable<ArgumentMetadata>
     */
    public function getIterator(): \Traversable
    {
        yield from $this->arguments;
    }
}