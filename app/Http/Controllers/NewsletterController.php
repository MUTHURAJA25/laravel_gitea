<?php

namespace App\Http\Controllers;

use App\Services\NewsletterService;
use App\Http\Requests\NewsletterRequest;

class NewsletterController extends Controller
{
    protected NewsletterService $newsletterService;

    /**
     * @param NewsletterService $newsletterService
     */
    public function __construct(NewsletterService $newsletterService)
    {
        $this->newsletterService = $newsletterService;
    }

    /**
     * @param NewsletterRequest $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function store(NewsletterRequest $request): \Illuminate\Http\JsonResponse
    {
        try {
            $this->newsletterService->processNewsletter($request->validated());

            return response()->json([
                'status' => 'success',
                'message' => 'Form submitted successfully!'
            ]);
        } catch (\Exception $error) {

            return response()->json([
                'status' => 'error',
                'errors' => $error->getMessage()
            ], 422);
        }
    }
}
