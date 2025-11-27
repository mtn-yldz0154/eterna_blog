<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class OTPVerification extends Mailable
{
    use Queueable, SerializesModels;

    public $otp;

    /**
     * Create a new message instance.
     *
     * @param string $otp
     */
    public function __construct($otp)
    {
        $this->otp = $otp;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->subject('Email Doğrulama Kodu - EternaBlogs')
        ->html("
            <div style=\"font-family: Arial, sans-serif; background-color: #f9f9f9; padding: 20px; text-align: center;\">
                <div style=\"background-color: #ffffff; max-width: 600px; margin: auto; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); overflow: hidden;\">
                    <div style=\"background-color: #4F46E5; color: #ffffff; padding: 20px;\">
                        <h1 style=\"margin: 0; font-size: 24px;\">Email Doğrulama Kodu</h1>
                    </div>
                    <div style=\"padding: 20px; text-align: left;\">
                        <p style=\"font-size: 16px; color: #333333; margin: 0 0 10px 0;\">Merhaba,</p>
                        <p style=\"font-size: 16px; color: #333333; margin: 0 0 10px 0;\">Doğrulama kodunuz:</p>
                        <div style=\"text-align: center; margin: 20px 0;\">
                            <span style=\"font-size: 32px; color: #4F46E5; font-weight: bold; letter-spacing: 5px;\">{$this->otp}</span>
                        </div>
                        <p style=\"font-size: 16px; color: #333333; margin: 0 0 10px 0;\">Bu kodu doğrulama sayfasına girerek hesabınızı doğrulayabilirsiniz. Bu kodu siz talep etmediyseniz, bu e-postayı görmezden gelebilirsiniz.</p>
                        <p style=\"font-size: 14px; color: #666666; margin: 10px 0 0 0;\"><strong>Not:</strong> Bu kod 15 dakika süreyle geçerlidir.</p>
                    </div>
                    <div style=\"background-color: #f1f1f1; padding: 10px; text-align: center;\">
                        <p style=\"font-size: 12px; color: #888888; margin: 0;\">EternaBlogs ekibi</p>
                    </div>
                </div>
            </div>
        ");
    
    }
}
