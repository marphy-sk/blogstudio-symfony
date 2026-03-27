<?php

// Copyright (c) 2026 Marian Abaffy, Marphy s.r.o.

namespace Marphy\BlogStudioBundle\DependencyInjection;

use Symfony\Component\Config\Definition\Builder\TreeBuilder;
use Symfony\Component\Config\Definition\ConfigurationInterface;

class Configuration implements ConfigurationInterface
{
    public function getConfigTreeBuilder(): TreeBuilder
    {
        $treeBuilder = new TreeBuilder('blogstudio');

        $treeBuilder->getRootNode()
            ->children()
                ->scalarNode('api_key')->isRequired()->cannotBeEmpty()->end()
                ->scalarNode('public_key')->isRequired()->cannotBeEmpty()->end()
                ->scalarNode('base_url')->defaultValue('https://api.blogstudio.dev')->end()
                ->integerNode('cache_ttl')->defaultValue(300)->min(0)->end()
            ->end();

        return $treeBuilder;
    }
}
