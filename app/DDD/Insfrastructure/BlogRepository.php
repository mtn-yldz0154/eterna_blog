<?php

namespace App\DDD\Insfrastructure;

use App\DDD\Domain\Blog;
use App\DDD\Domain\IBlogRepository;
use App\Helpers\StatusHelper;
use App\Models\Blog as ModelsBlog;
use App\Models\BlogCategory as ModelsBlogCategory;
use Illuminate\Support\Str;
use Carbon\Carbon;

class BlogRepository implements IBlogRepository
{
    private function modelToDomain(ModelsBlog $blogModel): Blog
    {
        $categories = $blogModel->blogCategories
            ->where('status', 1)
            ->pluck('categoryToken')
            ->toArray();
        
        $blog = new Blog(
            $blogModel->writerToken,
            $blogModel->blogTitle,
            $blogModel->blogContent,
            $blogModel->blogImage,
            $blogModel->blogSlug,
            $categories
        );
        
        $blog->setBlogToken($blogModel->blogToken);
        
        return $blog;
    }

    public function createBlog(Blog $blog): Blog
    {
        $blogModel = ModelsBlog::create([
            'blogToken' => Str::uuid(),
            'writerToken' => $blog->getWriterToken(),
            'blogTitle' => $blog->getBlogTitle(),
            'blogContent' => $blog->getBlogContent(),
            'blogImage' => $blog->getBlogImage(),
            'blogSlug' => $blog->getBlogSlug(),
            'status' => 0, 
        ]);
        
        foreach ($blog->getCategories() as $category) {
            ModelsBlogCategory::create([
                'blogCategoryToken' => Str::uuid(),
                'blogToken' => $blogModel->blogToken,
                'categoryToken' => $category,
                'status' => 1, 
            ]);
        }

        $blog->setBlogToken($blogModel->blogToken);
        
        $blogModel->load(['blogCategories' => function($query) {
            $query->where('status', 1);
        }]);
        
        return $this->modelToDomain($blogModel);
    }

    public function getBlogByToken(string $blogToken): ?Blog
    {
        $blogModel = ModelsBlog::where('blogToken', $blogToken)
            ->first();
        
        if (!$blogModel) {
            return null;
        }
        
        $blogModel->load(['blogCategories' => function($query) {
            $query->where('status', 1);
        }]);
        
        return $this->modelToDomain($blogModel);
    }

    public function updateBlog(string $blogToken, array $data): Blog
    {
        $blogModel = ModelsBlog::where('blogToken', $blogToken)->first();
        
        if (!$blogModel) {
            throw new \Exception('Blog bulunamadı');
        }

        $updateData = [];
        
        if (isset($data['blogTitle'])) {
            $updateData['blogTitle'] = trim($data['blogTitle']);
        }
        if (isset($data['blogContent'])) {
            $updateData['blogContent'] = $data['blogContent'];
        }
        if (isset($data['blogImage']) && $data['blogImage'] !== '' && $data['blogImage'] !== null) {
            $updateData['blogImage'] = $data['blogImage'];
        }
        if (isset($data['blogSlug'])) {
            $updateData['blogSlug'] = trim($data['blogSlug']);
        }

        $blogModel->update($updateData);
        $blogModel->save();

        $newCategoryTokens = isset($data['categories']) && is_array($data['categories']) ? $data['categories'] : [];
        $existingBlogCategories = ModelsBlogCategory::where('blogToken', $blogToken)->get();
        
        foreach ($existingBlogCategories as $existingCategory) {
            if (!in_array($existingCategory->categoryToken, $newCategoryTokens)) {
                $existingCategory->status = 2;
                $existingCategory->save();
            }
        }
        
        foreach ($newCategoryTokens as $categoryToken) {
            $existingCategory = ModelsBlogCategory::where('blogToken', $blogToken)
                ->where('categoryToken', $categoryToken)
                ->first();
            
            if ($existingCategory) {
                if ($existingCategory->status != 1) {
                    $existingCategory->status = 1;
                    $existingCategory->save();
                }
            } else {
                ModelsBlogCategory::create([
                    'blogCategoryToken' => Str::uuid(),
                    'blogToken' => $blogModel->blogToken,
                    'categoryToken' => $categoryToken,
                    'status' => 1,
                ]);
            }
        }

        $blogModel->refresh();
        $blogModel->unsetRelation('blogCategories');
        $blogModel->load(['blogCategories' => function($query) {
            $query->where('status', 1);
        }]);
        
        return $this->modelToDomain($blogModel);
    }

