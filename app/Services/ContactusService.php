<?php

namespace App\Services;

use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use App\Notifications\ThanksNotification;
use App\Repositories\ContactusRepository;
use App\Notifications\ContactusNotification;

class ContactusService
{
    protected ContactusRepository $contactusRepository;

    /**
     * @param ContactusRepository $contactusRepository
     */
    public function __construct(ContactusRepository $contactusRepository)
    {
        $this->contactusRepository = $contactusRepository;
    }

    /**
     * @param array $data
     * @return mixed
     * @throws \Exception
     */
    public function processContactus(array $data): mixed
    {
        try {

            $contactus = true;
            if (config('database_mode.enabled')) {
                $contactus = $this->contactusRepository->create($data);
            }

            $this->sendContactusNotification($data);

            return $contactus;
        } catch (\Exception $error) {

            Log::error('Contactus processing failed: ' . $error->getMessage());
            throw $error;
        }
    }

    /**
     * @param array $data
     * @return void
     */
    private function sendContactusNotification(array $data): void
    {
        $recipient = config('mail.from.address');
        $cc = config('mail.cc.address');

        $thanksData = ['message'=>'Thank you for contacting Payvance! We’ve received your message and truly appreciate you taking the time to connect with us.'];

        Mail::to($recipient)->cc($cc)->send(new ContactusNotification($data));
        Mail::to([$data['email']])->send(new ThanksNotification($thanksData));
    }
}