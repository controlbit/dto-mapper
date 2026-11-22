<?php
declare(strict_types=1);

namespace ControlBit\Dto\MetaData\Class;

use ControlBit\Dto\Bag\ArgumentBag;
use ControlBit\Dto\Bag\AttributeBag;
use ControlBit\Dto\Bag\MethodBag;
use ControlBit\Dto\Bag\PropertyBag;
use ControlBit\Dto\Contract\Factory\ClassMetadataFactoryInterface;
use ControlBit\Dto\MetaData\Argument\ArgumentMetadataFactory;
use ControlBit\Dto\MetaData\Method\MethodMetadataFactory;
use ControlBit\Dto\MetaData\Property\PropertyMetadataFactory;
use function ControlBit\Dto\instantiate_attributes;

final readonly class ClassMetadataFactory implements ClassMetadataFactoryInterface
{
    public function __construct(
        private PropertyMetadataFactory $propertyMetadataFactory,
        private MethodMetadataFactory   $methodMetadataFactory,
        private ArgumentMetadataFactory $argumentMetadataFactory,
    ) {
    }

    /**
     * @template T of object
     * @param  class-string<T>|T  $subject
     *
     * @return ClassMetadata<T>
     */
    public function create(object|string $subject): ClassMetadata
    {
        $reflection = \is_object($subject) ? new \ReflectionObject($subject) : new \ReflectionClass($subject);

        $properties = new PropertyBag();
        foreach ($reflection->getProperties() as $reflectionProperty) {
            $properties->add($this->propertyMetadataFactory->create($reflection, $reflectionProperty->getName()));
        }

        $methods = new MethodBag();
        foreach ($reflection->getMethods() as $reflectionMethod) {
            $methods->add($this->methodMetadataFactory->create($reflection, $reflectionMethod->getName()));
        }

        $arguments = new ArgumentBag();
        foreach ($reflection->getConstructor()?->getParameters() ?? [] as $reflectionParameter) {
            $arguments->add($this->argumentMetadataFactory->create($reflectionParameter));
        }

        /** @var class-string<T> $fcqn */
        $fcqn = $reflection->getName();

        $classMetadata = new ClassMetadata(
            $fcqn,
            AttributeBag::fromArray(instantiate_attributes($reflection)),
            $properties,
            $methods,
            $arguments,
        );

        return $classMetadata;
    }
}