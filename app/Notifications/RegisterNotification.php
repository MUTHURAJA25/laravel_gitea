<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class RegisterNotification extends Mailable
{
    use Queueable, SerializesModels;

    public array $registerData;

    /**
     * @param array $registerData
     */
    public function __construct(array $registerData)
    {
        $this->registerData = $registerData;
    }

    /**
     * @return RegisterNotification
     */
    public function build(): RegisterNotification
    {
        return $this->markdown('emails.register')
            ->subject('New User Registration Received');
    }
}