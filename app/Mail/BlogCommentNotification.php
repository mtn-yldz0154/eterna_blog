<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class BlogCommentNotification extends Mailable
{
    use Queueable, SerializesModels;

    public $blogTitle;
    public $blogSlug;
    public $commenterName;
    public $commentContent;
    public $blogUrl;

    /**
     * Create a new message instance.
     *
     * @param string $blogTitle
     * @param string $blogSlug
     * @param string $commenterName
     * @param string $commentContent
     */
    public function __construct($blogTitle, $blogSlug, $commenterName, $commentContent)
    {
        $this->blogTitle = $blogTitle;
        $this->blogSlug = $blogSlug;
        $this->commenterName = $commenterName;
        $this->commentContent = $commentContent;
        $this->blogUrl = env('APP_URL', 'http://localhost') . '/blog/' . $blogSlug;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        $blogTitle = htmlspecialchars($this->blogTitle, ENT_QUOTES, 'UTF-8');
        $commenterName = htmlspecialchars($this->commenterName, ENT_QUOTES, 'UTF-8');
        $commentContent = nl2br(htmlspecialchars($this->commentContent, ENT_QUOTES, 'UTF-8'));
        $blogUrl = htmlspecialchars($this->blogUrl, ENT_QUOTES, 'UTF-8');

        return $this->subject('Blog Yazınıza Yeni Bir Yorum Yapıldı - EternaBlogs')
            ->html("
                <div style=\"font-family: Arial, sans-serif; background-color: #f9f9f9; padding: 20px; text-align: center;\">
                    <div style=\"background-color: #ffffff; max-width: 600px; margin: auto; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); overflow: hidden;\">
                        <div style=\"background-color: #4F46E5; color: #ffffff; padding: 20px;\">
                            <h1 style=\"margin: 0; font-size: 24px;\">Yeni Yorum Bildirimi</h1>
                        </div>
                        <div style=\"padding: 30px; text-align: left;\">
                            <p style=\"font-size: 16px; color: #333333; margin: 0 0 20px 0;\">Merhaba,</p>
                            <p style=\"font-size: 16px; color: #333333; margin: 0 0 20px 0;\">
                                <strong>{$commenterName}</strong> adlı kullanıcı, <strong>\"{$blogTitle}\"</strong> başlıklı blog yazınıza yeni bir yorum yaptı.
                            </p>
                            
                            <div style=\"background-color: #f5f5f5; border-left: 4px solid #4F46E5; padding: 15px; margin: 20px 0; border-radius: 4px;\">
                                <p style=\"font-size: 14px; color: #666666; margin: 0 0 10px 0; font-weight: bold;\">Yorum:</p>
                                <p style=\"font-size: 15px; color: #333333; margin: 0; line-height: 1.6;\">{$commentContent}</p>
                            </div>
                            
                            <div style=\"text-align: center; margin: 30px 0;\">
                                <a href=\"{$blogUrl}\" style=\"display: inline-block; background-color: #4F46E5; color: #ffffff; padding: 12px 30px; text-decoration: none; border-radius: 6px; font-weight: bold; font-size: 16px;\">
                                    Blog Yazısını Görüntüle
                                </a>
                            </div>
                            
                            <p style=\"font-size: 14px; color: #666666; margin: 20px 0 0 0;\">
                                Bu e-postayı yorum yapıldığında otomatik olarak aldınız. Yorumları yönetmek için blog yazınızı ziyaret edebilirsiniz.
                            </p>
                        </div>
                        <div style=\"background-color: #f1f1f1; padding: 15px; text-align: center; border-top: 1px solid #e0e0e0;\">
                            <p style=\"font-size: 12px; color: #888888; margin: 0 0 5px 0;\">EternaBlogs - Blog Yazarları Platformu</p>
                            <p style=\"font-size: 11px; color: #aaaaaa; margin: 0;\">
                                Bu e-postayı almak istemiyorsanız, hesap ayarlarınızdan bildirim tercihlerinizi değiştirebilirsiniz.
                            </p>
                        </div>
                    </div>
                </div>
            ");
    }
}

