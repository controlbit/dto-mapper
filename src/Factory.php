<?php
declare(strict_types=1);

namespace ControlBit\Dto;

use ControlBit\Dto\Contract\DestinationFactoryInterface;
use ControlBit\Dto\Destination\DefaultDelegate;
use ControlBit\Dto\Destination\EntityDelegate;
use ControlBit\Dto\Destination\DestinationFactory;
use ControlBit\Dto\Finder\AccessorFinder;
use ControlBit\Dto\Finder\SetterFinder;
use ControlBit\Dto\Finder\SetterType\Direct;
use ControlBit\Dto\Finder\SetterType\ViaSetter;
use ControlBit\Dto\Mapper\Mapper;
use ControlBit\Dto\Mapper\ValueConverter;
use ControlBit\Dto\Mapper\ValueConverter\ArrayOfDto;
use ControlBit\Dto\Mapper\ValueConverter\ArrayToObject;
use ControlBit\Dto\Mapper\ValueConverter\EntityIdentifier;
use ControlBit\Dto\MetaData\Argument\ArgumentMetadataFactory;
use ControlBit\Dto\MetaData\Class\ClassMetadataFactory;
use ControlBit\Dto\MetaData\Map\MapMetadataFactory;
use ControlBit\Dto\MetaData\Method\MethodMetadataFactory;
use ControlBit\Dto\MetaData\Property\PropertyMetadataFactory;
use ControlBit\Dto\Processor\Processor;

/**
 * @SuppressWarnings(PHPMD.CouplingBetweenObjects)
 * @SuppressWarnings(PHPMD.BooleanArgumentFlag)
 */
final class Factory
{
    private function __construct()
    {
        // noop
    }

    public static function create(bool $mapPrivateProperties = true): Mapper
    {
        $accessorFinder          = new AccessorFinder($mapPrivateProperties);
        $propertyMetaDataFactory = new PropertyMetadataFactory($accessorFinder);
        $methodMetaDataFactory   = new MethodMetadataFactory();
        $mapMetadataFactory      = new MapMetadataFactory();
        $argumentMetadataFactory = new ArgumentMetadataFactory();
        $objectMetadataFactory   = new ClassMetadataFactory(
            $propertyMetaDataFactory,
            $methodMetaDataFactory,
            $argumentMetadataFactory
        );

        $setterFinder = new SetterFinder(
            [
                new  ViaSetter(),
                new  Direct(),
            ],
        );

        $valueConverter = new ValueConverter(
            [
                new ArrayOfDto(),
                new ArrayToObject(),
                new EntityIdentifier(),
            ]
        );

        $destinationFactory = new DestinationFactory(
            [
                new EntityDelegate(),
                new DefaultDelegate($valueConverter),
            ]
        );

        $processor = new Processor();

        return new Mapper(
            $objectMetadataFactory,
            $mapMetadataFactory,
            $destinationFactory,
            $valueConverter,
            $setterFinder,
            $accessorFinder,
            $processor,
        );
    }
}