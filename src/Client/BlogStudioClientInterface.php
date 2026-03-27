<?php

// Copyright (c) 2026 Marian Abaffy, Marphy s.r.o.

namespace Marphy\BlogStudioBundle\Client;

use Marphy\BlogStudioBundle\Model\Article;
use Marphy\BlogStudioBundle\Model\ArticleList;
use Marphy\BlogStudioBundle\Model\Category;
use Marphy\BlogStudioBundle\Model\Tag;

interface BlogStudioClientInterface
{
    public function getArticles(int $limit = 20, ?string $cursor = null, ?string $categoryId = null): ArticleList;

    public function getArticle(string $slug): Article;

    /** @return Category[] */
    public function getCategories(): array;

    /** @return Tag[] */
    public function getTags(): array;
}
