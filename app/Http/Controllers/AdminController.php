<?php

namespace App\Http\Controllers;

use App\DDD\Application\AdminService;
use App\Helpers\FileHelper;
use App\Helpers\ResponseHelper;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    private $adminService;
    private $fileHelper;

    public function __construct(AdminService $adminService, FileHelper $fileHelper)
    {
        $this->adminService = $adminService;
        $this->fileHelper = $fileHelper;
    }

       
    public function getUsers(Request $request)
    {
        try {
            $users = $this->adminService->getUsers();
            return ResponseHelper::successResponse($users, 'Kullanıcılar başarıyla getirildi', 200);
        } catch (\Exception $e) {
            return ResponseHelper::exceptionResponse($e, 500, 'Kullanıcılar getirilemedi');
        }
    }

    public function getWriters(Request $request)
    {
        try {
            $writers = $this->adminService->getWriters();
            return ResponseHelper::successResponse($writers, 'Yazarlar başarıyla getirildi', 200);
        } catch (\Exception $e) {
            return ResponseHelper::exceptionResponse($e, 500, 'Yazarlar getirilemedi');
        }
    }

    public function approveWriter(Request $request, string $userToken)
    {
        try {
            $result = $this->adminService->approveWriter($userToken);
            return ResponseHelper::successResponse($result, 'Yazar başarıyla onaylandı', 200);
        } catch (\Exception $e) {
            $statusCode = $e->getMessage() === 'Yazar bulunamadı' ? 404 : 500;
            return ResponseHelper::exceptionResponse($e, $statusCode, 'Yazar onaylanamadı');
        }
    }

    public function deleteUser(Request $request, string $userToken)
    {
        try {
            $this->adminService->deleteUser($userToken);
            return ResponseHelper::successResponse(null, 'Kullanıcı başarıyla silindi', 200);
        } catch (\Exception $e) {
            $statusCode = $e->getMessage() === 'Kullanıcı bulunamadı' ? 404 : 500;
            return ResponseHelper::exceptionResponse($e, $statusCode, 'Kullanıcı silinemedi');
        }
    }

    public function deactivateWriter(Request $request, string $userToken)
    {
        try {
            $result = $this->adminService->deactivateWriter($userToken);
            return ResponseHelper::successResponse($result, 'Yazar başarıyla pasif yapıldı', 200);
        } catch (\Exception $e) {
            $statusCode = $e->getMessage() === 'Yazar bulunamadı' ? 404 : 500;
            return ResponseHelper::exceptionResponse($e, $statusCode, 'Yazar pasif yapılamadı');
        }
    }

    public function deleteWriter(Request $request, string $userToken)
    {
        try {
            $this->adminService->deleteWriter($userToken);
            return ResponseHelper::successResponse(null, 'Yazar başarıyla silindi', 200);
        } catch (\Exception $e) {
            $statusCode = $e->getMessage() === 'Yazar bulunamadı' ? 404 : 500;
            return ResponseHelper::exceptionResponse($e, $statusCode, 'Yazar silinemedi');
        }
    }

    public function rejectWriter(Request $request, string $userToken)
    {
        try {
            $this->adminService->rejectWriter($userToken);
            return ResponseHelper::successResponse(null, 'Yazar başarıyla reddedildi', 200);
        } catch (\Exception $e) {
            $statusCode = $e->getMessage() === 'Yazar bulunamadı' ? 404 : 500;
            return ResponseHelper::exceptionResponse($e, $statusCode, 'Yazar reddedilemedi');
        }
    }

    public function getBlogs(Request $request)
    {
        try {
            $blogs = $this->adminService->getBlogs();
            return ResponseHelper::successResponse($blogs, 'Bloglar başarıyla getirildi', 200);
        } catch (\Exception $e) {
            return ResponseHelper::exceptionResponse($e, 500, 'Bloglar getirilemedi');
        }
    }

    public function getBlog(Request $request, string $blogToken)
    {
        try {
            $blog = $this->adminService->getBlogByToken($blogToken);
            
            $blogModel = \App\Models\Blog::where('blogToken', $blogToken)
                ->with(['blogComments.commenter'])
                ->first();
            
            if ($blogModel) {
                $blog['comments'] = $blogModel->blogComments
                    ->map(function($comment) {
                        return [
                            'commentToken' => $comment->commentToken,
                            'commentContent' => $comment->commentContent,
                            'commenterName' => $comment->commenter ? $comment->commenter->name . ' ' . $comment->commenter->lastName : 'Anonim',
                            'commenterEmail' => $comment->commenter ? $comment->commenter->email : null,
                            'status' => $comment->status,
                            'createdAt' => $comment->created_at,
                        ];
                    })
                    ->values()
                    ->toArray();
            } else {
                $blog['comments'] = [];
            }
            
            return ResponseHelper::successResponse($blog, 'Blog başarıyla getirildi', 200);
        } catch (\Exception $e) {
            $statusCode = $e->getMessage() === 'Blog bulunamadı' ? 404 : 500;
            return ResponseHelper::exceptionResponse($e, $statusCode, 'Blog getirilemedi');
        }
    }

    public function getDashboardStats(Request $request)
    {
        try {
            $stats = $this->adminService->getDashboardStats();
            return ResponseHelper::successResponse($stats, 'İstatistikler başarıyla getirildi', 200);
        } catch (\Exception $e) {
            return ResponseHelper::exceptionResponse($e, 500, 'İstatistikler getirilemedi');
        }
    }

    public function getCategories(Request $request)
    {
        try {
            $categories = $this->adminService->getCategories();
            return ResponseHelper::successResponse($categories, 'Kategoriler başarıyla getirildi', 200);
        } catch (\Exception $e) {
            return ResponseHelper::exceptionResponse($e, 500, 'Kategoriler getirilemedi');
        }
    }

    public function createCategory(Request $request)
    {
        try {
            $data = $request->validate([
                'categoryName' => 'required|string|max:255|unique:categories,categoryName',
            ], [
                'categoryName.required' => 'Kategori adı gereklidir',
                'categoryName.string' => 'Kategori adı string olmalıdır',
                'categoryName.max' => 'Kategori adı en fazla 255 karakter olabilir',
                'categoryName.unique' => 'Bu kategori adı zaten kullanılıyor',
            ]);

            $result = $this->adminService->createCategory($data['categoryName']);
            return ResponseHelper::successResponse($result, 'Kategori başarıyla oluşturuldu', 201);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return ResponseHelper::errorResponse('Validasyon hatası', 422, $e->errors());
        } catch (\Exception $e) {
            return ResponseHelper::exceptionResponse($e, 500, 'Kategori oluşturulamadı');
        }
    }

    public function updateCategory(Request $request, string $categoryToken)
    {
        try {
            $data = $request->validate([
                'categoryName' => 'required|string|max:255|unique:categories,categoryName,' . $categoryToken . ',categoryToken',
            ], [
                'categoryName.required' => 'Kategori adı gereklidir',
                'categoryName.string' => 'Kategori adı string olmalıdır',
                'categoryName.max' => 'Kategori adı en fazla 255 karakter olabilir',
                'categoryName.unique' => 'Bu kategori adı zaten kullanılıyor',
            ]);

            $result = $this->adminService->updateCategory($categoryToken, $data['categoryName']);
            return ResponseHelper::successResponse($result, 'Kategori başarıyla güncellendi', 200);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return ResponseHelper::errorResponse('Validasyon hatası', 422, $e->errors());
        } catch (\Exception $e) {
            $statusCode = $e->getMessage() === 'Kategori bulunamadı' ? 404 : 500;
            return ResponseHelper::exceptionResponse($e, $statusCode, 'Kategori güncellenemedi');
        }
    }

    public function deleteCategory(Request $request, string $categoryToken)
    {
        try {
            $this->adminService->deleteCategory($categoryToken);
            return ResponseHelper::successResponse(null, 'Kategori başarıyla silindi', 200);
        } catch (\Exception $e) {
            $statusCode = $e->getMessage() === 'Kategori bulunamadı' ? 404 : 500;
            return ResponseHelper::exceptionResponse($e, $statusCode, 'Kategori silinemedi');
        }
    }

    public function deactivateCategory(Request $request, string $categoryToken)
    {
        try {
            $result = $this->adminService->deactivateCategory($categoryToken);
            return ResponseHelper::successResponse($result, 'Kategori başarıyla pasif yapıldı', 200);
        } catch (\Exception $e) {
            $statusCode = $e->getMessage() === 'Kategori bulunamadı' ? 404 : 500;
            return ResponseHelper::exceptionResponse($e, $statusCode, 'Kategori pasif yapılamadı');
        }
    }

    public function activateCategory(Request $request, string $categoryToken)
    {
        try {
            $result = $this->adminService->activateCategory($categoryToken);
            return ResponseHelper::successResponse($result, 'Kategori başarıyla aktif yapıldı', 200);
        } catch (\Exception $e) {
            $statusCode = $e->getMessage() === 'Kategori bulunamadı' ? 404 : 500;
            return ResponseHelper::exceptionResponse($e, $statusCode, 'Kategori aktif yapılamadı');
        }
    }

    public function updateBlog(Request $request, string $blogToken)
    {
        try {
            $data = $request->validate([
                'blogTitle' => 'nullable|string|max:255',
                'blogContent' => 'nullable|string',
                'blogImage' => 'nullable|file|mimes:jpeg,png,jpg,webp',
                'blogSlug' => 'nullable|string|max:255',
                'categories' => 'nullable|array|min:1',
            ], [
                'blogTitle.string' => 'Blog Başlığı string olmalıdır',
                'blogTitle.max' => 'Blog Başlığı 255 karakterden fazla olamaz',
                'blogContent.string' => 'Blog İçeriği string olmalıdır',
                'blogImage.file' => 'Blog Resmi file olmalıdır',
                'blogImage.mimes' => 'Blog Resmi jpeg, png, jpg, webp formatında olmalıdır',
                'blogSlug.string' => 'Blog Slug string olmalıdır',
                'blogSlug.max' => 'Blog Slug 255 karakterden fazla olamaz',
                'categories.array' => 'Kategoriler array olmalıdır',
                'categories.min' => 'En az 1 kategori seçilmelidir',
            ]);

            if ($request->hasFile('blogImage')) {
                $uploadResult = $this->fileHelper->uploadFile($request->file('blogImage'));
                $data['blogImage'] = $uploadResult['filename'];
            }

            $result = $this->adminService->updateBlog($blogToken, $data);
            
            return ResponseHelper::successResponse($result, 'Blog başarıyla güncellendi', 200);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return ResponseHelper::errorResponse('Validasyon hatası', 422, $e->errors());
        } catch (\Exception $e) {
            $statusCode = $e->getMessage() === 'Blog bulunamadı' ? 404 : 500;
            return ResponseHelper::exceptionResponse($e, $statusCode, 'Blog güncellenemedi');
        }
    }

    public function deleteBlog(Request $request, string $blogToken)
    {
        try {
            $this->adminService->deleteBlog($blogToken);
            return ResponseHelper::successResponse(null, 'Blog başarıyla silindi', 200);
        } catch (\Exception $e) {
            $statusCode = $e->getMessage() === 'Blog bulunamadı' ? 404 : 500;
            return ResponseHelper::exceptionResponse($e, $statusCode, 'Blog silinemedi');
        }
    }

    public function updateCommentStatus(Request $request, string $commentToken)
    {
        try {
            $data = $request->validate([
                'status' => 'required|integer|in:0,1',
            ], [
                'status.required' => 'Status gereklidir',
                'status.integer' => 'Status integer olmalıdır',
                'status.in' => 'Status 0 (pasif) veya 1 (aktif) olmalıdır',
            ]);

            $result = $this->adminService->updateCommentStatus($commentToken, $data['status']);
            return ResponseHelper::successResponse($result, 'Yorum durumu başarıyla güncellendi', 200);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return ResponseHelper::errorResponse('Validasyon hatası', 422, $e->errors());
        } catch (\Exception $e) {
            $statusCode = $e->getMessage() === 'Yorum bulunamadı' ? 404 : 500;
            return ResponseHelper::exceptionResponse($e, $statusCode, 'Yorum durumu güncellenemedi');
        }
    }

    public function deleteComment(Request $request, string $commentToken)
    {
        try {
            $this->adminService->deleteComment($commentToken);
            return ResponseHelper::successResponse(null, 'Yorum başarıyla silindi', 200);
        } catch (\Exception $e) {
            $statusCode = $e->getMessage() === 'Yorum bulunamadı' ? 404 : 500;
            return ResponseHelper::exceptionResponse($e, $statusCode, 'Yorum silinemedi');
        }
    }
}

