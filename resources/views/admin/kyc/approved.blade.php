@extends('admin.layouts.app')
@section('contents')
    <div class="container-xl">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Pending KYC Requests</h3>
                <div class="card-actions">
                </div>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-vcenter card-table">
                        <thead>
                            <tr>
                                <th>NO.</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Date of birth</th>
                                <th>Gender</th>
                                <th>Status</th>
                                <th class="w-1"></th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($approvedKycRequests as $approvedKycRequest)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $approvedKycRequest->full_name }}</td>
                                    <td class="text-secondary">{{ $approvedKycRequest->user->email }}</td>
                                    <td class="text-secondary">{{ $approvedKycRequest->date_of_birth }}</td>
                                    <td class="text-secondary">{{ $approvedKycRequest->gender }}</td>
                                    @if ($approvedKycRequest->status === 'approved')
                                        <td class="text-secondary"><span class="badge bg-success-lt">approved</span></td>
                                    @endif
                                    <td>
                                        <a href="{{ route('admin.kyc.show', $approvedKycRequest) }}">View</a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center">No Approved KYC Requests</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="card-footer">
                    {{ $approvedKycRequests->links() }}
                </div>
            </div>
        </div>
    </div>
@endsection
