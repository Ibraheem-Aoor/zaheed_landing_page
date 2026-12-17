<?php

namespace App\Http\Controllers;

use App\Models\Bank;
use App\Http\Requests\Partner\ApplyPartnerRequest;
use App\Http\Requests\Partner\CheckStepRequest;
use App\Models\Category;
use App\Models\City;
use App\Models\PartnerApplication;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Throwable;

class PartnerController extends Controller
{
    public function create()
    {
        $data['categories'] =   Category::query()->whereNull('parent_id')->orWhere('parent_id' , 0)->get();
        $data['city'] =   City::query()->find(37444);
        $data['banks'] = Bank::all();
        return view('partner.create' , $data);
    }


    /**
     * Simplee Action to check partner form steps
     */
    public function applyAsSeller(ApplyPartnerRequest $request)
    {
        $files = [];
        try {
            $files = $this->uploadFiles($request);
            // only validated fields: never mass-assign raw request input
            $data = array_merge($request->safe()->except(ApplyPartnerRequest::FILE_FIELDS), $files);
            PartnerApplication::query()->create($data);
            $response = generateResponse(status: true, redirect: route('home'));
        } catch (Throwable $e) {
            Log::error('Partner application failed', [
                'exception' => $e,
                'ip' => $request->ip(),
            ]);
            // don't leave orphan uploads behind when the application wasn't saved
            Storage::disk('public')->delete(array_values($files));
            $response = generateResponse(status: false);
        }
        return response()->json($response);
    }


    /**
     * Store the validated upload fields only (any other file in the request is ignored).
     * Returns [field => "partner_applications/<random>.<ext>"], the format the admin links rely on.
     */
    protected function uploadFiles(ApplyPartnerRequest $request): array
    {
        $files = [];
        foreach (ApplyPartnerRequest::FILE_FIELDS as $field) {
            $file = $request->file($field);
            if ($file instanceof UploadedFile && $file->isValid()) {
                $files[$field] = saveImage('partner_applications', $file);
            }
        }
        return $files;
    }
}
