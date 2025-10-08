<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class EnquiryNotification extends Mailable
{
    use Queueable, SerializesModels;

    public array $enquiryData;

    /**
     * @param array $enquiryData
     */
    public function __construct(array $enquiryData)
    {
        $this->enquiryData = $enquiryData;
    }

    /**
     * @return EnquiryNotification
     */
    public function build(): EnquiryNotification
    {
        return $this->markdown('emails.enquiry')
            ->subject('New Demo Booking Received');
    }
}