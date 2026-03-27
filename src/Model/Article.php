<?php

// Copyright (c) 2026 Marian Abaffy, Marphy s.r.o.

namespace Marphy\BlogStudioBundle\Model;

final class Article
{
    public function __construct(
        public readonly string $id,
        public readonly string $title,
        public readonly string $slug,
        public readonly string $content,
        public readonly ?string $excerpt = null,
        public readonly ?string $featuredImageUrl = null,
        public readonly ?string $categoryId = null,
        public readonly ?string $metaTitle = null,
        public readonly ?string $metaDescription = null,
        public readonly ?string $ogImageUrl = null,
        public readonly ?string $canonicalUrl = null,
        public readonly ?string $publishedAt = null,
        public readonly array $tags = [],
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            id: $data['id'],
            title: $data['title'],
            slug: $data['slug'],
            content: $data['content'],
            excerpt: $data['excerpt'] ?? null,
            featuredImageUrl: $data['featured_image_url'] ?? null,
            categoryId: $data['category_id'] ?? null,
            metaTitle: $data['meta_title'] ?? null,
            metaDescription: $data['meta_description'] ?? null,
            ogImageUrl: $data['og_image_url'] ?? null,
            canonicalUrl: $data['canonical_url'] ?? null,
            publishedAt: $data['published_at'] ?? null,
            tags: $data['tags'] ?? [],
        );
    }
}
