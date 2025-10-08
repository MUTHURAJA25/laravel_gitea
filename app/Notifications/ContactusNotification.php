<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class ContactusNotification extends Mailable
{
    use Queueable, SerializesModels;

    public array $contactusData;

    /**
     * @param array $contactusData
     */
    public function __construct(array $contactusData)
    {
        $this->contactusData = $contactusData;
    }

    /**
     * @return ContactusNotification
     */
    public function build(): ContactusNotification
    {
        return $this->markdown('emails.contact')
            ->subject('New Contact Form Submission Received');
    }
}