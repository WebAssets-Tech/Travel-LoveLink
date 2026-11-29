@extends('frontend.layouts.app')

@section('page_title', 'Payment Receipt - ' . ($setting->name ?? 'Love Link Tour and Travels'))
@section('page_meta')
{!! generateMetaTagsSimple('Payment Receipt', $setting) !!}
@endsection

@section('page_css')
<style>
.kz-ty-wrap {
    background: linear-gradient(180deg, #f3f7ff 0%, #f8fafc 45%, #ffffff 100%);
    padding: 34px 0 56px;
}

.kz-ty-banner {
    max-width: 680px;
    margin: 0 auto 22px;
    text-align: center;
}

.kz-ty-icon {
    width: 64px;
    height: 64px;
    margin: 0 auto 12px;
    border-radius: 50%;
    background: linear-gradient(135deg, #10b981 0%, #059669 100%);
    color: #ffffff;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 28px;
    box-shadow: 0 12px 26px rgba(16, 185, 129, 0.28);
}

.kz-ty-title {
    font-size: clamp(24px, 3vw, 32px);
    font-weight: 800;
    color: #072355;
    margin-bottom: 6px;
}

.kz-ty-sub {
    color: #475569;
    font-size: 14px;
    margin: 0 auto;
    max-width: 520px;
}

.kz-bill-actions {
    max-width: 680px;
    margin: 0 auto 18px;
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
    justify-content: center;
}

.kz-bill-btn {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 10px 20px;
    border-radius: 12px;
    font-size: 13.5px;
    font-weight: 700;
    border: none;
    cursor: pointer;
    text-decoration: none;
    transition: all 0.2s ease;
}

.kz-bill-btn-primary {
    background: linear-gradient(135deg, #072355 0%, #0B3D91 100%);
    color: #ffffff;
    box-shadow: 0 8px 20px rgba(7, 35, 85, 0.22);
}

.kz-bill-btn-primary:hover {
    color: #ffffff;
    transform: translateY(-1px);
}

.kz-bill-btn-gold {
    background: #fffbeb;
    color: #92400e;
    border: 1px solid #f5d073;
}

.kz-bill-btn-gold:hover {
    background: #fef3c7;
    color: #78350f;
}

.kz-bill-btn-outline {
    background: #ffffff;
    color: #072355;
    border: 1px solid rgba(11, 61, 145, 0.2);
}

.kz-bill-btn-outline:hover {
    background: #f1f5ff;
    color: #072355;
}

/* Compact Bill Card */
.kz-bill-card {
    max-width: 680px;
    margin: 0 auto;
    background: #ffffff;
    border-radius: 18px;
    border: 1px solid rgba(11, 61, 145, 0.14);
    box-shadow: 0 18px 46px rgba(7, 35, 85, 0.08);
    overflow: hidden;
    position: relative;
}

.kz-bill-top-accent {
    height: 6px;
    background: linear-gradient(90deg, #072355 0%, #0B3D91 65%, #ddab43 100%);
}

.kz-bill-header {
    padding: 22px 26px 18px;
    border-bottom: 1px dashed #cbd5e1;
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    gap: 18px;
    flex-wrap: nowrap;
}

.kz-bill-brand {
    display: flex;
    align-items: flex-start;
    gap: 14px;
    flex: 1 1 0%;
    min-width: 0;
}

.kz-bill-logo {
    max-height: 46px;
    width: auto;
    object-fit: contain;
    flex-shrink: 0;
}

.kz-bill-company {
    font-size: 16px;
    font-weight: 800;
    color: #072355;
    margin: 0;
}

.kz-bill-contact {
    font-size: 11.8px;
    color: #64748b;
    margin: 3px 0 0;
    line-height: 1.45;
}

.kz-bill-badge-col {
    text-align: right;
    flex-shrink: 0;
}

.kz-bill-doc-title {
    font-size: 12px;
    font-weight: 800;
    letter-spacing: 0.1em;
    text-transform: uppercase;
    color: #64748b;
    margin-bottom: 5px;
}

.kz-bill-paid-pill {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    padding: 4px 12px;
    border-radius: 999px;
    font-size: 11.5px;
    font-weight: 800;
    background: #ecfdf5;
    color: #047857;
    border: 1px solid #a7f3d0;
}

.kz-bill-meta-grid {
    padding: 18px 26px;
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 14px;
    background: #f8fafc;
    border-bottom: 1px solid #e2e8f0;
}

.kz-bill-meta-box h4 {
    font-size: 11px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.06em;
    color: #64748b;
    margin: 0 0 6px;
}

.kz-bill-meta-row {
    font-size: 12.8px;
    color: #1e293b;
    margin-bottom: 3px;
    word-break: break-word;
}

.kz-bill-meta-row strong {
    color: #072355;
}

.kz-bill-table-wrap {
    padding: 18px 26px 10px;
}

.kz-bill-table {
    width: 100%;
    border-collapse: collapse;
    font-size: 13.5px;
}

.kz-bill-table th {
    text-align: left;
    font-size: 11px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.06em;
    color: #64748b;
    padding: 0 0 10px;
    border-bottom: 1px solid #e2e8f0;
}

.kz-bill-table th:last-child,
.kz-bill-table td:last-child {
    text-align: right;
}

.kz-bill-table td {
    padding: 13px 0;
    color: #1e293b;
    vertical-align: top;
    border-bottom: 1px dashed #e2e8f0;
}

.kz-bill-item-title {
    font-weight: 700;
    color: #072355;
}

.kz-bill-item-sub {
    font-size: 12px;
    color: #64748b;
    margin-top: 3px;
}

.kz-bill-total-row {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 14px 26px 20px;
    background: #ffffff;
}

.kz-bill-total-label {
    font-size: 13.5px;
    font-weight: 700;
    color: #475569;
}

.kz-bill-total-amt {
    font-size: 22px;
    font-weight: 800;
    color: #072355;
}

.kz-bill-footer {
    padding: 13px 26px;
    background: #f8fafc;
    border-top: 1px solid #e2e8f0;
    font-size: 11.8px;
    color: #64748b;
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 8px;
}

@media (max-width: 575.98px) {
    .kz-bill-header {
        flex-wrap: wrap;
    }

    .kz-bill-header,
    .kz-bill-meta-grid,
    .kz-bill-table-wrap,
    .kz-bill-total-row,
    .kz-bill-footer {
        padding-left: 16px;
        padding-right: 16px;
    }

    .kz-bill-meta-grid {
        grid-template-columns: 1fr;
    }

    .kz-bill-badge-col {
        text-align: left;
    }
}

@media print {
    header,
    footer,
    .footer-wrapper,
    .kaw-hdr,
    .kz-mobile-bottom-dock,
    .kz-right-float-dock,
    .scroll-top,
    .kz-ty-banner,
    .kz-bill-actions {
        display: none !important;
    }

    body,
    .kz-ty-wrap {
        background: #ffffff !important;
        padding: 0 !important;
        margin: 0 !important;
    }

    .kz-bill-card {
        box-shadow: none !important;
        border: 1px solid #cbd5e1 !important;
        max-width: 100% !important;
    }
}
</style>
@endsection

@section('content')
@php
    $brandName = $setting->name ?? 'Love Link Tour and Travels';
    $phoneNumber = $setting->phone ?? '+91 7006338617';
    $emailAddr = $setting->email ?? 'info@lovelinktours.com';
    $addressTxt = $setting->address ?? 'Srinagar, Jammu & Kashmir, India';
    $paidAt = ($receipt->paid_at ?? $receipt->created_at)->timezone('Asia/Kolkata')->format('d M Y, h:i A') . ' IST';
    $formattedAmount = number_format((float) $receipt->amount, 2);
@endphp

<section class="kz-ty-wrap">
    <div class="container">

        <div class="kz-ty-banner">
            <div class="kz-ty-icon">
                <i class="fas fa-check"></i>
            </div>
            <h1 class="kz-ty-title">Thank You! Payment Received</h1>
            <p class="kz-ty-sub">
                Your payment of <strong>₹{{ $formattedAmount }}</strong> has been recorded. You can download or print your mini payment bill below.
            </p>
        </div>

        <div class="kz-bill-actions">
            <button type="button" class="kz-bill-btn kz-bill-btn-primary" onclick="window.print()">
                <i class="fas fa-file-pdf"></i>
                <span>Download / Print Bill (PDF)</span>
            </button>
            <button type="button" class="kz-bill-btn kz-bill-btn-gold" id="kzDownloadBillHtmlBtn">
                <i class="fas fa-download"></i>
                <span>Save Bill Receipt</span>
            </button>
            <a href="{{ route('home.payments') }}" class="kz-bill-btn kz-bill-btn-outline">
                <i class="fas fa-arrow-left"></i>
                <span>Back to Payments</span>
            </a>
        </div>

        <div class="kz-bill-card" id="kzBillCard">
            <div class="kz-bill-top-accent"></div>

            <div class="kz-bill-header">
                <div class="kz-bill-brand">
                    @php
                        $billLogo = $setting->header_logo ?? $setting->logo ?? null;
                    @endphp
                    @if(!empty($billLogo))
                        <img src="{{ asset('storage/' . $billLogo) }}" alt="{{ $brandName }}" class="kz-bill-logo">
                    @endif
                    <div>
                        <p class="kz-bill-company">{{ $brandName }}</p>
                        <p class="kz-bill-contact">
                            {{ $phoneNumber }} &bull; {{ $emailAddr }}<br>
                            {{ $addressTxt }}
                        </p>
                    </div>
                </div>

                <div class="kz-bill-badge-col">
                    <div class="kz-bill-doc-title">Payment Receipt</div>
                    <span class="kz-bill-paid-pill">
                        <i class="fas fa-check-circle"></i>
                        {{ $receipt->is_verified ? 'PAID & VERIFIED' : 'PAID' }}
                    </span>
                </div>
            </div>

            <div class="kz-bill-meta-grid">
                <div class="kz-bill-meta-box">
                    <h4>Receipt Details</h4>
                    <div class="kz-bill-meta-row"><strong>Receipt No:</strong> {{ $receipt->receipt_no }}</div>
                    <div class="kz-bill-meta-row"><strong>Date:</strong> {{ $paidAt }}</div>
                    <div class="kz-bill-meta-row"><strong>Payment ID:</strong> <code>{{ $receipt->razorpay_payment_id }}</code></div>
                    @if(!empty($receipt->razorpay_order_id))
                    <div class="kz-bill-meta-row"><strong>Order ID:</strong> <code>{{ $receipt->razorpay_order_id }}</code></div>
                    @endif
                </div>

                <div class="kz-bill-meta-box">
                    <h4>Billed To</h4>
                    <div class="kz-bill-meta-row"><strong>Name:</strong> {{ $receipt->customer_name ?: 'Valued Traveler' }}</div>
                    @if(!empty($receipt->customer_phone))
                    <div class="kz-bill-meta-row"><strong>Phone:</strong> {{ $receipt->customer_phone }}</div>
                    @endif
                    @if(!empty($receipt->customer_email))
                    <div class="kz-bill-meta-row"><strong>Email:</strong> {{ $receipt->customer_email }}</div>
                    @endif
                    <div class="kz-bill-meta-row"><strong>Method:</strong> Razorpay Online Gateway</div>
                </div>
            </div>

            <div class="kz-bill-table-wrap">
                <table class="kz-bill-table">
                    <thead>
                        <tr>
                            <th>Description</th>
                            <th>Amount (INR)</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>
                                <div class="kz-bill-item-title">{{ $receipt->booking_reference ?: 'Tour Booking / Advance Payment' }}</div>
                                @if(!empty($receipt->notes))
                                    <div class="kz-bill-item-sub">Notes: {{ $receipt->notes }}</div>
                                @endif
                            </td>
                            <td><strong>₹{{ $formattedAmount }}</strong></td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div class="kz-bill-total-row">
                <span class="kz-bill-total-label">Total Amount Paid ({{ $receipt->currency }})</span>
                <span class="kz-bill-total-amt">₹{{ $formattedAmount }}</span>
            </div>

            <div class="kz-bill-footer">
                <span>This is a computer-generated receipt from {{ $brandName }}.</span>
                <span>Need help? Call {{ $phoneNumber }}</span>
            </div>
        </div>

    </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const dlBtn = document.getElementById('kzDownloadBillHtmlBtn');
    const billCard = document.getElementById('kzBillCard');
    if (dlBtn && billCard) {
        dlBtn.addEventListener('click', function () {
            const styles = Array.from(document.querySelectorAll('style')).map(s => s.outerHTML).join('\n');
            const htmlDoc = '<!DOCTYPE html><html lang="en"><head><meta charset="utf-8"><title>Receipt-{{ $receipt->receipt_no }}</title>' +
                styles +
                '<style>body{background:#f8fafc;padding:24px;font-family:system-ui,-apple-system,sans-serif;margin:0;}</style>' +
                '</head><body>' + billCard.outerHTML + '</body></html>';
            const blob = new Blob([htmlDoc], { type: 'text/html;charset=utf-8' });
            const url = URL.createObjectURL(blob);
            const a = document.createElement('a');
            a.href = url;
            a.download = 'Receipt-{{ $receipt->receipt_no }}.html';
            document.body.appendChild(a);
            a.click();
            a.remove();
            URL.revokeObjectURL(url);
        });
    }
});
</script>
@endsection
