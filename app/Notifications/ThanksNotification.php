<?php

namespace App\Notifications;

use Illuminate\Mail\Mailable;
use Illuminate\Bus\Queueable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Contracts\Queue\ShouldQueue;

class ThanksNotification extends Mailable
{
    use Queueable, SerializesModels;

    public array $thanksData;

    /**
     * Create a new notification instance.
     */
    public function __construct(array $thanksData)
    {
        $this->thanksData = $thanksData;
    }

    /**
     * @return ThanksNotification
     */
    public function build(): ThanksNotification
    {
        return $this->markdown('emails.thanks')
            ->subject('Thank You for Contacting Us! ');
    }
}
