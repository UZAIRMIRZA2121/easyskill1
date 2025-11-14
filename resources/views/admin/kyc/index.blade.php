@extends('layouts.admin.master')

@section('admin')
<div class="d-flex flex-column flex-column-fluid">
    <div id="kt_app_toolbar" class="app-toolbar py-3 py-lg-6">
        <div id="kt_app_toolbar_container" class="app-container container-xxl d-flex flex-stack">
            <div class="page-title d-flex flex-column justify-content-center flex-wrap me-3">
                <h1 class="fw-bolder fs-3 mb-0">KYC Verifications</h1>
            </div>
        </div>
    </div>

    <div id="kt_app_content" class="app-content flex-column-fluid">
        <div id="kt_app_content_container" class="app-container container-xxl">

            <div class="card mb-4 p-4">
                <!-- Tabs -->
                <div class="card-title m-0">
                    <ul class="nav nav-tabs flex-nowrap text-nowrap" role="tablist">
                        <li class="nav-item w-100 me-0 mb-md-2" role="presentation">
                            <a class="nav-link w-100 btn btn-flex btn-active-light-warning {{ Route::currentRouteName() == 'admin.kyc.pending' ? 'active' : '' }}"
                                href="{{ route('admin.kyc.pending') }}">
                                <span class="d-flex flex-column align-items-start text-center">
                                    <span class="fs-4 fw-bold">Pending</span>
                                    <span class="fs-7">Pending Verifications</span>
                                </span>
                            </a>
                        </li>

                        <li class="nav-item w-100 me-0 mb-md-2" role="presentation">
                            <a class="nav-link w-100 btn btn-flex btn-active-light-success {{ Route::currentRouteName() == 'admin.kyc.approved' ? 'active' : '' }}"
                                href="{{ route('admin.kyc.approved') }}">
                                <span class="d-flex flex-column align-items-start text-center">
                                    <span class="fs-4 fw-bold">Approved</span>
                                    <span class="fs-7">Verified Users</span>
                                </span>
                            </a>
                        </li>

                        <li class="nav-item w-100 me-0 mb-md-2" role="presentation">
                            <a class="nav-link w-100 btn btn-flex btn-active-light-danger {{ Route::currentRouteName() == 'admin.kyc.rejected' ? 'active' : '' }}"
                                href="{{ route('admin.kyc.rejected') }}">
                                <span class="d-flex flex-column align-items-start text-center">
                                    <span class="fs-4 fw-bold">Rejected</span>
                                    <span class="fs-7">Rejected Requests</span>
                                </span>
                            </a>
                        </li>

                        <li class="nav-item w-100 me-0 mb-md-2" role="presentation">
                            <a class="nav-link w-100 btn btn-flex btn-active-light-secondary {{ Route::currentRouteName() == 'admin.kyc.suspended' ? 'active' : '' }}"
                                href="{{ route('admin.kyc.suspended') }}">
                                <span class="d-flex flex-column align-items-start text-center">
                                    <span class="fs-4 fw-bold">Suspended</span>
                                    <span class="fs-7">Suspended Accounts</span>
                                </span>
                            </a>
                        </li>
                    </ul>
                </div>

                <!-- Table -->
                <table id="kt_datatable_dom_positioning" class="table table-striped table-row-bordered gy-5 gs-7 border rounded mt-4">
                    <thead>
                        <tr>
                            <th>User Name</th>
                            <th>ID Card Number</th>
                            <th>City</th>
                            <th>State</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($kycVerifications as $kyc)
                            <tr>
                                <td>{{ $kyc->user->first_name ?? 'N/A' }} {{ $kyc->user->last_name ?? '' }}</td>
                                <td>{{ $kyc->id_card_number }}</td>
                                <td>{{ $kyc->city }}</td>
                                <td>{{ $kyc->state }}</td>
                                <td>
                                    @switch($kyc->status)
                                        @case('pending')
                                            <span class="badge bg-warning text-dark">Pending</span>
                                            @break
                                        @case('approved')
                                            <span class="badge bg-success">Approved</span>
                                            @break
                                        @case('rejected')
                                            <span class="badge bg-danger">Rejected</span>
                                            @break
                                        @case('suspended')
                                            <span class="badge bg-secondary">Suspended</span>
                                            @break
                                    @endswitch
                                </td>
                                <td>
                                    <!-- Actions depending on status -->
                                    @if ($kyc->status == 'pending')
                                        <form action="{{ route('admin.kyc.approve', $kyc->id) }}" method="POST" style="display:inline;">
                                            @csrf
                                            @method('PUT')
                                            <button type="submit" class="btn btn-success btn-sm">
                                                <i class="fa fa-check"></i> Approve
                                            </button>
                                        </form>

                                        <button type="button" class="btn btn-danger btn-sm" data-bs-toggle="modal" data-bs-target="#rejectKycModal{{ $kyc->id }}">
                                            <i class="fa fa-times"></i> Reject
                                        </button>
                                    @elseif ($kyc->status == 'approved')
                                        <form action="{{ route('admin.kyc.suspend', $kyc->id) }}" method="POST" style="display:inline;">
                                            @csrf
                                            @method('PUT')
                                            <button type="submit" class="btn btn-secondary btn-sm">
                                                <i class="fa fa-ban"></i> Suspend
                                            </button>
                                        </form>
                                    @elseif ($kyc->status == 'suspended')
                                        <form action="{{ route('admin.kyc.approve', $kyc->id) }}" method="POST" style="display:inline;">
                                            @csrf
                                            @method('PUT')
                                            <button type="submit" class="btn btn-success btn-sm">
                                                <i class="fa fa-check"></i> Re-Activate
                                            </button>
                                        </form>
                                    @endif

                                    <!-- View Button -->
                                    {{-- <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#viewKycModal{{ $kyc->id }}">
                                        <i class="fa fa-eye"></i> View
                                    </button> --}}
                                </td>
                            </tr>

                            <!-- View Modal -->
                            <div class="modal fade" id="viewKycModal{{ $kyc->id }}" tabindex="-1" aria-labelledby="viewKycModalLabel" aria-hidden="true">
                                <div class="modal-dialog modal-lg">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title">KYC Details - {{ $kyc->user->name ?? 'N/A' }}</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body">
                                            <table class="table table-bordered">
                                                <tr><th>Name on ID</th><td>{{ $kyc->id_card_name }}</td></tr>
                                                <tr><th>ID Number</th><td>{{ $kyc->id_card_number }}</td></tr>
                                                <tr><th>Date of Birth</th><td>{{ $kyc->dob }}</td></tr>
                                                <tr><th>Gender</th><td>{{ ucfirst($kyc->gender) }}</td></tr>
                                                <tr><th>City</th><td>{{ $kyc->city }}</td></tr>
                                                <tr><th>State</th><td>{{ $kyc->state }}</td></tr>
                                                <tr><th>Address</th><td>{{ $kyc->address }}</td></tr>
                                                <tr>
                                                    <th>ID Card Front</th>
                                                    <td>
                                                        @if ($kyc->id_card_front)
                                                            <a href="{{ asset('storage/' . $kyc->id_card_front) }}" target="_blank">
                                                                <img src="{{ asset('storage/' . $kyc->id_card_front) }}" alt="Front" class="img-fluid" style="max-width:200px;">
                                                            </a>
                                                        @else N/A @endif
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <th>ID Card Back</th>
                                                    <td>
                                                        @if ($kyc->id_card_back)
                                                            <a href="{{ asset('storage/' . $kyc->id_card_back) }}" target="_blank">
                                                                <img src="{{ asset('storage/' . $kyc->id_card_back) }}" alt="Back" class="img-fluid" style="max-width:200px;">
                                                            </a>
                                                        @else N/A @endif
                                                    </td>
                                                </tr>
                                                @if ($kyc->status == 'rejected')
                                                    <tr><th>Rejection Note</th><td class="text-danger">{{ $kyc->note }}</td></tr>
                                                @endif
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Reject Modal -->
                            <div class="modal fade" id="rejectKycModal{{ $kyc->id }}" tabindex="-1" aria-labelledby="rejectKycModalLabel" aria-hidden="true">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <form action="{{ route('admin.kyc.reject', $kyc->id) }}" method="POST">
                                            @csrf
                                            @method('PUT')
                                            <div class="modal-header">
                                                <h5 class="modal-title">Reject KYC - {{ $kyc->user->name ?? 'N/A' }}</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body">
                                                <div class="mb-3">
                                                    <label for="note" class="form-label">Reason</label>
                                                    <textarea class="form-control" name="note" rows="3" required></textarea>
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="submit" class="btn btn-danger">Reject</button>
                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </tbody>
                </table>
            </div>

        </div>
    </div>
</div>
@endsection
