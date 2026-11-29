@extends('admin.layouts.app')
@section('web_page_title', 'Payment Options Master')
@section('content')

<div class="page-content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="page-title-box d-flex align-items-center justify-content-between">
                    <h4 class="mb-0 font-size-18">Payment Options Master</h4>
                    <div class="page-title-right">
                        <ol class="breadcrumb m-0">
                            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                            <li class="breadcrumb-item active">Payment Options</li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-body">
                        <div class="row mb-3 align-items-center">
                            <div class="col-sm-7">
                                <p class="text-muted mb-0">
                                    Manage Bank Accounts, UPI IDs, QR Codes, and Online Payment Gateway links shown on
                                    <a href="{{ route('home.payments') }}" target="_blank">{{ url('/payments') }}</a>.
                                </p>
                            </div>
                            @can('create-payment-option')
                            <div class="col-sm-5">
                                <div class="text-sm-end">
                                    <a href="{{ route('payment-option.create') }}" class="btn btn-success btn-rounded">
                                        <i class="mdi mdi-plus me-1"></i> Add Payment Option
                                    </a>
                                </div>
                            </div>
                            @endcan
                        </div>

                        <div class="table-responsive">
                            @include('admin.layouts.message')
                            <table class="table project-list-table align-middle table-nowrap dt-responsive nowrap w-100 table-bordered">
                                <thead class="table-light">
                                    <tr>
                                        <th>#</th>
                                        <th>Type</th>
                                        <th>Title</th>
                                        <th>Account / UPI / Gateway Details</th>
                                        <th>QR</th>
                                        <th>Order</th>
                                        <th>Status</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($paymentOptions as $opt)
                                    <tr>
                                        <th scope="row">{{ $loop->iteration }}</th>
                                        <td>
                                            @if($opt->option_type === 'bank')
                                                <span class="badge bg-primary">Bank Account</span>
                                            @elseif($opt->option_type === 'upi')
                                                <span class="badge bg-info text-dark">UPI / QR</span>
                                            @elseif($opt->option_type === 'card')
                                                <span class="badge bg-success">Card Payment</span>
                                            @else
                                                <span class="badge bg-warning text-dark">Online Gateway</span>
                                            @endif
                                        </td>
                                        <td class="fw-semibold">{{ $opt->title }}</td>
                                        <td style="white-space: normal; max-width: 320px;">
                                            @if($opt->option_type === 'bank')
                                                <small class="d-block"><strong>A/C Name:</strong> {{ $opt->account_holder ?: '—' }}</small>
                                                <small class="d-block"><strong>Bank:</strong> {{ $opt->bank_name ?: '—' }}</small>
                                                <small class="d-block"><strong>A/C No:</strong> {{ $opt->account_number ?: '—' }} | <strong>IFSC:</strong> {{ $opt->ifsc_code ?: '—' }}</small>
                                            @elseif($opt->option_type === 'upi')
                                                <small class="d-block"><strong>UPI ID:</strong> {{ $opt->upi_id ?: '—' }}</small>
                                            @elseif($opt->option_type === 'card')
                                                <small class="d-block"><strong>Cards:</strong> {{ $opt->accepted_cards ?: '—' }}</small>
                                                @if(!empty($opt->gateway_url))
                                                    <small class="d-block text-truncate" style="max-width: 300px;"><strong>Card Link:</strong> {{ $opt->gateway_url }}</small>
                                                @endif
                                            @else
                                                <small class="d-block text-truncate" style="max-width: 300px;"><strong>URL:</strong> {{ $opt->gateway_url ?: '—' }}</small>
                                                @if(!empty($opt->razorpay_key))
                                                    <small class="d-block text-success"><strong>Razorpay Key:</strong> {{ substr($opt->razorpay_key, 0, 12) }}***</small>
                                                @endif
                                            @endif
                                        </td>
                                        <td>
                                            @if(!empty($opt->qr_code))
                                                <img src="{{ asset('storage/' . $opt->qr_code) }}" alt="QR Code" width="52" height="52" class="rounded border">
                                            @else
                                                <span class="text-muted small">—</span>
                                            @endif
                                        </td>
                                        <td>{{ $opt->sort_order }}</td>
                                        <td>
                                            <span class="badge {{ $opt->status ? 'bg-success' : 'bg-danger' }}">
                                                {{ $opt->status ? 'Active' : 'Inactive' }}
                                            </span>
                                        </td>
                                        <td>
                                            <form action="{{ route('payment-option.destroy', $opt->id) }}" method="POST" class="d-inline-flex gap-1">
                                                @csrf
                                                @method('DELETE')
                                                @can('edit-payment-option')
                                                    <a href="{{ route('payment-option.edit', $opt->id) }}" class="btn btn-primary btn-sm">
                                                        <i class="bi bi-pencil-square"></i> Edit
                                                    </a>
                                                @endcan
                                                @can('delete-payment-option')
                                                    <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Delete this payment option?');">
                                                        <i class="bi bi-trash"></i> Delete
                                                    </button>
                                                @endcan
                                            </form>
                                        </td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="8" class="text-center text-muted py-4">
                                            No payment options added yet. Click <strong>Add Payment Option</strong> to configure Bank, UPI QR, or Gateway details.
                                        </td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>
                            {{ $paymentOptions->links() }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
