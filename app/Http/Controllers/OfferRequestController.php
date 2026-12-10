<?php

namespace App\Http\Controllers;

use App\Http\Requests\OfferRequestRequest;
use App\Models\OfferRequest;
use Illuminate\Http\JsonResponse;

class OfferRequestController extends Controller
{
    public function store(OfferRequestRequest $request): JsonResponse
    {
        // Honeypot: real visitors never see or fill this field, bots usually do.
        // Answer as if it worked so bots get no signal, but save nothing.
        if ($request->filled('website')) {
            return $this->success();
        }

        OfferRequest::query()->create([
            ...$request->safe()->only(['product_name', 'details', 'links', 'name', 'phone', 'email']),
            'locale' => app()->getLocale(),
            'ip_address' => $request->ip(),
        ]);

        return $this->success();
    }

    private function success(): JsonResponse
    {
        return response()->json([
            'status' => true,
            'message' => __('general.offer_request.success_title'),
        ]);
    }
}
