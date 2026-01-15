<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class ResetPasswordMail extends Mailable
{
    use Queueable, SerializesModels;

    public $temporaryPassword;
    public $otp;

    public function __construct($temporaryPassword, $otp)
    {
        $this->temporaryPassword = $temporaryPassword;
        $this->otp = $otp;
    }

    public function build()
    {
        return $this->subject('Reset Password - Sleepy Panda')
                    ->view('emails.reset-password');
    }
}