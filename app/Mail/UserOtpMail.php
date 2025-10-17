<?php

namespace App\Mail;

use App\Helpers\ApplicationHelper;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class UserOtpMail extends Mailable
{
    use Queueable, SerializesModels;

    public $data;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($data)
    {
        $this->data = $data;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->from(env("MAIL_FROM_ADDRESS", null))
            ->subject('OTP Code')
            ->view('mail.otp-mail')
            ->with(
                [
                    'company_name'    => ApplicationHelper::company_name(),
                    'color'           => ApplicationHelper::color(),
                    'company_phone'   => ApplicationHelper::phone_number(),
                    'company_address' => ApplicationHelper::address(),
                    'company_url'     => ApplicationHelper::url(),
                ]
            );
    }
}
