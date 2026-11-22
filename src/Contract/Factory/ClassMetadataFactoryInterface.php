<?php

namespace ControlBit\Dto\Contract\Factory;

use ControlBit\Dto\MetaData\Class\ClassMetadata;

interface ClassMetadataFactoryInterface
{
    /**
     * @template T of object
     * @param  class-string<T>|T  $subject  stdClass object is described by its own (dynamic) properties.
     *
     * @return ClassMetadata<T>
     */
    public function create(object|string $subject): ClassMetadata;
}