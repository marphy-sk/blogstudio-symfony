<?php

// Copyright (c) 2026 Marian Abaffy, Marphy s.r.o.

namespace Marphy\BlogStudioBundle\Twig;

use Marphy\BlogStudioBundle\Client\BlogStudioClientInterface;
use Marphy\BlogStudioBundle\Model\Article;
use Marphy\BlogStudioBundle\Model\ArticleList;
use Twig\Extension\AbstractExtension;
use Twig\TwigFunction;

class BlogStudioTwigExtension extends AbstractExtension
{
    public function __construct(
        private readonly BlogStudioClientInterface $client,
        private readonly string $publicKey,
    ) {}

    public function getFunctions(): array
    {
        return [
            new TwigFunction('blogstudio_articles', $this->getArticles(...)),
            new TwigFunction('blogstudio_article', $this->getArticle(...)),
            new TwigFunction('blogstudio_categories', $this->getCategories(...)),
            new TwigFunction('blogstudio_tags', $this->getTags(...)),
            new TwigFunction('blogstudio_tracker', $this->renderTracker(...), ['is_safe' => ['html']]),
        ];
    }

    public function getArticles(int $limit = 20, ?string $cursor = null, ?string $categoryId = null): ArticleList
    {
        return $this->client->getArticles($limit, $cursor, $categoryId);
    }

    public function getArticle(string $slug): Article
    {
        return $this->client->getArticle($slug);
    }

    public function getCategories(): array
    {
        return $this->client->getCategories();
    }

    public function getTags(): array
    {
        return $this->client->getTags();
    }

    public function renderTracker(string $articleId): string
    {
        $key = htmlspecialchars($this->publicKey, ENT_QUOTES);
        $id = htmlspecialchars($articleId, ENT_QUOTES);

        return <<<HTML
<script src="https://cdn.jsdelivr.net/npm/@blogstudio/tracker/dist/snippet.global.js"
  data-api-key="$key"
  data-article-id="$id"
  defer></script>
HTML;
    }
}
