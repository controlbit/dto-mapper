<?php

namespace ControlBit\Dto\Contract\Factory;

use ControlBit\Dto\MetaData\Class\ClassMetadata;
use ControlBit\Dto\MetaData\Map\MapMetadataCollection;

interface MapMetadataFactoryInterface
{
    /**
     * @template S of object
     * @template D of object
     *
     * @param  ClassMetadata<S>  $sourceMetadata
     * @param  ClassMetadata<D>  $destinationMetadata
     */
    public function create(ClassMetadata $sourceMetadata, ClassMetadata $destinationMetadata): MapMetadataCollection;
}
