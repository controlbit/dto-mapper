<?php
declare(strict_types=1);

namespace ControlBit\Dto\Mapper;

use ControlBit\Dto\Attribute\Dto;
use ControlBit\Dto\Contract\Factory\ClassMetadataFactoryInterface;
use ControlBit\Dto\Contract\Factory\MapMetadataFactoryInterface;
use ControlBit\Dto\Contract\Mapper\MapperInterface;
use ControlBit\Dto\Destination\DestinationFactory;
use ControlBit\Dto\Enum\ProcessorLoad;
use ControlBit\Dto\Exception\InvalidArgumentException;
use ControlBit\Dto\Exception\PropertyMapException;
use ControlBit\Dto\Finder\AccessorFinder;
use ControlBit\Dto\Finder\SetterFinder;
use ControlBit\Dto\MetaData\Class\ClassMetadata;
use ControlBit\Dto\MetaData\Map\MapMetadataCollection;
use ControlBit\Dto\Processor\Processor;

final readonly class Mapper implements MapperInterface
{
    public function __construct(
        private ClassMetadataFactoryInterface $classMetadataFactory,
        private MapMetadataFactoryInterface   $mapMetadataFactory,
        private DestinationFactory            $destinationFactory,
        private ValueConverter                $valueConverter,
        private SetterFinder                  $setterFinder,
        private AccessorFinder                $accessorFinder,
        private Processor                     $processor,
    ) {
    }

    /**
     * {@inheritDoc}
     */
    public function mapCollection(array $source, string $destination): array
    {
        $sourceItemSample    = $source[0];
        $sourceMetadata      = $this->getSourceMetadata((object)$sourceItemSample);
        $destinationMetadata = $this->getDestinationMetadata($sourceMetadata, $destination);
        $mapMetadata         = $this->getMapMetadata($sourceMetadata, $destinationMetadata);

        return \array_map(function ($item) use ($mapMetadata, $destinationMetadata, $sourceMetadata, $destination) {
            return $this->execute(
                (object)$item,
                $destination,
                $sourceMetadata,
                $destinationMetadata,
                $mapMetadata,
            );
        }, $source);
    }

    /**
     * {@inheritDoc}
     */
    public function mapCollectionIterable(array $source, string $destination = null): iterable
    {
        foreach ($source as $item) {
            yield $this->map($item, $destination);
        }
    }

    /**
     * {@inheritDoc}
     */
    public function map(object|array $source, string|object $destination = null): object
    {
        $source = \is_object($source) ? $source : (object)$source;

        $sourceMetadata      = $this->getSourceMetadata($source);
        $destinationMetadata = $this->getDestinationMetadata($sourceMetadata, $destination);
        $mapMetadata         = $this->getMapMetadata($sourceMetadata, $destinationMetadata);

        return $this->execute(
            $source,
            $destination,
            $sourceMetadata,
            $destinationMetadata,
            $mapMetadata,
        );
    }

    /**
     * @template S of object
     * @template D of object|class-string<object>
     *
     * @param  S                 $source
     * @param  D                 $destination
     * @param  ClassMetadata<S>  $sourceMetadata
     * @param  ClassMetadata<D>  $destinationMetadata
     *
     * @return D
     */
    private function execute(
        object                $source,
        object|string         $destination,
        ClassMetadata         $sourceMetadata,
        ClassMetadata         $destinationMetadata,
        MapMetadataCollection $mapMetadataCollection,
    ): object {

        $originalSource = clone $source;

        if (!\is_object($destination)) {
            $destination = $this->destinationFactory->create(
                $this,
                $source,
                $sourceMetadata,
                $destinationMetadata,
                $mapMetadataCollection,
            );
        }

        $sourceReflection = new \ReflectionObject($source);

        $this->processor->process($originalSource, $destination, ProcessorLoad::BEFORE_MAPPING);

        foreach ($mapMetadataCollection as $mapMetadata) {
            if ($mapMetadata->isMappedInConstructor() || $mapMetadata->isIgnored()) {
                continue;
            }

            $setter = $this->setterFinder->find($destinationMetadata, $mapMetadata);

            if (null === $setter) {
                continue;
            }

            $getter = $this->accessorFinder->findGetter($sourceReflection, $mapMetadata, $sourceMetadata);

            if (null === $getter) {
                continue;
            }

            $value = $getter->get($source);
            $value = $this->valueConverter->map($this, $sourceMetadata, $getter, $setter, $value);

            try {
                $setter->set($destination, $value);
            } catch (\Throwable $e) {
                throw new PropertyMapException($mapMetadata, $sourceMetadata, $destinationMetadata, $setter, $getter,
                                               $e);
            }
        }

        $this->processor->process($originalSource, $destination, ProcessorLoad::AFTER_MAPPING);

        return $destination;
    }

    private function getSourceMetadata(object $source): ClassMetadata
    {
        return $this->classMetadataFactory->create($source);
    }

    /**
     * @throws InvalidArgumentException
     */
    private function getDestinationMetadata(
        ClassMetadata      $sourceMetadata,
        object|string|null $destination,
    ): ClassMetadata {
        if (null === $destination) {
            $destination = $sourceMetadata->getAttributes()->get(Dto::class)?->getEntityClass();

            if (null === $destination) {
                throw new InvalidArgumentException('Unknown Destination class/object. At least add #[Dto] on Source class.');
            }
        }

        return $this->classMetadataFactory->create(\is_object($destination) ? $destination::class : $destination);
    }

    private function getMapMetadata(
        ClassMetadata $sourceMetadata,
        ClassMetadata $destinationMetadata,
    ): MapMetadataCollection {
        return $this->mapMetadataFactory->create($sourceMetadata, $destinationMetadata);
    }
}