<?php

// Copyright (c) 2026 Marian Abaffy, Marphy s.r.o.

namespace Marphy\BlogStudioBundle\Tests\Model;

use Marphy\BlogStudioBundle\Model\Article;
use Marphy\BlogStudioBundle\Model\ArticleList;
use Marphy\BlogStudioBundle\Model\Category;
use Marphy\BlogStudioBundle\Model\Tag;
use PHPUnit\Framework\TestCase;

final class ArticleTest extends TestCase
{
    public function testFromArrayWithAllFields(): void
    {
        $data = [
            'id' => 'art-123',
            'title' => 'Test Article',
            'slug' => 'test-article',
            'content' => '<p>Hello world</p>',
            'excerpt' => 'A short excerpt',
            'featured_image_url' => 'https://example.com/image.jpg',
            'category_id' => 'cat-456',
            'meta_title' => 'SEO Title',
            'meta_description' => 'SEO Description',
            'og_image_url' => 'https://example.com/og.jpg',
            'canonical_url' => 'https://example.com/test-article',
            'published_at' => '2026-03-20T10:00:00Z',
            'tags' => ['php', 'symfony'],
        ];

        $article = Article::fromArray($data);

        $this->assertSame('art-123', $article->id);
        $this->assertSame('Test Article', $article->title);
        $this->assertSame('test-article', $article->slug);
        $this->assertSame('<p>Hello world</p>', $article->content);
        $this->assertSame('A short excerpt', $article->excerpt);
        $this->assertSame('https://example.com/image.jpg', $article->featuredImageUrl);
        $this->assertSame('cat-456', $article->categoryId);
        $this->assertSame('SEO Title', $article->metaTitle);
        $this->assertSame('SEO Description', $article->metaDescription);
        $this->assertSame('https://example.com/og.jpg', $article->ogImageUrl);
        $this->assertSame('https://example.com/test-article', $article->canonicalUrl);
        $this->assertSame('2026-03-20T10:00:00Z', $article->publishedAt);
        $this->assertSame(['php', 'symfony'], $article->tags);
    }

    public function testFromArrayWithMissingOptionalFields(): void
    {
        $data = [
            'id' => 'art-123',
            'title' => 'Minimal Article',
            'slug' => 'minimal-article',
            'content' => '<p>Content</p>',
        ];

        $article = Article::fromArray($data);

        $this->assertSame('art-123', $article->id);
        $this->assertSame('Minimal Article', $article->title);
        $this->assertSame('minimal-article', $article->slug);
        $this->assertSame('<p>Content</p>', $article->content);
        $this->assertNull($article->excerpt);
        $this->assertNull($article->featuredImageUrl);
        $this->assertNull($article->categoryId);
        $this->assertNull($article->metaTitle);
        $this->assertNull($article->metaDescription);
        $this->assertNull($article->ogImageUrl);
        $this->assertNull($article->canonicalUrl);
        $this->assertNull($article->publishedAt);
        $this->assertSame([], $article->tags);
    }

    public function testArticleListFromArray(): void
    {
        $data = [
            'articles' => [
                [
                    'id' => 'art-1',
                    'title' => 'First',
                    'slug' => 'first',
                    'content' => '<p>First</p>',
                ],
                [
                    'id' => 'art-2',
                    'title' => 'Second',
                    'slug' => 'second',
                    'content' => '<p>Second</p>',
                ],
            ],
            'next_cursor' => 'cursor-abc',
        ];

        $list = ArticleList::fromArray($data);

        $this->assertCount(2, $list->articles);
        $this->assertInstanceOf(Article::class, $list->articles[0]);
        $this->assertSame('art-1', $list->articles[0]->id);
        $this->assertSame('art-2', $list->articles[1]->id);
        $this->assertSame('cursor-abc', $list->nextCursor);
    }

    public function testArticleListFromArrayWithoutCursor(): void
    {
        $data = [
            'articles' => [],
        ];

        $list = ArticleList::fromArray($data);

        $this->assertCount(0, $list->articles);
        $this->assertNull($list->nextCursor);
    }

    public function testCategoryFromArray(): void
    {
        $data = [
            'id' => 'cat-1',
            'name' => 'Technology',
            'slug' => 'technology',
            'parent_id' => 'cat-0',
            'description' => 'Tech articles',
        ];

        $category = Category::fromArray($data);

        $this->assertSame('cat-1', $category->id);
        $this->assertSame('Technology', $category->name);
        $this->assertSame('technology', $category->slug);
        $this->assertSame('cat-0', $category->parentId);
        $this->assertSame('Tech articles', $category->description);
    }

    public function testCategoryFromArrayWithMissingOptionalFields(): void
    {
        $data = [
            'id' => 'cat-1',
            'name' => 'Tech',
            'slug' => 'tech',
        ];

        $category = Category::fromArray($data);

        $this->assertNull($category->parentId);
        $this->assertNull($category->description);
    }

    public function testTagFromArray(): void
    {
        $data = [
            'id' => 'tag-1',
            'name' => 'PHP',
            'slug' => 'php',
        ];

        $tag = Tag::fromArray($data);

        $this->assertSame('tag-1', $tag->id);
        $this->assertSame('PHP', $tag->name);
        $this->assertSame('php', $tag->slug);
    }
}
