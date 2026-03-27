<?php

// Copyright (c) 2026 Marian Abaffy, Marphy s.r.o.

namespace Marphy\BlogStudioBundle\Model;

final class ArticleList
{
    /** @param Article[] $articles */
    public function __construct(
        public readonly array $articles,
        public readonly ?string $nextCursor = null,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            articles: array_map(Article::fromArray(...), $data['articles'] ?? []),
            nextCursor: $data['next_cursor'] ?? null,
        );
    }
}
