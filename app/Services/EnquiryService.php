<?php

namespace App\Services;

use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use App\Repositories\EnquiryRepository;
use App\Notifications\ThanksNotification;
use App\Notifications\EnquiryNotification;

class EnquiryService
{
    protected EnquiryRepository $enquiryRepository;

    /**
     * @param EnquiryRepository $enquiryRepository
     */
    public function __construct(EnquiryRepository $enquiryRepository)
    {
        $this->enquiryRepository = $enquiryRepository;
    }

    /**
     * @param array $data
     * @return mixed
     * @throws \Exception
     */
    public function processEnquiry(array $data): mixed
    {
        try {

            $enquiry = true;
            if (config('database_mode.enabled')) {
                $enquiry = $this->enquiryRepository->create($data);
            }

            $this->sendEnquiryNotification($data);

            return $enquiry;
        } catch (\Exception $error) {

            Log::error('Enquiry processing failed: ' . $error->getMessage());
            throw $error;
        }
    }

    /**
     * @param array $data
     * @return void
     */
    private function sendEnquiryNotification(array $data): void
    {
        $recipient = config('mail.from.address');
        $cc = config('mail.cc.address');

        $thanksData = ['message' => 'Your message has been received. We\'ll get back to you shortly'];

        Mail::to([$recipient])->cc($cc)->send(new EnquiryNotification($data));
        Mail::to([$data['email']])->send(new ThanksNotification($thanksData));
    }
}