    public function deleteBlog(string $blogToken): bool
    {
        $blogModel = ModelsBlog::where('blogToken', $blogToken)->first();
        
        if (!$blogModel) {
            throw new \Exception('Blog bulunamadı');
        }

        $blogModel->status = 2;
        $blogModel->save();
        
        $blogModel->delete();
        
        return true;
    }

    public function publishBlog(string $blogToken): Blog
    {
        $blogModel = ModelsBlog::where('blogToken', $blogToken)->first();
        
        if (!$blogModel) {
            throw new \Exception('Blog bulunamadı');
        }

        $blogModel->status = 1;
        $blogModel->blogPublishedAt = Carbon::now();
        $blogModel->save();

        return $this->modelToDomain($blogModel->fresh(['blogCategories']));
    }

    public function unpublishBlog(string $blogToken): Blog
    {
        $blogModel = ModelsBlog::where('blogToken', $blogToken)->first();
        
        if (!$blogModel) {
            throw new \Exception('Blog bulunamadı');
        }

        $blogModel->status = 0;
        $blogModel->blogPublishedAt = null;
        $blogModel->save();

        return $this->modelToDomain($blogModel->fresh(['blogCategories']));
    }

    public function getBlogsByWriter(string $writerToken): array
    {
        $blogs = ModelsBlog::where('writerToken', $writerToken)
            ->with('blogCategories.category')
            ->orderBy('created_at', 'desc')
            ->get()
            ->map(function ($blogModel) {
                return [
                    'blogToken' => $blogModel->blogToken,
                    'blogTitle' => $blogModel->blogTitle,
                    'blogContent' => substr($blogModel->blogContent, 0, 200) . '...',
                    'blogImage' => $blogModel->blogImage,
                    'blogSlug' => $blogModel->blogSlug,
                    'blogPublishedAt' => $blogModel->blogPublishedAt,
                    'status' => $blogModel->status,
                    'categories' => $blogModel->blogCategories
                        ->where('status', 1)
                        ->map(function ($bc) {
                            return $bc->category ? [
                                'categoryToken' => $bc->category->categoryToken,
                                'categoryName' => $bc->category->categoryName,
                            ] : null;
                        })
                        ->filter()
                        ->values()
                        ->toArray(),
                    'created_at' => $blogModel->created_at,
                    'updated_at' => $blogModel->updated_at,
                ];
            })
            ->toArray();

        return $blogs;
    }

    public function getPublishedBlogs(): array
    {
        $blogs = ModelsBlog::where('status', 1)
            ->with(['writer', 'blogCategories.category', 'blogComments'])
            ->orderBy('blogPublishedAt', 'desc')
            ->get()
            ->map(function ($blogModel) {
                return [
                    'blogToken' => $blogModel->blogToken,
                    'title' => $blogModel->blogTitle,
                    'content' => substr($blogModel->blogContent, 0, 200) . '...',
                    'slug' => $blogModel->blogSlug,
                    'image' => $blogModel->blogImage ? '/storage/' . $blogModel->blogImage : null,
                    'publishedAt' => $blogModel->blogPublishedAt,
                    'writerName' => $blogModel->writer ? $blogModel->writer->name . ' ' . $blogModel->writer->lastName : null,
                    'categories' => $blogModel->blogCategories
                        ->where('status', 1)
                        ->map(function ($bc) {
                            return $bc->category ? $bc->category->categoryName : null;
                        })
                        ->filter()
                        ->values()
                        ->toArray(),
                    'comments' => $blogModel->blogComments ? $blogModel->blogComments->count() : 0,
                ];
            })
            ->toArray();

        return $blogs;
    }

    public function getBlogBySlug(string $blogSlug): ?Blog
    {
        $blogModel = ModelsBlog::where('blogSlug', $blogSlug)
            ->where('status', 1)
            ->first();
        
        if (!$blogModel) {
            return null;
        }
        
        $blogModel->load(['blogCategories' => function($query) {
            $query->where('status', 1);
        }]);
        
        return $this->modelToDomain($blogModel);
    }
}
