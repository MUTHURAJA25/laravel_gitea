<?php

namespace App\Services;

use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use App\Notifications\ThanksNotification;
use App\Repositories\NewsletterRepository;
use App\Notifications\NewsletterNotification;

class NewsletterService
{
    protected NewsletterRepository $newsletterRepository;

    /**
     * @param NewsletterRepository $newsletterRepository
     */
    public function __construct(NewsletterRepository $newsletterRepository)
    {
        $this->newsletterRepository = $newsletterRepository;
    }

    /**
     * @param array $data
     * @return mixed
     * @throws \Exception
     */
    public function processNewsletter(array $data): mixed
    {
        try {

            $newsletter = true;
            if (config('database_mode.enabled')) {
                $newsletter = $this->newsletterRepository->create($data);
            }

            $this->sendNewsletterNotification($data);

            return $newsletter;
        } catch (\Exception $error) {

            Log::error('Newsletter processing failed: ' . $error->getMessage());
            throw $error;
        }
    }

    /**
     * @param array $data
     * @return void
     */
    private function sendNewsletterNotification(array $data): void
    {
        $recipient = config('mail.from.address');
        $cc = config('mail.cc.address');

        $thanksData = ['message'=>'Thank you so much for subscribing to Newsletter'];

        Mail::to($recipient)->cc($cc)->send(new NewsletterNotification($data));
        Mail::to([$data['email']])->send(new ThanksNotification($thanksData));
    }
}