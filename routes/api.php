<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\BlogCommentController;
use App\Http\Controllers\NotificationController;
use Illuminate\Support\Facades\Route;

// Broadcasting auth endpoint - API route'larından önce
Route::post('/broadcasting/auth', [\App\Http\Controllers\BroadcastingController::class, 'authenticate'])
    ->name('broadcasting.auth');

Route::prefix('v1')->group(function () {

    Route::get('/blogs', [BlogController::class, 'getPublishedBlogs'])->name('blogs.published');
    Route::get('/blog/slug/{blogSlug}', [BlogController::class, 'getBlogBySlug'])->name('blog.getBySlug');

    Route::prefix('auth')->group(function () {
        Route::post('/login', [AuthController::class, 'login'])->name('auth.login');
        Route::post('/register', [AuthController::class, 'register'])->name('auth.register');
        Route::post('/send-verification-code', [AuthController::class, 'sendVerificationCode'])->name('auth.sendVerificationCode');
        Route::post('/verify-email', [AuthController::class, 'verifyEmail'])->name('auth.verifyEmail');
    });

    Route::middleware('auth:sanctum')->group(function () {
        Route::prefix('auth')->group(function () {
            Route::post('/logout', [AuthController::class, 'logout'])->name('auth.logout');
            Route::get('/me', [AuthController::class, 'me'])->name('auth.me');
            Route::put('/profile', [AuthController::class, 'updateProfile'])->name('auth.updateProfile');
            Route::post('/profile/picture', [AuthController::class, 'updateProfilePicture'])->name('auth.updateProfilePicture');
        });

        Route::prefix('blog')->group(function () {
            Route::post('/create', [BlogController::class, 'createBlog'])->name('blog.create');
            Route::get('/my-blogs', [BlogController::class, 'getMyBlogs'])->name('blog.myBlogs');
            Route::get('/categories', [BlogController::class, 'getCategories'])->name('blog.categories');
            Route::get('/{blogToken}', [BlogController::class, 'getBlog'])->name('blog.get');
            Route::put('/{blogToken}', [BlogController::class, 'updateBlog'])->name('blog.update');
            Route::post('/{blogToken}', [BlogController::class, 'updateBlog'])->name('blog.update.post');
            Route::delete('/{blogToken}', [BlogController::class, 'deleteBlog'])->name('blog.delete');
            Route::post('/{blogToken}/publish', [BlogController::class, 'publishBlog'])->name('blog.publish');
            Route::post('/{blogToken}/unpublish', [BlogController::class, 'unpublishBlog'])->name('blog.unpublish');
        });

        Route::prefix('blog-comments')->group(function () {
            Route::post('/{blogToken}', [BlogCommentController::class, 'createComment'])->name('blog.comment.create');
            Route::get('/{blogToken}', [BlogCommentController::class, 'getComments'])->name('blog.comment.get');
            Route::delete('/{commentToken}', [BlogCommentController::class, 'deleteComment'])->name('blog.comment.delete');
        });

        Route::prefix('notifications')->group(function () {
            Route::get('/', [NotificationController::class, 'getNotifications'])->name('notifications.get');
            Route::get('/unread-count', [NotificationController::class, 'getUnreadCount'])->name('notifications.unreadCount');
            Route::put('/{notificationToken}/read', [NotificationController::class, 'markAsRead'])->name('notifications.markAsRead');
            Route::delete('/{notificationToken}', [NotificationController::class, 'deleteNotification'])->name('notifications.delete');
        });

        Route::middleware('admin')->prefix('admin')->group(function () {
            Route::get('/dashboard/stats', [AdminController::class, 'getDashboardStats'])->name('admin.dashboard.stats');
            Route::get('/users', [AdminController::class, 'getUsers'])->name('admin.users');
            Route::delete('/users/{userToken}', [AdminController::class, 'deleteUser'])->name('admin.users.delete');
            Route::get('/writers', [AdminController::class, 'getWriters'])->name('admin.writers');
            Route::post('/writers/{userToken}/approve', [AdminController::class, 'approveWriter'])->name('admin.writers.approve');
            Route::post('/writers/{userToken}/deactivate', [AdminController::class, 'deactivateWriter'])->name('admin.writers.deactivate');
            Route::delete('/writers/{userToken}', [AdminController::class, 'deleteWriter'])->name('admin.writers.delete');
            Route::post('/writers/{userToken}/reject', [AdminController::class, 'rejectWriter'])->name('admin.writers.reject');
            Route::get('/blogs', [AdminController::class, 'getBlogs'])->name('admin.blogs');
            Route::get('/blogs/{blogToken}', [AdminController::class, 'getBlog'])->name('admin.blogs.get');
            Route::put('/blogs/{blogToken}', [AdminController::class, 'updateBlog'])->name('admin.blogs.update');
            Route::delete('/blogs/{blogToken}', [AdminController::class, 'deleteBlog'])->name('admin.blogs.delete');
            Route::put('/comments/{commentToken}/status', [AdminController::class, 'updateCommentStatus'])->name('admin.comments.updateStatus');
            Route::delete('/comments/{commentToken}', [AdminController::class, 'deleteComment'])->name('admin.comments.delete');
            Route::get('/categories', [AdminController::class, 'getCategories'])->name('admin.categories');
            Route::post('/categories', [AdminController::class, 'createCategory'])->name('admin.categories.create');
            Route::put('/categories/{categoryToken}', [AdminController::class, 'updateCategory'])->name('admin.categories.update');
            Route::delete('/categories/{categoryToken}', [AdminController::class, 'deleteCategory'])->name('admin.categories.delete');
            Route::post('/categories/{categoryToken}/deactivate', [AdminController::class, 'deactivateCategory'])->name('admin.categories.deactivate');
            Route::post('/categories/{categoryToken}/activate', [AdminController::class, 'activateCategory'])->name('admin.categories.activate');
        });
    });

});
