@extends('admin.layouts.app')
@section('web_page_title', 'Add Payment Option')
@section('content')

<div class="page-content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                    <h4 class="mb-sm-0 font-size-18">Add Payment Option</h4>
                    <div class="page-title-right">
                        <ol class="breadcrumb m-0">
                            <li class="breadcrumb-item"><a href="{{ route('payment-option.index') }}">Payment Options</a></li>
                            <li class="breadcrumb-item active">Add New</li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>

        <form action="{{ route('payment-option.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="row">
                <div class="col-lg-8">
                    @include('admin.layouts.message')
                    <div class="card">
                        <div class="card-body">
                            <div class="row">
                                <div class="col-sm-6">
                                    <div class="mb-3">
                                        <label for="option_type" class="form-label">Payment Method Type <span class="text-danger">*</span></label>
                                        <select name="option_type" id="option_type" class="form-control" required>
                                            <option value="bank" @selected(old('option_type', 'bank') === 'bank')>Bank Account Transfer</option>
                                            <option value="upi" @selected(old('option_type') === 'upi')>UPI ID &amp; QR Code</option>
                                            <option value="card" @selected(old('option_type') === 'card')>Card Payment Details</option>
                                            <option value="gateway" @selected(old('option_type') === 'gateway')>Online Payment Gateway (Razorpay Link)</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="mb-3">
                                        <label for="title" class="form-label">Display Title <span class="text-danger">*</span></label>
                                        <input id="title" name="title" type="text" class="form-control" placeholder="e.g. Primary SBI Account / Official UPI" required value="{{ old('title') }}">
                                    </div>
                                </div>
                            </div>

                            <!-- Bank Fields -->
                            <div class="row payopt-group" data-group="bank">
                                <div class="col-sm-6">
                                    <div class="mb-3">
                                        <label for="account_holder" class="form-label">Account Holder Name (A/C Name)</label>
                                        <input id="account_holder" name="account_holder" type="text" class="form-control" placeholder="e.g. LOVE LINK TOUR AND TRAVELS" value="{{ old('account_holder') }}">
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="mb-3">
                                        <label for="bank_name" class="form-label">Bank Name</label>
                                        <input id="bank_name" name="bank_name" type="text" class="form-control" placeholder="e.g. SBI BANK / HDFC BANK / J&amp;K BANK" value="{{ old('bank_name') }}">
                                    </div>
                                </div>
                                <div class="col-sm-4">
                                    <div class="mb-3">
                                        <label for="account_number" class="form-label">Account Number</label>
                                        <input id="account_number" name="account_number" type="text" class="form-control" placeholder="Enter Account Number" value="{{ old('account_number') }}">
                                    </div>
                                </div>
                                <div class="col-sm-4">
                                    <div class="mb-3">
                                        <label for="ifsc_code" class="form-label">IFSC Code</label>
                                        <input id="ifsc_code" name="ifsc_code" type="text" class="form-control text-uppercase" placeholder="e.g. SBIN0008578" value="{{ old('ifsc_code') }}">
                                    </div>
                                </div>
                                <div class="col-sm-4">
                                    <div class="mb-3">
                                        <label for="branch_name" class="form-label">Branch Name</label>
                                        <input id="branch_name" name="branch_name" type="text" class="form-control" placeholder="e.g. Srinagar Main" value="{{ old('branch_name') }}">
                                    </div>
                                </div>
                            </div>

                            <!-- UPI Fields -->
                            <div class="row payopt-group" data-group="upi">
                                <div class="col-sm-6">
                                    <div class="mb-3">
                                        <label for="upi_id" class="form-label">UPI ID</label>
                                        <input id="upi_id" name="upi_id" type="text" class="form-control" placeholder="e.g. lovelinktours@sbi" value="{{ old('upi_id') }}">
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="mb-3">
                                        <label for="qr_code" class="form-label">Scan &amp; Pay QR Code Image</label>
                                        <input id="qr_code" name="qr_code" type="file" accept="image/*" class="form-control">
                                    </div>
                                </div>
                            </div>

                            <!-- Card Payment Fields -->
                            <div class="row payopt-group" data-group="card">
                                <div class="col-sm-6">
                                    <div class="mb-3">
                                        <label for="accepted_cards" class="form-label">Accepted Cards (comma separated)</label>
                                        <input id="accepted_cards" name="accepted_cards" type="text" class="form-control" placeholder="e.g. Visa, Mastercard, RuPay, Amex" value="{{ old('accepted_cards', 'Visa, Mastercard, RuPay') }}">
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="mb-3">
                                        <label for="card_gateway_url" class="form-label">Card Payment Link (Optional)</label>
                                        <input id="card_gateway_url" name="gateway_url" type="url" class="form-control" placeholder="e.g. https://razorpay.me/@lovelinktours" value="{{ old('gateway_url') }}">
                                    </div>
                                </div>
                            </div>

                            <!-- Gateway Fields -->
                            <div class="row payopt-group" data-group="gateway">
                                <div class="col-sm-6">
                                    <div class="mb-3">
                                        <label for="gateway_url" class="form-label">Online Payment Gateway URL</label>
                                        <input id="gateway_url" name="gateway_url" type="url" class="form-control" placeholder="https://pages.razorpay.com/... or https://razorpay.me/@..." value="{{ old('gateway_url') }}">
                                        <small class="text-muted">Note: <code>pages.razorpay.com/...</code> URLs auto-prefill amount; static <code>razorpay.me/@...</code> handles do not accept amount query params.</small>
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="mb-3">
                                        <label for="razorpay_key" class="form-label">Razorpay Key ID (Recommended for Exact Amount Prefill)</label>
                                        <input id="razorpay_key" name="razorpay_key" type="text" class="form-control" placeholder="e.g. rzp_live_xxxxxxxxxxxx" value="{{ old('razorpay_key') }}">
                                        <small class="text-muted">When filled, opens Razorpay Checkout right on `/payments` with exact ₹ amount &amp; customer details prefilled.</small>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-sm-8">
                                    <div class="mb-3">
                                        <label for="note" class="form-label">Payment Note / Charge Info (Optional)</label>
                                        <input id="note" name="note" type="text" class="form-control" placeholder="e.g. 2.5% gateway fee applicable on credit card payments." value="{{ old('note') }}">
                                    </div>
                                </div>
                                <div class="col-sm-2">
                                    <div class="mb-3">
                                        <label for="sort_order" class="form-label">Sort Order</label>
                                        <input id="sort_order" name="sort_order" type="number" min="0" class="form-control" value="{{ old('sort_order', 1) }}">
                                    </div>
                                </div>
                                <div class="col-sm-2">
                                    <div class="mb-3">
                                        <label for="status" class="form-label">Status</label>
                                        <select id="status" name="status" class="form-control">
                                            <option value="1" @selected(old('status', '1') == '1')>Active</option>
                                            <option value="0" @selected(old('status') === '0')>Inactive</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="text-end mb-4">
                        <a href="{{ route('payment-option.index') }}" class="btn btn-light me-2">Cancel</a>
                        <button type="submit" class="btn btn-primary">Save Payment Option</button>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>

@endsection

@section('web_page_script')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const typeSelect = document.getElementById('option_type');
    const groups = document.querySelectorAll('.payopt-group');
    function syncGroups() {
        const val = typeSelect.value;
        groups.forEach(g => {
            const visible = g.getAttribute('data-group') === val;
            g.style.display = visible ? 'flex' : 'none';
            g.querySelectorAll('input, textarea, select').forEach(el => { el.disabled = !visible; });
        });
    }
    typeSelect.addEventListener('change', syncGroups);
    syncGroups();
});
</script>
@endsection
