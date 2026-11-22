<?php
declare(strict_types=1);

namespace ControlBit\Dto;

/**
 * @template T of object
 * @param  object|\ReflectionProperty|class-string  $subject
 * @param  class-string<T>                          $attributeClass
 *
 * @return T|null
 */
function find_attribute(mixed $subject, string $attributeClass): ?object
{
    if (\is_string($subject)) {
        $subject = new \ReflectionClass($subject);
    }

    if (!$subject instanceof \Reflector) {
        $subject = new \ReflectionObject($subject);
    }

    /** @var \ReflectionAttribute[] $dtoPropAttributes */
    /** @var \ReflectionObject $subject */
    $dtoPropAttributes = $subject->getAttributes();

    $reflectionAttribute = current(
        array_filter($dtoPropAttributes, static fn($attribute) => $attribute->getName() === $attributeClass)
    );

    /** @var ?T $instance */
    $instance = false !== $reflectionAttribute ? $reflectionAttribute->newInstance() : null;

    return $instance;
}

/**
 * @template T of object
 * @param  object|\ReflectionProperty|class-string  $subject
 * @param  class-string<T>                          $attributeClass
 */
function has_attribute(mixed $subject, string $attributeClass): bool
{
    if (\is_string($subject)) {
        $subject = new \ReflectionClass($subject);
    }

    if (!$subject instanceof \Reflector) {
        $subject = new \ReflectionObject($subject);
    }

    /** @var \ReflectionAttribute[] $dtoPropAttributes */
    /** @var \ReflectionObject $subject */
    $dtoPropAttributes = $subject->getAttributes();

    $reflectionAttribute = current(
        array_filter($dtoPropAttributes, static fn($attribute) => $attribute->getName() === $attributeClass)
    );

    return false !== $reflectionAttribute;
}

/**
 * @template T of object
 * @param  \ReflectionProperty|\ReflectionMethod|\ReflectionObject|\ReflectionClass<T>|\ReflectionParameter  $reflection
 *
 * @return object[]
 */
function instantiate_attributes(
    \ReflectionProperty|\ReflectionMethod|\ReflectionObject|\ReflectionClass|\ReflectionParameter $reflection,
): array {
    return \array_map(static function (\ReflectionAttribute $reflectionAttribute) {
        return $reflectionAttribute->newInstance();
    }, $reflection->getAttributes());
}

function get_cache_key(string|int|float|object $subject, string $prefix): string
{
    $prefix = \trim($prefix, '_').'_';

    if (\is_scalar($subject)) {
        return $prefix . \hash('xxh3', (string)$subject);
    }

    if (\is_object($subject)) {
        return $prefix . \hash('xxh3', get_class($subject));
    }

    $raw = '';
    foreach ($subject as $item) {
        if (\is_scalar($item)) {
            $raw .= \hash('xxh3', (string)$item);
            continue;
        }

        $raw .= \hash('xxh3', \get_class($subject));
    }

    return $prefix . \hash('xxh3', $raw);
}
