<?php
declare(strict_types=1);

namespace ControlBit\Dto\Contract\Mapper;

interface MapperInterface
{
    /**
     * Maps source data to a destination object.
     *
     * @template D of object
     * @param  object|array<string,mixed>  $source       The source data - either an object or associative array
     * @param  class-string<D>|D           $destination  The destination - either a class name string, an existing
     *                                                   object instance, or null to auto-detect from source
     *
     * @return D The mapped destination object - instance of the destination class if string provided, or same type as
     *           destination object if object provided
     */
    public function map(object|array $source, string|object $destination): object;

    /**
     * @template D of object
     * @param  array<object|array<string,mixed>>  $source
     * @param  class-string<D>                    $destination
     *
     * @return array<D>
     */
    public function mapCollection(array $source, string $destination): array;

    /**
     * @template D of object
     * @param  array<object|array<string,mixed>>  $source
     * @param  class-string<D>                    $destination  $destination
     *
     * @return iterable<D>
     */
    public function mapCollectionIterable(array $source, string $destination): iterable;
}