<?php

// Copyright (c) 2026 Marian Abaffy, Marphy s.r.o.

namespace Marphy\BlogStudioBundle\Client;

use Marphy\BlogStudioBundle\Model\Article;
use Marphy\BlogStudioBundle\Model\ArticleList;
use Symfony\Contracts\Cache\CacheInterface;
use Symfony\Contracts\Cache\ItemInterface;

final class CachedBlogStudioClient implements BlogStudioClientInterface
{
    public function __construct(
        private readonly BlogStudioClientInterface $inner,
        private readonly CacheInterface $cache,
        private readonly int $ttl,
    ) {}

    public function getArticles(int $limit = 20, ?string $cursor = null, ?string $categoryId = null): ArticleList
    {
        if ($this->ttl <= 0) {
            return $this->inner->getArticles($limit, $cursor, $categoryId);
        }

        $key = 'blogstudio.articles.' . md5("$limit.$cursor.$categoryId");

        return $this->cache->get($key, function (ItemInterface $item) use ($limit, $cursor, $categoryId) {
            $item->expiresAfter($this->ttl);

            return $this->inner->getArticles($limit, $cursor, $categoryId);
        });
    }

    public function getArticle(string $slug): Article
    {
        if ($this->ttl <= 0) {
            return $this->inner->getArticle($slug);
        }

        $key = 'blogstudio.article.' . md5($slug);

        return $this->cache->get($key, function (ItemInterface $item) use ($slug) {
            $item->expiresAfter($this->ttl);

            return $this->inner->getArticle($slug);
        });
    }

    public function getCategories(): array
    {
        if ($this->ttl <= 0) {
            return $this->inner->getCategories();
        }

        return $this->cache->get('blogstudio.categories', function (ItemInterface $item) {
            $item->expiresAfter($this->ttl);

            return $this->inner->getCategories();
        });
    }

    public function getTags(): array
    {
        if ($this->ttl <= 0) {
            return $this->inner->getTags();
        }

        return $this->cache->get('blogstudio.tags', function (ItemInterface $item) {
            $item->expiresAfter($this->ttl);

            return $this->inner->getTags();
        });
    }
}
