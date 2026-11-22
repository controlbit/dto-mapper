<?php
declare(strict_types=1);

namespace ControlBit\Dto\MetaData\Map;

use ControlBit\Dto\Attribute\Dto;
use ControlBit\Dto\Attribute\From;
use ControlBit\Dto\Attribute\To;
use ControlBit\Dto\Bag\AttributeBag;
use ControlBit\Dto\Contract\Factory\MapMetadataFactoryInterface;
use ControlBit\Dto\MetaData\Class\ClassMetadata;
use ControlBit\Dto\MetaData\Property\PropertyMetadata;
use function ControlBit\Dto\find_attribute;

final class MapMetadataFactory implements MapMetadataFactoryInterface
{
    /**
     * @template S of object
     * @template D of object
     *
     * @param  ClassMetadata<S>  $sourceMetadata
     * @param  ClassMetadata<D>  $destinationMetadata
     */
    public function create(
        ClassMetadata $sourceMetadata,
        ClassMetadata $destinationMetadata,
    ): MapMetadataCollection {
        $dtoAttribute    = $destinationMetadata->getAttributes()->get(Dto::class);
        $constructorArgs = $dtoAttribute?->getWithConstructor() ?? [];

        $mapMetadata               = new MapMetadataCollection();
        $visitedDestinationMembers = [];

        foreach ($sourceMetadata->getProperties() as $propertyMetadata) {
            $attributes = $propertyMetadata->getAttributes();

            if (!$attributes->has(To::class)) {
                continue;
            }

            $to     = $attributes->get(To::class);
            $member = $to?->getMember();

            if (\in_array($member, $visitedDestinationMembers, true)) {
                continue;
            }

            $viaConstructor = \in_array($member, $constructorArgs, true) && $destinationMetadata->hasArgument($member);

            $visitedDestinationMembers[] = $member;
            $mapMetadata->add($this->mapTo($propertyMetadata, $attributes, $viaConstructor));
        }

        foreach ($destinationMetadata->getProperties() as $propertyMetadata) {
            $attributes = $propertyMetadata->getAttributes();
            $member     = $propertyMetadata->getName();

            if (\in_array($member, $visitedDestinationMembers, true)) {
                continue;
            }

            $viaConstructor = \in_array($member, $constructorArgs, true) && $destinationMetadata->hasArgument($member);

            $mapMetadata->add(match (true) {
                $attributes->has(From::class) => $this->mapFrom($propertyMetadata, $attributes, $viaConstructor),
                default                       => new MapMetadata(
                    $member,
                    null,
                    $member,
                    null,
                    $viaConstructor,
                    $propertyMetadata->hasIgnoreAttribute()
                ),
            });
        }

        return $mapMetadata;
    }

    private function mapTo(
        PropertyMetadata $propertyMetadata,
        AttributeBag     $attributes,
        bool             $viaConstructor,
    ): MapMetadata {
        /** @var To $attribute */
        $attribute = $attributes->get(To::class);

        return new MapMetadata(
            $propertyMetadata->getName(),
            null,
            $attribute->getMember(),
            $attribute->getSetter(),
            $viaConstructor,
            $propertyMetadata->hasIgnoreAttribute(),
        );
    }

    private function mapFrom(
        PropertyMetadata $propertyMetadata,
        AttributeBag     $attributes,
        bool             $viaConstructor,
    ): MapMetadata {
        /** @var From $attribute */
        $attribute = $attributes->get(From::class);

        return new MapMetadata(
            $attribute->getMember(),
            $attribute->getGetter(),
            $propertyMetadata->getName(),
            null,
            $viaConstructor,
            $propertyMetadata->hasIgnoreAttribute(),
        );
    }
}