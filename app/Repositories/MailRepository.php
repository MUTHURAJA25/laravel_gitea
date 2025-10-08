<?php 

namespace App\Repositories;

use App\Notifications\ContactusNotification;
use App\Notifications\NewsletterNotification;
use Illuminate\Support\Facades\Mail;


class MailRepository 
{
    public function contactus(array $details, string $to)
    {
        Mail::to($to)->send(new ContactusNotification($details));
    }

    public function newsletteer(array $details, string $to)
    {
        Mail::to($to)->send(new NewsletterNotification($details));
    }

}
