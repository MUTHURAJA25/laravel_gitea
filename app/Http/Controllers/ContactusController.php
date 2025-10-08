<?php
namespace App\Http\Controllers;

use App\Services\ContactusService;
use App\Http\Requests\ContactRequest;

class ContactusController extends Controller
{
    protected ContactusService $contactusService;

    /**
     * @param ContactusService $contactusService
     */
    public function __construct(ContactusService $contactusService)
    {
        $this->contactusService = $contactusService;
    }

    /**
     * @param ContactRequest $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function store(ContactRequest $request): \Illuminate\Http\JsonResponse
    {
        try {
            $this->contactusService->processcontactus($request->validated());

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
