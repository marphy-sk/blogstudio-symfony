<?php

// Copyright (c) 2026 Marian Abaffy, Marphy s.r.o.

namespace Marphy\BlogStudioBundle\Tests\Client;

use Marphy\BlogStudioBundle\Client\BlogStudioClientInterface;
use Marphy\BlogStudioBundle\Client\CachedBlogStudioClient;
use Marphy\BlogStudioBundle\Model\Article;
use Marphy\BlogStudioBundle\Model\ArticleList;
use Marphy\BlogStudioBundle\Model\Category;
use Marphy\BlogStudioBundle\Model\Tag;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Cache\Adapter\ArrayAdapter;
use Symfony\Component\Cache\Psr16Cache;

final class CachedBlogStudioClientTest extends TestCase
{
    private function createArticleList(): ArticleList
    {
        return new ArticleList([
            new Article('art-1', 'Test', 'test', '<p>Test</p>'),
        ], null);
    }

    private function createArticle(): Article
    {
        return new Article('art-1', 'Test', 'test', '<p>Test</p>');
    }

    public function testGetArticlesCachesResult(): void
    {
        $inner = $this->createMock(BlogStudioClientInterface::class);
        $inner->expects($this->once())
            ->method('getArticles')
            ->with(20, null, null)
            ->willReturn($this->createArticleList());

        $cache = new ArrayAdapter();
        $client = new CachedBlogStudioClient($inner, $cache, 300);

        $first = $client->getArticles();
        $second = $client->getArticles();

        $this->assertEquals($first, $second);
    }

    public function testGetArticleCachesResult(): void
    {
        $inner = $this->createMock(BlogStudioClientInterface::class);
        $inner->expects($this->once())
            ->method('getArticle')
            ->with('test-slug')
            ->willReturn($this->createArticle());

        $cache = new ArrayAdapter();
        $client = new CachedBlogStudioClient($inner, $cache, 300);

        $first = $client->getArticle('test-slug');
        $second = $client->getArticle('test-slug');

        $this->assertEquals($first, $second);
    }

    public function testGetCategoriesCachesResult(): void
    {
        $categories = [new Category('cat-1', 'Tech', 'tech')];

        $inner = $this->createMock(BlogStudioClientInterface::class);
        $inner->expects($this->once())
            ->method('getCategories')
            ->willReturn($categories);

        $cache = new ArrayAdapter();
        $client = new CachedBlogStudioClient($inner, $cache, 300);

        $first = $client->getCategories();
        $second = $client->getCategories();

        $this->assertEquals($first, $second);
    }

    public function testGetTagsCachesResult(): void
    {
        $tags = [new Tag('tag-1', 'PHP', 'php')];

        $inner = $this->createMock(BlogStudioClientInterface::class);
        $inner->expects($this->once())
            ->method('getTags')
            ->willReturn($tags);

        $cache = new ArrayAdapter();
        $client = new CachedBlogStudioClient($inner, $cache, 300);

        $first = $client->getTags();
        $second = $client->getTags();

        $this->assertEquals($first, $second);
    }

    public function testZeroTtlBypassesCache(): void
    {
        $inner = $this->createMock(BlogStudioClientInterface::class);
        $inner->expects($this->exactly(2))
            ->method('getArticles')
            ->willReturn($this->createArticleList());

        $cache = new ArrayAdapter();
        $client = new CachedBlogStudioClient($inner, $cache, 0);

        $client->getArticles();
        $client->getArticles();
    }

    public function testZeroTtlBypassesCacheForArticle(): void
    {
        $inner = $this->createMock(BlogStudioClientInterface::class);
        $inner->expects($this->exactly(2))
            ->method('getArticle')
            ->willReturn($this->createArticle());

        $cache = new ArrayAdapter();
        $client = new CachedBlogStudioClient($inner, $cache, 0);

        $client->getArticle('test');
        $client->getArticle('test');
    }

    public function testZeroTtlBypassesCacheForCategories(): void
    {
        $inner = $this->createMock(BlogStudioClientInterface::class);
        $inner->expects($this->exactly(2))
            ->method('getCategories')
            ->willReturn([]);

        $cache = new ArrayAdapter();
        $client = new CachedBlogStudioClient($inner, $cache, 0);

        $client->getCategories();
        $client->getCategories();
    }

    public function testZeroTtlBypassesCacheForTags(): void
    {
        $inner = $this->createMock(BlogStudioClientInterface::class);
        $inner->expects($this->exactly(2))
            ->method('getTags')
            ->willReturn([]);

        $cache = new ArrayAdapter();
        $client = new CachedBlogStudioClient($inner, $cache, 0);

        $client->getTags();
        $client->getTags();
    }

    public function testDifferentParametersGetDifferentCacheEntries(): void
    {
        $list1 = new ArticleList([new Article('art-1', 'First', 'first', '<p>1</p>')], null);
        $list2 = new ArticleList([new Article('art-2', 'Second', 'second', '<p>2</p>')], null);

        $inner = $this->createMock(BlogStudioClientInterface::class);
        $inner->expects($this->exactly(2))
            ->method('getArticles')
            ->willReturnOnConsecutiveCalls($list1, $list2);

        $cache = new ArrayAdapter();
        $client = new CachedBlogStudioClient($inner, $cache, 300);

        $result1 = $client->getArticles(10);
        $result2 = $client->getArticles(20);

        $this->assertSame('art-1', $result1->articles[0]->id);
        $this->assertSame('art-2', $result2->articles[0]->id);
    }
}
