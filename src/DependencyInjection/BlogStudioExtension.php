<?php

// Copyright (c) 2026 Marian Abaffy, Marphy s.r.o.

namespace Marphy\BlogStudioBundle\DependencyInjection;

use Symfony\Component\Config\FileLocator;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\DependencyInjection\Extension\Extension;
use Symfony\Component\DependencyInjection\Loader\YamlFileLoader;

class BlogStudioExtension extends Extension
{
    public function load(array $configs, ContainerBuilder $container): void
    {
        $configuration = new Configuration();
        $config = $this->processConfiguration($configuration, $configs);

        $container->setParameter('blogstudio.api_key', $config['api_key']);
        $container->setParameter('blogstudio.public_key', $config['public_key']);
        $container->setParameter('blogstudio.base_url', $config['base_url']);
        $container->setParameter('blogstudio.cache_ttl', $config['cache_ttl']);

        $loader = new YamlFileLoader($container, new FileLocator(__DIR__ . '/../../config'));
        $loader->load('services.yaml');

        if (!class_exists(\Twig\Extension\AbstractExtension::class)) {
            $container->removeDefinition('blogstudio.twig_extension');
        }
    }
}
