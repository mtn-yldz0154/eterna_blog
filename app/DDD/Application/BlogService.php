<?php

namespace App\DDD\Application;

use App\DDD\Domain\Blog;
use App\DDD\Domain\IBlogRepository;
use Illuminate\Support\Facades\DB;

class BlogService
{
    private $blogRepository;

    public function __construct(IBlogRepository $blogRepository)
    {
        $this->blogRepository = $blogRepository;
    }

    public function createBlog(array $data): Blog
    {
        try {
            DB::beginTransaction();

            $blog = new Blog(
                $data['writerToken'],
                $data['blogTitle'],
                $data['blogContent'],
                $data['blogImage'],
                $data['blogSlug'],
                $data['categories']
            );

            $blog = $this->blogRepository->createBlog($blog);

            DB::commit();

            return $blog;
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    public function getBlogByToken(string $blogToken): Blog
    {
        $blog = $this->blogRepository->getBlogByToken($blogToken);

        if (!$blog) {
            throw new \Exception('Blog bulunamadı');
        }

        return $blog;
    }

    public function updateBlog(string $blogToken, string $writerToken, array $data): Blog
    {
        try {
            DB::beginTransaction();

            $existingBlog = $this->blogRepository->getBlogByToken($blogToken);

            if (!$existingBlog) {
                throw new \Exception('Blog bulunamadı');
            }

            if ($existingBlog->getWriterToken() !== $writerToken) {
                throw new \Exception('Bu blog size ait değil');
            }

            $updatedBlog = $this->blogRepository->updateBlog($blogToken, $data);

            DB::commit();

            return $updatedBlog;
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    public function deleteBlog(string $blogToken, string $writerToken): bool
    {
        $blog = $this->blogRepository->getBlogByToken($blogToken);

        if (!$blog) {
            throw new \Exception('Blog bulunamadı');
        }

        if ($blog->getWriterToken() !== $writerToken) {
            throw new \Exception('Bu blog size ait değil');
        }

        return $this->blogRepository->deleteBlog($blogToken);
    }

    public function publishBlog(string $blogToken, string $writerToken): Blog
    {
        $blog = $this->blogRepository->getBlogByToken($blogToken);

        if (!$blog) {
            throw new \Exception('Blog bulunamadı');
        }

        if ($blog->getWriterToken() !== $writerToken) {
            throw new \Exception('Bu blog size ait değil');
        }

        return $this->blogRepository->publishBlog($blogToken);
    }

    public function unpublishBlog(string $blogToken, string $writerToken): Blog
    {
        $blog = $this->blogRepository->getBlogByToken($blogToken);

        if (!$blog) {
            throw new \Exception('Blog bulunamadı');
        }

        if ($blog->getWriterToken() !== $writerToken) {
            throw new \Exception('Bu blog size ait değil');
        }

        return $this->blogRepository->unpublishBlog($blogToken);
    }

    public function getBlogsByWriter(string $writerToken): array
    {
        return $this->blogRepository->getBlogsByWriter($writerToken);
    }

    public function getPublishedBlogs(): array
    {
        return $this->blogRepository->getPublishedBlogs();
    }

    public function getBlogBySlug(string $blogSlug): Blog
    {
        $blog = $this->blogRepository->getBlogBySlug($blogSlug);

        if (!$blog) {
            throw new \Exception('Blog bulunamadı');
        }

        return $blog;
    }
}
