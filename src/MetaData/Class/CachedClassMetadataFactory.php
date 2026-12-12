<?php
declare(strict_types=1);

namespace ControlBit\Dto\MetaData\Class;

use ControlBit\Dto\Contract\Factory\ClassMetadataFactoryInterface;
use Symfony\Contracts\Cache\CacheInterface;
use function ControlBit\Dto\get_cache_key;

final readonly class CachedClassMetadataFactory implements ClassMetadataFactoryInterface
{
    public function __construct(
        private ClassMetadataFactoryInterface $decorated,
        private CacheInterface $cache,
        private string $prefix,
    )
    {
    }

    /**
     * {@inheritDoc}
     */
    public function create(object|string $subject): ClassMetadata
    {
        if (\is_object($subject) && \stdClass::class === $subject::class) {
            return $this->decorated->create($subject); // @phpstan-ignore return.type
        }

        return $this->cache->get(
            get_cache_key($subject, $this->prefix),
            fn() => $this->decorated->create($subject)
        );
    }
}