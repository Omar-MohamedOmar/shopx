<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Http\Requests\Frontend\StoreKycRequest;
use App\Models\Kyc;
use App\Services\AlertService;
use App\Traits\FileUploadTrait;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class KycController extends Controller
{
    use FileUploadTrait;

    public function index(): View | RedirectResponse
    {
        $status = auth('web')->user()->kyc?->status;

        if (in_array($status, ['approved', 'pending'])) {
            return redirect()->route('vendor.dashboard');
        }

        return view('frontend.pages.kyc');
    }

    public function store(StoreKycRequest $request): RedirectResponse
    {

        $kyc = Kyc::where('user_id', auth('web')->id())->first();

        if (!$kyc) {
            $filePath = $this->uploadPrivateFile($request->file('document_scan_copy'));

            Kyc::create([
                'user_id' => auth('web')->id(),
                'status' => 'pending',
                'full_name' => $request->full_name,
                'date_of_birth' => $request->date_of_birth,
                'gender' => $request->gender,
                'full_address' => $request->full_address,
                'document_type' => $request->document_type,
                'document_scan_copy' => $filePath
            ]);
        }

        AlertService::created(null, 'Your Kyc has been submitted successfully! Please wait for admin approval.');

        return redirect()->route('vendor.dashboard');
    }
}
