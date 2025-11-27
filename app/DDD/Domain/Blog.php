<?php

namespace App\DDD\Domain;

class Blog
{
    private string $blogToken;
    private string $writerToken;
    private string $blogTitle;
    private string $blogContent;
    private string $blogImage;
    private string $blogSlug;
    private array $categories;

    public function __construct(
        string $writerToken,
        string $blogTitle,
        string $blogContent,
        string $blogImage,
        string $blogSlug,
        array $categories
    ) {
        $this->blogToken = '';
        $this->writerToken = $writerToken;
        $this->blogTitle = $blogTitle;
        $this->blogContent = $blogContent;
        $this->blogImage = $blogImage;
        $this->blogSlug = $blogSlug;
        $this->categories = $categories;
    }

    public function getBlogToken(): string
    {
        return $this->blogToken;
    }

    public function setBlogToken(string $blogToken): void
    {
        $this->blogToken = $blogToken;
    }

    public function getWriterToken(): string
    {
        return $this->writerToken;
    }

    public function getBlogTitle(): string
    {
        return $this->blogTitle;
    }

    public function getBlogContent(): string
    {
        return $this->blogContent;
    }

    public function getBlogImage(): string
    {
        return $this->blogImage;
    }

    public function getBlogSlug(): string
    {
        return $this->blogSlug;
    }

    public function getCategories(): array
    {
        return $this->categories;
    }

    public function setBlogTitle(string $blogTitle): void
    {
        $this->blogTitle = $blogTitle;
    }

    public function setBlogContent(string $blogContent): void
    {
        $this->blogContent = $blogContent;
    }

    public function setBlogImage(string $blogImage): void
    {
        $this->blogImage = $blogImage;
    }

    public function setBlogSlug(string $blogSlug): void
    {
        $this->blogSlug = $blogSlug;
    }

    public function setCategories(array $categories): void
    {
        $this->categories = $categories;
    }

    public function toArray(): array
    {
        return [
            'blogToken' => $this->blogToken,
            'writerToken' => $this->writerToken,
            'blogTitle' => $this->blogTitle,
            'blogContent' => $this->blogContent,
            'blogImage' => $this->blogImage,
            'blogSlug' => $this->blogSlug,
            'categories' => $this->categories,
        ];
    }
}
