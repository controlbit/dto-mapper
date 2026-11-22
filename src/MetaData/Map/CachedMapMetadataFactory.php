<?php
declare(strict_types=1);

namespace ControlBit\Dto\MetaData\Map;

use ControlBit\Dto\Contract\Factory\MapMetadataFactoryInterface;
use ControlBit\Dto\MetaData\Class\ClassMetadata;
use Symfony\Contracts\Cache\CacheInterface;
use function ControlBit\Dto\get_cache_key;

final readonly class CachedMapMetadataFactory implements MapMetadataFactoryInterface
{
    public function __construct(
        private MapMetadataFactoryInterface $decorated,
        private CacheInterface $cache,
        private string $prefix,
    )
    {
    }

    /**
     * {@inheritDoc}
     */
    public function create(ClassMetadata $sourceMetadata, ClassMetadata $destinationMetadata): MapMetadataCollection
    {
        $source      = $sourceMetadata->getFqcn();
        $destination = $destinationMetadata->getFqcn();

        if (\stdClass::class === $source || \stdClass::class === $destination) {
            return $this->decorated->create($sourceMetadata, $destinationMetadata);
        }

        return $this->cache->get(
            get_cache_key($source.'_'.$destination, $this->prefix),
            fn() => $this->decorated->create($sourceMetadata, $destinationMetadata)
        );
    }
}
