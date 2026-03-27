<?php

// Copyright (c) 2026 Marian Abaffy, Marphy s.r.o.

namespace Marphy\BlogStudioBundle\Tests\Client;

use Marphy\BlogStudioBundle\Client\BlogStudioClient;
use Marphy\BlogStudioBundle\Exception\BlogStudioException;
use Marphy\BlogStudioBundle\Model\Article;
use Marphy\BlogStudioBundle\Model\ArticleList;
use Marphy\BlogStudioBundle\Model\Category;
use Marphy\BlogStudioBundle\Model\Tag;
use PHPUnit\Framework\TestCase;
use Symfony\Component\HttpClient\MockHttpClient;
use Symfony\Component\HttpClient\Response\MockResponse;

final class BlogStudioClientTest extends TestCase
{
    private function createClient(MockHttpClient $httpClient): BlogStudioClient
    {
        return new BlogStudioClient($httpClient, 'test-api-key', 'https://api.example.com');
    }

    public function testGetArticlesReturnsArticleList(): void
    {
        $responseData = [
            'articles' => [
                [
                    'id' => 'art-1',
                    'title' => 'Test',
                    'slug' => 'test',
                    'content' => '<p>Test</p>',
                ],
            ],
            'next_cursor' => 'next-123',
        ];

        $httpClient = new MockHttpClient([
            new MockResponse(json_encode($responseData)),
        ]);

        $client = $this->createClient($httpClient);
        $result = $client->getArticles(10);

        $this->assertInstanceOf(ArticleList::class, $result);
        $this->assertCount(1, $result->articles);
        $this->assertSame('art-1', $result->articles[0]->id);
        $this->assertSame('next-123', $result->nextCursor);
    }

    public function testGetArticleReturnsArticle(): void
    {
        $responseData = [
            'id' => 'art-1',
            'title' => 'Test Article',
            'slug' => 'test-article',
            'content' => '<p>Content</p>',
        ];

        $httpClient = new MockHttpClient([
            new MockResponse(json_encode($responseData)),
        ]);

        $client = $this->createClient($httpClient);
        $result = $client->getArticle('test-article');

        $this->assertInstanceOf(Article::class, $result);
        $this->assertSame('art-1', $result->id);
        $this->assertSame('test-article', $result->slug);
    }

    public function testGetCategoriesReturnsCategoryArray(): void
    {
        $responseData = [
            ['id' => 'cat-1', 'name' => 'Tech', 'slug' => 'tech'],
            ['id' => 'cat-2', 'name' => 'Science', 'slug' => 'science'],
        ];

        $httpClient = new MockHttpClient([
            new MockResponse(json_encode($responseData)),
        ]);

        $client = $this->createClient($httpClient);
        $result = $client->getCategories();

        $this->assertCount(2, $result);
        $this->assertInstanceOf(Category::class, $result[0]);
        $this->assertSame('cat-1', $result[0]->id);
        $this->assertSame('cat-2', $result[1]->id);
    }

    public function testGetTagsReturnsTagArray(): void
    {
        $responseData = [
            ['id' => 'tag-1', 'name' => 'PHP', 'slug' => 'php'],
            ['id' => 'tag-2', 'name' => 'Symfony', 'slug' => 'symfony'],
        ];

        $httpClient = new MockHttpClient([
            new MockResponse(json_encode($responseData)),
        ]);

        $client = $this->createClient($httpClient);
        $result = $client->getTags();

        $this->assertCount(2, $result);
        $this->assertInstanceOf(Tag::class, $result[0]);
        $this->assertSame('tag-1', $result[0]->id);
    }

    public function testThrowsExceptionOn4xxResponse(): void
    {
        $errorBody = json_encode([
            'error' => [
                'code' => 'NOT_FOUND',
                'message' => 'Article not found',
            ],
        ]);

        $httpClient = new MockHttpClient([
            new MockResponse($errorBody, ['http_code' => 404]),
        ]);

        $client = $this->createClient($httpClient);

        $this->expectException(BlogStudioException::class);
        $this->expectExceptionMessage('Article not found');

        try {
            $client->getArticle('nonexistent');
        } catch (BlogStudioException $e) {
            $this->assertSame(404, $e->statusCode);
            $this->assertSame('NOT_FOUND', $e->errorCode);
            throw $e;
        }
    }

    public function testThrowsExceptionOnConnectionError(): void
    {
        $httpClient = new MockHttpClient([
            new MockResponse('', ['error' => 'Connection refused']),
        ]);

        $client = $this->createClient($httpClient);

        $this->expectException(BlogStudioException::class);
        $this->expectExceptionMessage('BlogStudio API error:');

        try {
            $client->getArticles();
        } catch (BlogStudioException $e) {
            $this->assertSame('CONNECTION_ERROR', $e->errorCode);
            throw $e;
        }
    }

    public function testSendsApiKeyHeader(): void
    {
        $requestHistory = [];
        $httpClient = new MockHttpClient(function (string $method, string $url, array $options) use (&$requestHistory) {
            $requestHistory[] = ['method' => $method, 'url' => $url, 'options' => $options];

            return new MockResponse(json_encode(['articles' => [], 'next_cursor' => null]));
        });

        $client = $this->createClient($httpClient);
        $client->getArticles();

        $this->assertCount(1, $requestHistory);
        $this->assertSame('GET', $requestHistory[0]['method']);
        $this->assertStringContainsString('/public/v1/articles', $requestHistory[0]['url']);

        $headers = $requestHistory[0]['options']['headers'] ?? $requestHistory[0]['options']['normalized_headers'] ?? [];
        $headerString = implode("\n", array_map(fn($h) => is_array($h) ? implode(': ', $h) : $h, $headers));
        $this->assertStringContainsString('test-api-key', $headerString);
    }
}
