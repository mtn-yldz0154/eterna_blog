<?php

namespace App\Http\Controllers;

use App\DDD\Application\BlogService;
use App\DDD\Application\AdminService;
use App\Helpers\FileHelper;
use App\Helpers\ResponseHelper;
use Illuminate\Http\Request;

class BlogController extends Controller
{
    private $blogService;
    private $adminService;
    private $fileHelper;

    public function __construct(BlogService $blogService, AdminService $adminService, FileHelper $fileHelper)
    {
        $this->blogService = $blogService;
        $this->adminService = $adminService;
        $this->fileHelper = $fileHelper;
    }

    public function createBlog(Request $request)
    {
        try {
            $data = $request->validate([
                'blogTitle' => 'required|string|max:255',
                'blogContent' => 'required|string',
                'blogImage' => 'required|file|mimes:jpeg,png,jpg,webp',
                'blogSlug' => 'required|string|max:255',
                'categories' => 'required|array|min:1',
            ], [
                'writerToken.required' => 'Kullanıcı Tokeni gereklidir',
                'writerToken.string' => 'Kullanıcı Tokeni string olmalıdır',
                'writerToken.max' => 'Kullanıcı Tokeni 255 karakterden fazla olamaz',
                'blogTitle.required' => 'Blog Başlığı gereklidir',
                'blogTitle.string' => 'Blog Başlığı string olmalıdır',
                'blogTitle.max' => 'Blog Başlığı 255 karakterden fazla olamaz',
                'blogContent.required' => 'Blog İçeriği gereklidir',
                'blogContent.string' => 'Blog İçeriği string olmalıdır',
                'blogImage.required' => 'Blog Resmi gereklidir',
                'blogImage.file' => 'Blog Resmi file olmalıdır',
                'blogImage.mimes' => 'Blog Resmi jpeg, png, jpg, webp formatında olmalıdır',
                'blogSlug.required' => 'Blog Slug gereklidir',
                'blogSlug.string' => 'Blog Slug string olmalıdır',
                'blogSlug.max' => 'Blog Slug 255 karakterden fazla olamaz',
                'categories.required' => 'Kategoriler gereklidir',
                'categories.array' => 'Kategoriler array olmalıdır',
            ]);

            $data['writerToken'] = $request->user()->userToken;

            $uploadResult = $this->fileHelper->uploadFile($data['blogImage']);
            $data['blogImage'] = $uploadResult['filename'];

            $blog = $this->blogService->createBlog($data);
            
            return ResponseHelper::successResponse($blog->toArray(), 'Blog başarıyla oluşturuldu', 200);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return ResponseHelper::errorResponse('Validasyon hatası', 422, $e->errors());
        } catch (\Exception $e) {
            return ResponseHelper::exceptionResponse($e, 400, 'Blog oluşturulamadı');
        }
    }

    public function getMyBlogs(Request $request)
    {
        try {
            $writerToken = $request->user()->userToken;
            $blogs = $this->blogService->getBlogsByWriter($writerToken);
            return ResponseHelper::successResponse($blogs, 'Bloglar başarıyla getirildi', 200);
        } catch (\Exception $e) {
            return ResponseHelper::exceptionResponse($e, 500, 'Bloglar getirilemedi');
        }
    }

    public function getBlog(Request $request, string $blogToken)
    {
        try {
            $blog = $this->blogService->getBlogByToken($blogToken);
            return ResponseHelper::successResponse($blog->toArray(), 'Blog başarıyla getirildi', 200);
        } catch (\Exception $e) {
            $statusCode = $e->getMessage() === 'Blog bulunamadı' ? 404 : 500;
            return ResponseHelper::exceptionResponse($e, $statusCode, 'Blog getirilemedi');
        }
    }

