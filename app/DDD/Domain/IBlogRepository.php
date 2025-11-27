<?php

namespace App\DDD\Domain;

interface IBlogRepository
{
    public function createBlog(Blog $blog): Blog;

    public function getBlogByToken(string $blogToken): ?Blog;

    public function updateBlog(string $blogToken, array $data): Blog;

    public function deleteBlog(string $blogToken): bool;

    public function publishBlog(string $blogToken): Blog;

    public function unpublishBlog(string $blogToken): Blog;

    public function getBlogsByWriter(string $writerToken): array;

    public function getPublishedBlogs(): array;

    public function getBlogBySlug(string $blogSlug): ?Blog;
}
