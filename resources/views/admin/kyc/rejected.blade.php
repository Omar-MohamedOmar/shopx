@extends('admin.layouts.app')
@section('contents')
    <div class="container-xl">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Rejected KYC Requests</h3>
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
                            @forelse ($rejectedKycRequests as $rejectedKycRequest)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $rejectedKycRequest->full_name }}</td>
                                    <td class="text-secondary">{{ $rejectedKycRequest->user->email }}</td>
                                    <td class="text-secondary">{{ $rejectedKycRequest->date_of_birth }}</td>
                                    <td class="text-secondary">{{ $rejectedKycRequest->gender }}</td>
                                    @if ($rejectedKycRequest->status === 'rejected')
                                        <td class="text-secondary"><span class="badge bg-danger-lt">Rejected</span></td>
                                    @endif
                                    <td>
                                        <a href="{{ route('admin.kyc.show', $rejectedKycRequest) }}">View</a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center">No Rejected KYC Requests</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="card-footer">
                    {{ $rejectedKycRequests->links() }}
                </div>
            </div>
        </div>
    </div>
@endsection
