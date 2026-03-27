<?php

// Copyright (c) 2026 Marian Abaffy, Marphy s.r.o.

namespace Marphy\BlogStudioBundle\Client;

use Marphy\BlogStudioBundle\Exception\BlogStudioException;
use Marphy\BlogStudioBundle\Model\Article;
use Marphy\BlogStudioBundle\Model\ArticleList;
use Marphy\BlogStudioBundle\Model\Category;
use Marphy\BlogStudioBundle\Model\Tag;
use Symfony\Contracts\HttpClient\HttpClientInterface;

final class BlogStudioClient implements BlogStudioClientInterface
{
    public function __construct(
        private readonly HttpClientInterface $httpClient,
        private readonly string $apiKey,
        private readonly string $baseUrl,
    ) {}

    public function getArticles(int $limit = 20, ?string $cursor = null, ?string $categoryId = null): ArticleList
    {
        $query = ['limit' => $limit];
        if ($cursor !== null) {
            $query['cursor'] = $cursor;
        }
        if ($categoryId !== null) {
            $query['category_id'] = $categoryId;
        }

        $data = $this->request('GET', '/public/v1/articles', $query);

        return ArticleList::fromArray($data);
    }

    public function getArticle(string $slug): Article
    {
        $data = $this->request('GET', '/public/v1/articles/' . urlencode($slug));

        return Article::fromArray($data);
    }

    public function getCategories(): array
    {
        $data = $this->request('GET', '/public/v1/categories');

        return array_map(Category::fromArray(...), $data);
    }

    public function getTags(): array
    {
        $data = $this->request('GET', '/public/v1/tags');

        return array_map(Tag::fromArray(...), $data);
    }

    private function request(string $method, string $path, array $query = []): array
    {
        try {
            $response = $this->httpClient->request($method, $this->baseUrl . $path, [
                'headers' => ['X-API-Key' => $this->apiKey],
                'query' => $query,
            ]);

            $statusCode = $response->getStatusCode();

            if ($statusCode >= 400) {
                $body = $response->toArray(false);
                throw new BlogStudioException(
                    $body['error']['message'] ?? "Request failed with status $statusCode",
                    $statusCode,
                    $body['error']['code'] ?? 'UNKNOWN',
                );
            }

            return $response->toArray();
        } catch (BlogStudioException $e) {
            throw $e;
        } catch (\Throwable $e) {
            throw new BlogStudioException(
                'BlogStudio API error: ' . $e->getMessage(),
                0,
                'CONNECTION_ERROR',
                $e,
            );
        }
    }
}
