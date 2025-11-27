<?php

namespace App\Http\Controllers;

use App\Helpers\ResponseHelper;
use App\Helpers\NotificationHelper;
use App\Models\BlogComment;
use App\Mail\BlogCommentNotification;
use App\Events\CommentCreated;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class BlogCommentController extends Controller
{
    public function createComment(Request $request, string $blogToken)
    {
        try {
            $data = $request->validate([
                'commentContent' => 'required|string|max:1000',
            ], [
                'commentContent.required' => 'Yorum içeriği gereklidir',
                'commentContent.string' => 'Yorum içeriği string olmalıdır',
                'commentContent.max' => 'Yorum içeriği en fazla 1000 karakter olabilir',
            ]);

            $user = $request->user();
            $commenterToken = $user->userToken;

            $blog = \App\Models\Blog::where('blogToken', $blogToken)
                ->where('status', 1)
                ->first();

            if (!$blog) {
                return ResponseHelper::errorResponse('Blog bulunamadı', 404);
            }

            $adminRole = \App\Models\UserRole::where('roleName', 'Admin')->first();
            $isAdmin = $adminRole && $user->roleToken === $adminRole->roleToken;
            $commentStatus = $isAdmin ? 1 : 0;

            $comment = BlogComment::create([
                'commentToken' => Str::uuid(),
                'blogToken' => $blogToken,
                'commenterToken' => $commenterToken,
                'commentContent' => trim($data['commentContent']),
                'status' => $commentStatus,
            ]);

            $comment->load('commenter');
            
            $commenterName = $comment->commenter 
                ? $comment->commenter->name . ' ' . $comment->commenter->lastName 
                : 'Anonim Kullanıcı';
            
            try {
                $blog->load('writer');
                if ($blog->writer && $blog->writer->email) {
                    Mail::to($blog->writer->email)->send(
                        new BlogCommentNotification(
                            $blog->blogTitle,
                            $blog->blogSlug,
                            $commenterName,
                            $comment->commentContent
                        )
                    );
                }
            } catch (\Exception $e) {
                \Log::error('Yorum bildirim maili gönderilemedi: ' . $e->getMessage());
            }

            try {
                if ($blog->writer) {
                    event(new CommentCreated(
                        $blogToken,
                        $blog->blogTitle,
                        $blog->blogSlug,
                        $commenterName,
                        $comment->commentContent,
                        $comment->commentToken,
                        $blog->writerToken
                    ));
                }
            } catch (\Exception $e) {
                \Log::error('Yorum broadcast event gönderilemedi: ' . $e->getMessage());
            }

            try {
                if ($blog->writer) {
                    NotificationHelper::createNotification(
                        $blog->writerToken,
                        'Yeni Yorum',
                        $commenterName . ' "' . $blog->blogTitle . '" yazınıza yorum yaptı.',
                        'comment.created'
                    );
                }
            } catch (\Exception $e) {
                \Log::error('Yorum bildirimi oluşturulamadı: ' . $e->getMessage());
            }

            $message = $isAdmin 
                ? 'Yorum başarıyla eklendi' 
                : 'Yorumunuz başarıyla eklendi. Admin onayından sonra yayınlanacaktır.';

            return ResponseHelper::successResponse([
                'commentToken' => $comment->commentToken,
                'commentContent' => $comment->commentContent,
                'commenterName' => $comment->commenter ? $comment->commenter->name . ' ' . $comment->commenter->lastName : 'Anonim',
                'commenterEmail' => $comment->commenter ? $comment->commenter->email : null,
                'status' => $comment->status,
                'createdAt' => $comment->created_at,
            ], $message, 201);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return ResponseHelper::errorResponse('Validasyon hatası', 422, $e->errors());
        } catch (\Exception $e) {
            return ResponseHelper::exceptionResponse($e, 500, 'Yorum eklenemedi');
        }
    }

    public function getComments(Request $request, string $blogToken)
    {
        try {
            $blog = \App\Models\Blog::where('blogToken', $blogToken)
                ->where('status', 1)
                ->first();

            if (!$blog) {
                return ResponseHelper::errorResponse('Blog bulunamadı', 404);
            }

            $comments = BlogComment::where('blogToken', $blogToken)
                ->where('status', 1)
                ->with('commenter')
                ->orderBy('created_at', 'desc')
                ->get()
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

            return ResponseHelper::successResponse($comments, 'Yorumlar başarıyla getirildi', 200);
        } catch (\Exception $e) {
            return ResponseHelper::exceptionResponse($e, 500, 'Yorumlar getirilemedi');
        }
    }

    public function deleteComment(Request $request, string $commentToken)
    {
        try {
            $user = $request->user();
            $userToken = $user->userToken;

            $comment = BlogComment::where('commentToken', $commentToken)->first();

            if (!$comment) {
                return ResponseHelper::errorResponse('Yorum bulunamadı', 404);
            }

            $adminRole = \App\Models\UserRole::where('roleName', 'Admin')->first();
            $isAdmin = $adminRole && $user->roleToken === $adminRole->roleToken;

            $isCommentOwner = $comment->commenterToken === $userToken;

            if (!$isAdmin && !$isCommentOwner) {
                return ResponseHelper::errorResponse('Bu yorumu silmek için yetkiniz yok', 403);
            }

            $comment->status = 2;
            $comment->save();
            $comment->delete();

            return ResponseHelper::successResponse(null, 'Yorum başarıyla silindi', 200);
        } catch (\Exception $e) {
            return ResponseHelper::exceptionResponse($e, 500, 'Yorum silinemedi');
        }
    }
}

