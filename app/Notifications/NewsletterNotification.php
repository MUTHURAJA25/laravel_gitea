<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class NewsletterNotification extends Mailable
{
    use Queueable, SerializesModels;

    public array $newsletterData;

    /**
     * @param array $newsletterData
     */
    public function __construct(array $newsletterData)
    {
        $this->newsletterData = $newsletterData;
    }

    /**
     * @return NewsletterNotification
     */
    public function build(): NewsletterNotification
    {
        return $this->markdown('emails.newsletter')
            ->subject('New Newsletter Subscription Received');
    }
}