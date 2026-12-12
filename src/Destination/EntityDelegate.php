<?php
declare(strict_types=1);

namespace ControlBit\Dto\Destination;

use ControlBit\Dto\Attribute\Dto;
use ControlBit\Dto\Contract\DestinationFactoryInterface;
use ControlBit\Dto\Exception\EntityNotFoundException;
use ControlBit\Dto\Exception\RuntimeException;
use ControlBit\Dto\Mapper\Mapper;
use ControlBit\Dto\MetaData\Class\ClassMetadata;
use ControlBit\Dto\MetaData\Map\MapMetadataCollection;
use Doctrine\ORM\Mapping\Entity;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @template S of object
 * @template D of object
 */
final readonly class EntityDelegate implements DestinationFactoryInterface
{
    public function __construct(private ?ManagerRegistry $doctrineRegistry = null)
    {
    }

    /**
     * {@inheritDoc}
     */
    public function create(
        Mapper                $mapper,
        object                $source,
        ClassMetadata         $sourceClassMetadata,
        ClassMetadata         $destinationClassMetadata,
        MapMetadataCollection $mapMetadataCollection,
    ): object|string|null {
        if (null === $destinationClassMetadata->getAttributes()->get(Entity::class)) {
            return null;
        }

        $entityClass = $destinationClassMetadata->getFqcn();

        /** @var string|int|null $identifier */
        $identifier = $sourceClassMetadata->getIdentifierProperty()?->getAccessor()->get($source);

        if (null !== $this->doctrineRegistry && null !== $identifier) {
            return $this->fetchEntity($entityClass, $identifier); // @phpstan-ignore-line
        }

        return $entityClass;
    }

    /**
     * @param  class-string  $destination
     */
    private function fetchEntity(string $destination, string|int $identifier): object
    {
        $entityManager = $this->doctrineRegistry->getManagerForClass($destination); // @phpstan-ignore-line

        if (null === $entityManager) {
            throw new RuntimeException(
                \sprintf('Entity manager not found for entity "%s".', $destination)
            );
        }

        $entity = $entityManager->find($destination, $identifier);

        if (null === $entity) {
            throw new EntityNotFoundException($destination, $identifier);
        }

        return $entity;
    }
}