<?php

namespace App\DDD\Application;

use App\DDD\Domain\IAdminRepository;
use App\DDD\Domain\IBlogRepository;
use App\Models\User;
use App\Events\CommentApproved;
use App\Helpers\NotificationHelper;
use Illuminate\Support\Facades\DB;

class AdminService
{
    private $adminRepository;
    private $blogRepository;

    public function __construct(IAdminRepository $adminRepository, IBlogRepository $blogRepository)
    {
        $this->adminRepository = $adminRepository;
        $this->blogRepository = $blogRepository;
    }


    public function getUsers(): array
    {
        return $this->adminRepository->getAllUsers();
    }


    public function getWriters(): array
    {
        return $this->adminRepository->getAllWriters();
    }

 
    public function approveWriter(string $userToken): array
    {
        $writer = $this->adminRepository->getWriterByToken($userToken);

        if (!$writer) {
            throw new \Exception('Yazar bulunamadı');
        }

        $approvedWriter = $this->adminRepository->approveWriter($writer);

        return [
            'userToken' => $approvedWriter->userToken,
            'name' => $approvedWriter->name,
            'status' => $approvedWriter->status,
        ];
    }


    public function deleteUser(string $userToken): bool
    {
        $user = $this->adminRepository->getUserByToken($userToken);

        if (!$user) {
            throw new \Exception('Kullanıcı bulunamadı');
        }

        return $this->adminRepository->deleteUser($user);
    }

 
    public function deactivateWriter(string $userToken): array
    {
        $writer = $this->adminRepository->getWriterByToken($userToken);

        if (!$writer) {
            throw new \Exception('Yazar bulunamadı');
        }

        $deactivatedWriter = $this->adminRepository->deactivateWriter($writer);

        return [
            'userToken' => $deactivatedWriter->userToken,
            'name' => $deactivatedWriter->name,
            'status' => $deactivatedWriter->status,
        ];
    }

 
    public function deleteWriter(string $userToken): bool
    {
        $writer = $this->adminRepository->getWriterByToken($userToken);

        if (!$writer) {
            throw new \Exception('Yazar bulunamadı');
        }

        return $this->adminRepository->deleteWriter($writer);
    }


    public function rejectWriter(string $userToken): bool
    {
        $writer = $this->adminRepository->getWriterByToken($userToken);

        if (!$writer) {
            throw new \Exception('Yazar bulunamadı');
        }

        return $this->adminRepository->rejectWriter($writer);
    }

    public function getBlogs(): array
    {
        return $this->adminRepository->getAllBlogs();
    }

    public function getBlogByToken(string $blogToken): array
    {
        $blog = $this->blogRepository->getBlogByToken($blogToken);

        if (!$blog) {
            throw new \Exception('Blog bulunamadı');
        }

        return $blog->toArray();
    }

    public function getDashboardStats(): array
    {
        return $this->adminRepository->getDashboardStats();
    }

    public function getCategories(): array
    {
        return $this->adminRepository->getAllCategories();
    }

    public function createCategory(string $categoryName): array
    {
        $category = $this->adminRepository->createCategory($categoryName);

        return [
            'categoryToken' => $category->categoryToken,
            'categoryName' => $category->categoryName,
            'status' => $category->status,
        ];
    }

    public function updateCategory(string $categoryToken, string $categoryName): array
    {
        $category = $this->adminRepository->getCategoryByToken($categoryToken);

        if (!$category) {
            throw new \Exception('Kategori bulunamadı');
        }

        $updatedCategory = $this->adminRepository->updateCategory($category, $categoryName);

        return [
            'categoryToken' => $updatedCategory->categoryToken,
            'categoryName' => $updatedCategory->categoryName,
            'status' => $updatedCategory->status,
        ];
    }

    public function deleteCategory(string $categoryToken): bool
    {
        $category = $this->adminRepository->getCategoryByToken($categoryToken);

        if (!$category) {
            throw new \Exception('Kategori bulunamadı');
        }

        return $this->adminRepository->deleteCategory($category);
    }

