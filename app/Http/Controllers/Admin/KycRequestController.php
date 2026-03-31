<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kyc;
use App\Services\AlertService;
use App\Services\MailService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class KycRequestController extends Controller implements HasMiddleware
{
    public static function Middleware() : array
    {
        return [
            new Middleware('permission:KYC Management')
        ];
    }

    public function index(): View
    {
        $kycRequests = Kyc::paginate(25);
        return view('admin.kyc.index', compact('kycRequests'));
    }

    public function pending(): View
    {
        $pendingKycRequests = Kyc::whereStatus('pending')->paginate(25);
        return view('admin.kyc.pending', compact('pendingKycRequests'));
    }

    public function rejected(): View
    {
        $rejectedKycRequests = Kyc::whereStatus('rejected')->paginate(25);
        return view('admin.kyc.rejected', compact('rejectedKycRequests'));
    }

    public function approved(): View
    {
        $approvedKycRequests = Kyc::whereStatus('approved')->paginate(25);
        return view('admin.kyc.approved', compact('approvedKycRequests'));
    }

    public function show(Kyc $kyc_request): View
    {
        return view('admin.kyc.show', compact('kyc_request'));
    }

    public function download(Kyc $kyc_request): StreamedResponse
    {
        return Storage::disk('local')->download($kyc_request->document_scan_copy);
    }

    public function update(Kyc $kyc_request, Request $request): RedirectResponse
    {
        $kyc_request->update([
            'status' => $request->status
        ]);

        if ($kyc_request->status === 'approved') {
            MailService::send(
                to: $kyc_request->user->email,
                subject: 'KYC application has been approved',
                body: 'Congratulations! Your KYC application has been approved.'
            );
        } elseif ($kyc_request->status === 'rejected') {
            MailService::send(
                to: $kyc_request->user->email,
                subject: 'KYC application has been rejected',
                body: 'Sorry! Your KYC application has been rejected.'
            );
        }

        AlertService::updated('Status');

        return redirect()->route('admin.kyc.index');
    }
}
