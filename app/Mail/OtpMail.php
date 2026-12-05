<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use Exception;

class OtpMail extends Mailable
{
    use Queueable, SerializesModels;

    protected $data;

    public $otp;
    public $adminName;

    public function __construct($otp, $adminName)
    {
        $this->otp = $otp;
        $this->adminName = $adminName;
    }

    public function build()
    {
        return $this->subject('Your OTP for Login')
                    ->view('emails.otp') // Create this view for OTP email template
                    ->with([
                        'otp' => $this->otp,
                        'adminName' => $this->adminName,
                    ]);
    }
    public function send($notifiable)
    {
        try {
            return parent::send($notifiable);
        } catch (Exception $e) {
            return 'Email could not be sent. Error: ' . $e->getMessage();
        }
    }
}