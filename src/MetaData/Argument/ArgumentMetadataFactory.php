<?php
declare(strict_types=1);

namespace ControlBit\Dto\MetaData\Argument;

use ControlBit\Dto\Bag\AttributeBag;
use ControlBit\Dto\Bag\TypeBag;
use ControlBit\Dto\Exception\NotImplementedException;
use ControlBit\Dto\Util\TypeTool;
use function ControlBit\Dto\instantiate_attributes;

final class ArgumentMetadataFactory
{
    /**
     * @param  \ReflectionParameter  $argument
     */
    public function create(\ReflectionParameter $argument): ArgumentMetadata
    {
        if ($argument->isVariadic()) {
            throw new NotImplementedException('Variadic arguments are not supported yet.');
        }

        return new ArgumentMetadata(
            $argument->getName(),
            new TypeBag(TypeTool::getReflectionTypes($argument)),
            AttributeBag::fromArray(instantiate_attributes($argument)),
            $argument->isOptional(),
            $argument->isOptional() ? $argument->getDefaultValue() : null,
            $argument->isPromoted(),
        );
    }
}