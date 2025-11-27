<?php

namespace App\DDD\Insfrastructure;

use App\DDD\Domain\IAdminRepository;
use App\Helpers\StatusHelper;
use App\Models\User;
use App\Models\Blog;
use App\Models\Category;
use App\Models\BlogComment;
use App\Models\UserRole;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class AdminRepository implements IAdminRepository
{
    public function getAllUsers(): array
    {
        $adminRole = UserRole::where('roleName', 'Admin')->first();
        
        $query = User::with('role');
        
        if ($adminRole) {
            $query->where('roleToken', '!=', $adminRole->roleToken);
        }
        
        $users = $query->select('userToken', 'name', 'lastName', 'email', 'phone', 'roleToken', 'status', 'created_at', 'deleted_at')
            ->get()
            ->map(function ($user) {
                return [
                    'userToken' => $user->userToken,
                    'name' => $user->name,
                    'lastName' => $user->lastName,
                    'email' => $user->email,
                    'phone' => $user->phone,
                    'roleName' => $user->role ? $user->role->roleName : null,
                    'status' => $user->status,
                    'created_at' => $user->created_at,
                    'deleted_at' => $user->deleted_at,
                ];
            })
            ->toArray();

        return $users;
    }

    public function getAllWriters(): array
    {
        $writerRole = UserRole::where('roleName', 'Writer')->first();
        
        if (!$writerRole) {
            return [];
        }

        $writers = User::with('role')
            ->where('roleToken', $writerRole->roleToken)
            ->select('userToken', 'name', 'lastName', 'email', 'phone', 'roleToken', 'status', 'created_at', 'deleted_at')
            ->get()
            ->map(function ($user) {
                return [
                    'userToken' => $user->userToken,
                    'name' => $user->name,
                    'lastName' => $user->lastName,
                    'email' => $user->email,
                    'phone' => $user->phone,
                    'status' => $user->status, 
                    'created_at' => $user->created_at,
                    'deleted_at' => $user->deleted_at,
                ];
            })
            ->toArray();

        return $writers;
    }

    public function getUserByToken(string $userToken): ?User
    {
        return User::withTrashed()
            ->where('userToken', $userToken)
            ->first();
    }

    public function getWriterByToken(string $userToken): ?User
    {
        $writerRole = UserRole::where('roleName', 'Writer')->first();
        
        if (!$writerRole) {
            return null;
        }

        return User::withTrashed()
            ->where('userToken', $userToken)
            ->where('roleToken', $writerRole->roleToken)
            ->first();
    }

    public function deleteUser(User $user): bool
    {
        return DB::transaction(function () use ($user) {
            $this->appendUniqueIdentifiers($user);
            $user->status = 2;
            $user->save();

            $this->softDeleteUserComments($user->userToken);

            $user->delete();

            return true;
        });
    }

    public function deactivateWriter(User $writer): User
    {
        StatusHelper::deactivate(User::class, $writer->userToken, 'userToken');
        return $writer->fresh();
    }

    public function deleteWriter(User $writer): bool
    {
        return DB::transaction(function () use ($writer) {
            $this->appendUniqueIdentifiers($writer);
            $writer->status = 2;
            $writer->save();

            $this->softDeleteWriterBlogs($writer);
            $this->softDeleteUserComments($writer->userToken);

            $writer->delete();

            return true;
        });
    }

    public function approveWriter(User $writer): User
    {
        StatusHelper::activate(User::class, $writer->userToken, 'userToken');
        return $writer->fresh();
    }

    public function rejectWriter(User $writer): bool
    {
        return $writer->delete(); 
    }

    public function getAllBlogs(): array
    {
        $blogs = Blog::with(['writer', 'blogCategories.category'])
            ->select('blogToken', 'writerToken', 'blogTitle', 'blogContent', 'blogImage', 'blogSlug', 'blogPublishedAt', 'status', 'created_at', 'deleted_at')
            ->get()
            ->map(function ($blog) {
                return [
                    'blogToken' => $blog->blogToken,
                    'writerName' => $blog->writer ? $blog->writer->name . ' ' . $blog->writer->lastName : null,
                    'writerEmail' => $blog->writer ? $blog->writer->email : null,
                    'blogTitle' => $blog->blogTitle,
                    'blogContent' => substr($blog->blogContent, 0, 200) . '...',
                    'blogImage' => $blog->blogImage,
                    'blogSlug' => $blog->blogSlug,
                    'blogPublishedAt' => $blog->blogPublishedAt,
                    'status' => $blog->status,
                    'deleted_at' => $blog->deleted_at,
                    'categories' => $blog->blogCategories->map(function ($bc) {
                        return $bc->category ? $bc->category->categoryName : null;
                    })->filter()->toArray(),
                    'created_at' => $blog->created_at,
                ];
            })
            ->toArray();

        return $blogs;
    }

    public function getDashboardStats(): array
    {
        $adminRole = UserRole::where('roleName', 'Admin')->first();
        $writerRole = UserRole::where('roleName', 'Writer')->first();
        $userRole = UserRole::where('roleName', 'User')->first();

        $stats = [
            'totalUsers' => User::count(),
            'totalWriters' => $writerRole ? User::where('roleToken', $writerRole->roleToken)->count() : 0,
            'pendingWriters' => $writerRole ? User::where('roleToken', $writerRole->roleToken)->where('status', 0)->count() : 0,
            'totalBlogs' => Blog::count(),
            'publishedBlogs' => Blog::where('status', 1)->count(),
            'draftBlogs' => Blog::where('status', 0)->count(),
        ];

        return $stats;
    }

    public function getAllCategories(): array
    {
        $categories = Category::withTrashed()
            ->select('categoryToken', 'categoryName', 'status', 'created_at', 'deleted_at')
            ->get()
            ->map(function ($category) {
                return [
                    'categoryToken' => $category->categoryToken,
                    'categoryName' => $category->categoryName,
                    'status' => $category->status,
                    'created_at' => $category->created_at,
                    'deleted_at' => $category->deleted_at,
                ];
            })
            ->toArray();

        return $categories;
    }

    public function getCategoryByToken(string $categoryToken): ?Category
    {
        return Category::withTrashed()
            ->where('categoryToken', $categoryToken)
            ->first();
    }

    public function createCategory(string $categoryName): Category
    {
        return Category::create([
            'categoryToken' => Str::uuid(),
            'categoryName' => $categoryName,
            'status' => 1,
        ]);
    }

    public function updateCategory(Category $category, string $categoryName): Category
    {
        $category->categoryName = $categoryName;
        $category->save();
        return $category;
    }

    public function deleteCategory(Category $category): bool
    {
        $category->status = 0;
        $category->save();
        return $category->delete();
    }

    public function deactivateCategory(Category $category): Category
    {
        StatusHelper::deactivate(Category::class, $category->categoryToken);
        return $category->fresh();
    }

    public function activateCategory(Category $category): Category
    {
        StatusHelper::activate(Category::class, $category->categoryToken);
        return $category->fresh();
    }

    private function appendUniqueIdentifiers(User $user): void
    {
        if ($user->email) {
            $parts = explode('@', $user->email);
            if (count($parts) === 2) {
                $user->email = $parts[0] . '+deleted_' . uniqid() . '@' . $parts[1];
            } else {
                $user->email .= '_deleted_' . uniqid();
            }
        }

        if ($user->phone) {
            $user->phone .= '_deleted_' . uniqid();
        }
    }

    private function softDeleteWriterBlogs(User $writer): void
    {
        $blogs = Blog::where('writerToken', $writer->userToken)->get();

        foreach ($blogs as $blog) {
            if ($blog->status !== 2) {
                $blog->status = 2;
                $blog->save();
            }

            if (!$blog->trashed()) {
                $blog->delete();
            }

            $this->softDeleteBlogComments($blog->blogToken);
        }
    }

    private function softDeleteBlogComments(string $blogToken): void
    {
        BlogComment::where('blogToken', $blogToken)->update(['status' => 2]);
        BlogComment::where('blogToken', $blogToken)->delete();
    }

    private function softDeleteUserComments(string $userToken): void
    {
        BlogComment::where('commenterToken', $userToken)->update(['status' => 2]);
        BlogComment::where('commenterToken', $userToken)->delete();
    }
}

