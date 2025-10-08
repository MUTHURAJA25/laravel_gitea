<?php

namespace App\Http\Controllers;

use App\Services\EnquiryService;
use App\Http\Requests\EnquiryRequest;

class EnquiryController extends Controller
{
    protected EnquiryService $enquiryService;

    /**
     * @param EnquiryService $enquiryService
     */
    public function __construct(EnquiryService $enquiryService)
    {
        $this->enquiryService = $enquiryService;
    }

    /**
     * @param EnquiryRequest $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function store(EnquiryRequest $request): \Illuminate\Http\JsonResponse
    {
        try {
            $this->enquiryService->processEnquiry($request->validated());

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