    public function updateBlog(Request $request, string $blogToken)
    {
        try {
            $allData = $request->all();
            
            $blogTitle = isset($allData['blogTitle']) ? trim($allData['blogTitle']) : '';
            $blogContent = isset($allData['blogContent']) ? trim($allData['blogContent']) : '';
            $blogSlug = isset($allData['blogSlug']) ? trim($allData['blogSlug']) : '';
            
            $categories = [];
            if (isset($allData['categories']) && is_array($allData['categories'])) {
                $categories = array_values(array_filter($allData['categories'], function($cat) {
                    return !empty($cat) && $cat !== '';
                }));
            } else {
                foreach ($allData as $key => $value) {
                    if (strpos($key, 'categories') === 0 || preg_match('/^categories\[/', $key)) {
                        if (!empty($value) && $value !== '') {
                            $categories[] = $value;
                        }
                    }
                }
            }
            
            \Log::info('UpdateBlog - Gelen Veriler:', [
                'blogTitle' => $blogTitle,
                'blogContent_length' => strlen($blogContent),
                'blogSlug' => $blogSlug,
                'categories_count' => count($categories),
                'categories' => $categories,
                'all_data_keys' => array_keys($allData),
                'request_method' => $request->method(),
            ]);

            if (empty($blogTitle)) {
                return ResponseHelper::errorResponse('Blog Başlığı gereklidir', 422, [
                    'received_data' => [
                        'blogTitle' => $request->input('blogTitle'),
                        'all' => $request->all(),
                    ]
                ]);
            }
            if (empty($blogContent)) {
                return ResponseHelper::errorResponse('Blog İçeriği gereklidir', 422);
            }
            if (empty($blogSlug)) {
                return ResponseHelper::errorResponse('Blog Slug gereklidir', 422);
            }
            if (empty($categories) || count($categories) === 0) {
                return ResponseHelper::errorResponse('En az 1 kategori seçilmelidir', 422);
            }

            if ($request->hasFile('blogImage')) {
                $request->validate([
                    'blogImage' => 'file|mimes:jpeg,png,jpg,webp',
                ], [
                    'blogImage.file' => 'Blog Resmi file olmalıdır',
                    'blogImage.mimes' => 'Blog Resmi jpeg, png, jpg, webp formatında olmalıdır',
                ]);
            }

            $data = [
                'blogTitle' => trim($blogTitle),
                'blogContent' => trim($blogContent),
                'blogSlug' => trim($blogSlug),
                'categories' => array_values(array_filter($categories, function($cat) {
                    return !empty($cat) && $cat !== '';
                })),
            ];

            $writerToken = $request->user()->userToken;

            if ($request->hasFile('blogImage')) {
                $uploadResult = $this->fileHelper->uploadFile($request->file('blogImage'));
                $data['blogImage'] = $uploadResult['filename'];
            }

            $blog = $this->blogService->updateBlog($blogToken, $writerToken, $data);
            
            return ResponseHelper::successResponse($blog->toArray(), 'Blog başarıyla güncellendi', 200);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return ResponseHelper::errorResponse('Validasyon hatası', 422, $e->errors());
        } catch (\Exception $e) {
            $statusCode = $e->getMessage() === 'Blog bulunamadı' || $e->getMessage() === 'Bu blog size ait değil' ? 404 : 500;
            return ResponseHelper::exceptionResponse($e, $statusCode, 'Blog güncellenemedi');
        }
    }

    public function deleteBlog(Request $request, string $blogToken)
    {
        try {
            $writerToken = $request->user()->userToken;
            $this->blogService->deleteBlog($blogToken, $writerToken);
            return ResponseHelper::successResponse(null, 'Blog başarıyla silindi', 200);
        } catch (\Exception $e) {
            $statusCode = $e->getMessage() === 'Blog bulunamadı' || $e->getMessage() === 'Bu blog size ait değil' ? 404 : 500;
            return ResponseHelper::exceptionResponse($e, $statusCode, 'Blog silinemedi');
        }
    }

    public function publishBlog(Request $request, string $blogToken)
    {
        try {
            $writerToken = $request->user()->userToken;
            $blog = $this->blogService->publishBlog($blogToken, $writerToken);
            return ResponseHelper::successResponse($blog->toArray(), 'Blog başarıyla yayınlandı', 200);
        } catch (\Exception $e) {
            $statusCode = $e->getMessage() === 'Blog bulunamadı' || $e->getMessage() === 'Bu blog size ait değil' ? 404 : 500;
            return ResponseHelper::exceptionResponse($e, $statusCode, 'Blog yayınlanamadı');
        }
    }

