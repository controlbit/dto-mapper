<?php
declare(strict_types=1);

namespace ControlBit\Dto\Destination;

use ControlBit\Dto\Accessor\Setter\ConstructorSetter;
use ControlBit\Dto\Contract\DestinationFactoryInterface;
use ControlBit\Dto\Mapper\Mapper;
use ControlBit\Dto\Mapper\ValueConverter;
use ControlBit\Dto\MetaData\Class\ClassMetadata;
use ControlBit\Dto\MetaData\Map\MapMetadataCollection;

final readonly class DefaultDelegate implements DestinationFactoryInterface
{
    public function __construct(private ValueConverter $valueConverter)
    {
    }

    /**
     * {@inheritdoc}
     */
    public function create(
        Mapper                $mapper,
        object                $source,
        ClassMetadata         $sourceClassMetadata,
        ClassMetadata         $destinationClassMetadata,
        MapMetadataCollection $mapMetadataCollection,
    ): object|string|null {

        if (empty($destinationClassMetadata->getRequiredViaConstructor())) {
            return (new \ReflectionClass($destinationClassMetadata->getFqcn()))->newInstanceWithoutConstructor();
        }

        return (new \ReflectionClass($destinationClassMetadata->getFqcn()))->newInstance(
            ...$this->resolveArguments($mapper, $source, $sourceClassMetadata, $destinationClassMetadata, $mapMetadataCollection)
        );
    }

    /**
     * @return iterable<mixed>
     */
    private function resolveArguments(
        Mapper                $mapper,
        object                $source,
        ClassMetadata         $sourceClassMetadata,
        ClassMetadata         $destinationClassMetadata,
        MapMetadataCollection $mapMetadataCollection,
    ): iterable
    {
        foreach ($mapMetadataCollection->getIterator() as $mapMetadata) {
            if (false === $mapMetadata->isMappedInConstructor()) {
                continue;
            }

            $argument = $destinationClassMetadata->getArguments()->get($mapMetadata->getDestinationMember());

            $getter = $sourceClassMetadata->getProperties()->get($mapMetadata->getSourceMember())->getAccessor()->getGetter();
            $setter = new ConstructorSetter(
                $argument->getType(),
                $argument->getAttributes()
            );

            $value = $this->valueConverter->map(
                $mapper,
                $sourceClassMetadata,
                $getter,
                $setter,
                $getter->get($source),
            );

            yield $value;
        }
    }
}