    public function deactivateCategory(string $categoryToken): array
    {
        $category = $this->adminRepository->getCategoryByToken($categoryToken);

        if (!$category) {
            throw new \Exception('Kategori bulunamadı');
        }

        $deactivatedCategory = $this->adminRepository->deactivateCategory($category);

        return [
            'categoryToken' => $deactivatedCategory->categoryToken,
            'categoryName' => $deactivatedCategory->categoryName,
            'status' => $deactivatedCategory->status,
        ];
    }

    public function activateCategory(string $categoryToken): array
    {
        $category = $this->adminRepository->getCategoryByToken($categoryToken);

        if (!$category) {
            throw new \Exception('Kategori bulunamadı');
        }

        $activatedCategory = $this->adminRepository->activateCategory($category);

        return [
            'categoryToken' => $activatedCategory->categoryToken,
            'categoryName' => $activatedCategory->categoryName,
            'status' => $activatedCategory->status,
        ];
    }

    public function updateBlog(string $blogToken, array $data): array
    {
        try {
            DB::beginTransaction();

            $updatedBlog = $this->blogRepository->updateBlog($blogToken, $data);

            DB::commit();

            return $updatedBlog->toArray();
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    public function deleteBlog(string $blogToken): bool
    {
        $blog = $this->blogRepository->getBlogByToken($blogToken);

        if (!$blog) {
            throw new \Exception('Blog bulunamadı');
        }

        return $this->blogRepository->deleteBlog($blogToken);
    }

    public function updateCommentStatus(string $commentToken, int $status): array
    {
        $comment = \App\Models\BlogComment::where('commentToken', $commentToken)->first();

        if (!$comment) {
            throw new \Exception('Yorum bulunamadı');
        }

        $oldStatus = $comment->status;
        $comment->status = $status;
        $comment->save();

        $comment->load('commenter', 'blog');

        if ($oldStatus === 0 && $status === 1 && $comment->commenter && $comment->blog) {
            try {
                if ($comment->commenter->email) {
                    \Illuminate\Support\Facades\Mail::to($comment->commenter->email)->send(
                        new \App\Mail\CommentApprovalNotification(
                            $comment->blog->blogTitle,
                            $comment->blog->blogSlug,
                            $comment->commentContent
                        )
                    );
                }
            } catch (\Exception $e) {
                \Log::error('Yorum onay bildirim maili gönderilemedi: ' . $e->getMessage());
            }

            try {
                event(new CommentApproved(
                    $comment->blogToken,
                    $comment->blog->blogTitle,
                    $comment->blog->blogSlug,
                    $comment->commentContent,
                    $comment->commentToken,
                    $comment->commenterToken
                ));
            } catch (\Exception $e) {
                \Log::error('Yorum onay broadcast event gönderilemedi: ' . $e->getMessage());
            }

            try {
                if ($comment->commenter) {
                    NotificationHelper::createNotification(
                        $comment->commenterToken,
                        'Yorumunuz Onaylandı',
                        '"' . $comment->blog->blogTitle . '" yazısındaki yorumunuz onaylandı.',
                        'comment.approved'
                    );
                }
            } catch (\Exception $e) {
                \Log::error('Yorum onay bildirimi oluşturulamadı: ' . $e->getMessage());
            }
        }

        return [
            'commentToken' => $comment->commentToken,
            'commentContent' => $comment->commentContent,
            'commenterName' => $comment->commenter ? $comment->commenter->name . ' ' . $comment->commenter->lastName : 'Anonim',
            'commenterEmail' => $comment->commenter ? $comment->commenter->email : null,
            'status' => $comment->status,
            'createdAt' => $comment->created_at,
        ];
    }

    public function deleteComment(string $commentToken): bool
    {
        $comment = \App\Models\BlogComment::where('commentToken', $commentToken)->first();

        if (!$comment) {
            throw new \Exception('Yorum bulunamadı');
        }

        $comment->status = 2;
        $comment->save();
        $comment->delete();

        return true;
    }
}

