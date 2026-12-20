<?php
declare(strict_types=1);

namespace ControlBit\Dto\Bridge\Symfony\DependencyInjection;

use Symfony\Component\Config\FileLocator;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\DependencyInjection\Extension\Extension as SymfonyExtension;
use Symfony\Component\DependencyInjection\Loader\XmlFileLoader;
use Symfony\Component\DependencyInjection\Loader\YamlFileLoader;

class Extension extends SymfonyExtension
{
    public function getAlias(): string
    {
        return 'dto_bundle';
    }

    public function load(array $configs, ContainerBuilder $container): void
    {
        $configuration = new Configuration();
        /** @var array{
         *     validation_json_bad_request: bool,
         *     map_private_properties: bool,
         *     case_transformer: class-string,
         *     cache: array{pool: string, prefix: string}
         * } $config
         */
        $config = $this->processConfiguration($configuration, $configs);

        $container->setParameter('dto_bundle.validation_json_bad_request', $config['validation_json_bad_request']);
        $container->setParameter('dto_bundle.map_private_properties', $config['map_private_properties']);

        $container->setAlias('dto_bundle.case_transformer', $config['case_transformer']);
        $container->setParameter('dto_bundle.cache.prefix', $config['cache']['prefix']);
        $container->setAlias('dto_bundle.cache', $config['cache']['pool']);
        $loader = new YamlFileLoader($container, new FileLocator(__DIR__.'/../Resources/Config'));

        $loader->load('case_transformer.yaml');
        $loader->load('finder.yaml');
        $loader->load('factory.yaml');
        $loader->load('value_converter.yaml');
        $loader->load('mapper.yaml');
        $loader->load('event_listener.yaml');
        $loader->load('transformer.yaml');
        $loader->load('processor.yaml');
    }
}