    public function unpublishBlog(Request $request, string $blogToken)
    {
        try {
            $writerToken = $request->user()->userToken;
            $blog = $this->blogService->unpublishBlog($blogToken, $writerToken);
            return ResponseHelper::successResponse($blog->toArray(), 'Blog başarıyla taslağa alındı', 200);
        } catch (\Exception $e) {
            $statusCode = $e->getMessage() === 'Blog bulunamadı' || $e->getMessage() === 'Bu blog size ait değil' ? 404 : 500;
            return ResponseHelper::exceptionResponse($e, $statusCode, 'Blog taslağa alınamadı');
        }
    }

    public function getPublishedBlogs(Request $request)
    {
        try {
            $blogs = $this->blogService->getPublishedBlogs();
            return ResponseHelper::successResponse($blogs, 'Bloglar başarıyla getirildi', 200);
        } catch (\Exception $e) {
            return ResponseHelper::exceptionResponse($e, 500, 'Bloglar getirilemedi');
        }
    }

    public function getCategories(Request $request)
    {
        try {
            $categories = $this->adminService->getCategories();
            $activeCategories = array_filter($categories, function($cat) {
                return $cat['status'] === 1 && $cat['deleted_at'] === null;
            });
            return ResponseHelper::successResponse(array_values($activeCategories), 'Kategoriler başarıyla getirildi', 200);
        } catch (\Exception $e) {
            return ResponseHelper::exceptionResponse($e, 500, 'Kategoriler getirilemedi');
        }
    }

    public function getBlogBySlug(Request $request, string $blogSlug)
    {
        try {
            $blog = $this->blogService->getBlogBySlug($blogSlug);
            
            $blogModel = \App\Models\Blog::where('blogSlug', $blogSlug)
                ->where('status', 1)
                ->with(['writer', 'blogCategories.category', 'blogComments.commenter' => function($query) {
                    $query->where('status', 1);
                }])
                ->first();
            
            if (!$blogModel) {
                return ResponseHelper::errorResponse('Blog bulunamadı', 404);
            }
            
            $blogData = $blog->toArray();
            $blogData['title'] = $blogData['blogTitle'];
            $blogData['content'] = $blogData['blogContent'];
            $blogData['slug'] = $blogData['blogSlug'];
            $blogData['writerName'] = $blogModel->writer ? $blogModel->writer->name . ' ' . $blogModel->writer->lastName : null;
            $blogData['writerEmail'] = $blogModel->writer ? $blogModel->writer->email : null;
            $blogData['image'] = $blogModel->blogImage ? '/storage/' . $blogModel->blogImage : null;
            $blogData['publishedAt'] = $blogModel->blogPublishedAt;
            $blogData['categories'] = $blogModel->blogCategories
                ->where('status', 1)
                ->map(function($bc) {
                    return $bc->category ? $bc->category->categoryName : null;
                })
                ->filter()
                ->values()
                ->toArray();
            $blogData['comments'] = $blogModel->blogComments
                ->where('status', 1)
                ->map(function($comment) {
                    return [
                        'commentToken' => $comment->commentToken,
                        'commentContent' => $comment->commentContent,
                        'commenterName' => $comment->commenter ? $comment->commenter->name . ' ' . $comment->commenter->lastName : 'Anonim',
                        'commenterEmail' => $comment->commenter ? $comment->commenter->email : null,
                        'createdAt' => $comment->created_at,
                    ];
                })
                ->values()
                ->toArray();
            
            return ResponseHelper::successResponse($blogData, 'Blog başarıyla getirildi', 200);
        } catch (\Exception $e) {
            $statusCode = $e->getMessage() === 'Blog bulunamadı' ? 404 : 500;
            return ResponseHelper::exceptionResponse($e, $statusCode, 'Blog getirilemedi');
        }
    }
}
