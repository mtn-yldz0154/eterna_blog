<?php

namespace App\Console\Commands;

use App\Models\Blog;
use App\DDD\Domain\IBlogRepository;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class DeleteInactiveBlogs extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'blogs:delete-inactive';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = '1 hafta boyunca hiç yorum almamış blogları otomatik olarak siler';

    private $blogRepository;

    public function __construct(IBlogRepository $blogRepository)
    {
        parent::__construct();
        $this->blogRepository = $blogRepository;
    }

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Aktif olmayan bloglar kontrol ediliyor...');

        // 7 gün öncesini hesapla
        $sevenDaysAgo = Carbon::now()->subDays(7);

        $inactiveBlogs = Blog::where('status', 1) 
            ->where('blogPublishedAt', '<=', $sevenDaysAgo) 
            ->whereDoesntHave('blogComments', function ($query) {
                $query->whereNull('deleted_at');
            })
            ->get();

        $deletedCount = 0;
        $errors = [];

        foreach ($inactiveBlogs as $blog) {
            try {
                $this->blogRepository->deleteBlog($blog->blogToken);
                
                $deletedCount++;
                $this->line("Blog silindi: {$blog->blogTitle} (Token: {$blog->blogToken})");
                
                Log::info('Aktif olmayan blog silindi (Cron Job)', [
                    'blogToken' => $blog->blogToken,
                    'blogTitle' => $blog->blogTitle,
                    'writerToken' => $blog->writerToken,
                    'publishedAt' => $blog->blogPublishedAt,
                ]);
            } catch (\Exception $e) {
                $errors[] = [
                    'blogToken' => $blog->blogToken,
                    'error' => $e->getMessage(),
                ];
                
                Log::error('Aktif olmayan blog silinirken hata oluştu', [
                    'blogToken' => $blog->blogToken,
                    'error' => $e->getMessage(),
                    'trace' => $e->getTraceAsString(),
                ]);
            }
        }

        if ($deletedCount > 0) {
            $this->info("Toplam {$deletedCount} blog silindi.");
        } else {
            $this->info('Silinecek aktif olmayan blog bulunamadı.');
        }

        if (count($errors) > 0) {
            $this->error('Bazı bloglar silinirken hata oluştu:');
            foreach ($errors as $error) {
                $this->error("  - Blog Token: {$error['blogToken']}, Hata: {$error['error']}");
            }
        }

        return Command::SUCCESS;
    }
}

