@extends('frontend.layouts.app')

@section('page_title', 'Make a Payment - ' . ($setting->name ?? 'Love Link Tour and Travels'))
@section('page_meta')
{!! generateMetaTagsSimple('Payments', $setting) !!}
@endsection

@section('page_css')
<style>
.kz-pay-hero {
    background: radial-gradient(circle at 20% 15%, rgba(221, 171, 67, 0.14) 0%, transparent 45%),
        radial-gradient(circle at 85% 75%, rgba(11, 61, 145, 0.08) 0%, transparent 45%),
        linear-gradient(180deg, #f3f7ff 0%, #f8fafc 100%);
    padding: 36px 0 28px;
    text-align: center;
    position: relative;
}

.kz-pay-eyebrow {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    background: rgba(11, 61, 145, 0.08);
    border: 1px solid rgba(11, 61, 145, 0.14);
    color: #072355;
    padding: 6px 14px;
    border-radius: 999px;
    font-size: 11px;
    font-weight: 700;
    letter-spacing: 0.08em;
    text-transform: uppercase;
    margin-bottom: 12px;
}

.kz-pay-eyebrow i {
    color: #ddab43;
}

.kz-pay-title {
    font-size: clamp(28px, 4vw, 40px);
    font-weight: 800;
    color: #072355;
    margin: 0 0 10px;
    line-height: 1.15;
}

.kz-pay-title .kz-pay-accent {
    color: #c89122;
    font-style: italic;
}

.kz-pay-subtitle {
    max-width: 560px;
    margin: 0 auto;
    color: #526277;
    font-size: 14.5px;
    line-height: 1.55;
}

.kz-pay-section {
    background: linear-gradient(180deg, #f8fafc 0%, #ffffff 100%);
    padding: 8px 0 54px;
}

.kz-pay-card {
    background: #ffffff;
    border: 1px solid rgba(11, 61, 145, 0.12);
    border-radius: 20px;
    box-shadow: 0 14px 38px rgba(7, 35, 85, 0.07);
    padding: 26px 26px;
    height: 100%;
    display: flex;
    flex-direction: column;
}

.kz-pay-card-head {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    gap: 12px;
    margin-bottom: 8px;
}

.kz-pay-method-tag {
    display: block;
    font-size: 11px;
    font-weight: 700;
    letter-spacing: 0.08em;
    text-transform: uppercase;
    color: #c89122;
    margin-bottom: 3px;
}

.kz-pay-card-title {
    font-size: 22px;
    font-weight: 800;
    color: #072355;
    margin: 0;
}

.kz-pay-pill {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 5px 12px;
    border-radius: 999px;
    font-size: 11.5px;
    font-weight: 700;
    white-space: nowrap;
}

.kz-pay-pill-gateway {
    background: rgba(11, 61, 145, 0.08);
    color: #0B3D91;
    border: 1px solid rgba(11, 61, 145, 0.16);
}

.kz-pay-pill-gateway::before {
    content: '';
    width: 6px;
    height: 6px;
    border-radius: 50%;
    background: #0B3D91;
}

.kz-pay-pill-offline {
    background: rgba(221, 171, 67, 0.14);
    color: #7a5407;
    border: 1px solid rgba(221, 171, 67, 0.4);
}

.kz-pay-lead {
    font-size: 13.5px;
    color: #64748b;
    margin: 0 0 18px;
    line-height: 1.5;
}

.kz-pay-label {
    display: block;
    font-size: 11px;
    font-weight: 700;
    letter-spacing: 0.06em;
    text-transform: uppercase;
    color: #334155;
    margin-bottom: 6px;
}

.kz-pay-input {
    width: 100%;
    background: #f8fafc;
    border: 1px solid #dbe4f0;
    border-radius: 10px;
    padding: 10px 13px;
    font-size: 13.5px;
    color: #0f172a;
    transition: all 0.2s ease;
}

.kz-pay-input:focus {
    background: #ffffff;
    border-color: #0B3D91;
    box-shadow: 0 0 0 3px rgba(11, 61, 145, 0.1);
    outline: none;
}

.kz-amt-presets {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 8px;
    margin-bottom: 10px;
}

.kz-amt-chip {
    border: 1px solid #dbe4f0;
    background: #ffffff;
    color: #072355;
    border-radius: 10px;
    padding: 8px 6px;
    font-size: 13px;
    font-weight: 700;
    cursor: pointer;
    transition: all 0.2s ease;
}

.kz-amt-chip:hover {
    border-color: #0B3D91;
}

.kz-amt-chip.active {
    background: linear-gradient(135deg, #072355 0%, #0B3D91 100%);
    color: #ffffff;
    border-color: #072355;
    box-shadow: 0 6px 14px rgba(7, 35, 85, 0.22);
}

.kz-amt-input-wrap {
    position: relative;
}

.kz-amt-currency {
    position: absolute;
    left: 13px;
    top: 50%;
    transform: translateY(-50%);
    font-weight: 800;
    color: #0B3D91;
    font-size: 14px;
}

.kz-amt-input-wrap .kz-pay-input {
    padding-left: 30px;
    font-weight: 700;
    font-size: 14.5px;
}

.kz-pay-trust-strip {
    display: flex;
    flex-wrap: wrap;
    justify-content: space-between;
    gap: 10px;
    padding: 12px 0;
    margin-top: 6px;
    border-top: 1px solid #e2e8f0;
    font-size: 11.5px;
    color: #475569;
    font-weight: 600;
}

.kz-pay-trust-strip i {
    color: #0B3D91;
    margin-right: 4px;
}

.kz-pay-submit-btn {
    width: 100%;
    border: none;
    border-radius: 999px;
    background: linear-gradient(135deg, #072355 0%, #0B3D91 100%);
    color: #ffffff;
    font-size: 14.5px;
    font-weight: 700;
    padding: 13px 20px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    cursor: pointer;
    box-shadow: 0 10px 24px rgba(7, 35, 85, 0.24);
    transition: transform 0.2s ease, box-shadow 0.2s ease;
    margin-top: auto;
}

.kz-pay-submit-btn:hover {
    transform: translateY(-1px);
    box-shadow: 0 14px 28px rgba(7, 35, 85, 0.3);
}

/* Method 2 Right Column Cards */
.kz-pay-bank-box {
    background: #f8fafc;
    border: 1px solid rgba(11, 61, 145, 0.12);
    border-radius: 14px;
    padding: 14px 16px;
    margin-bottom: 12px;
}

.kz-pay-box-title {
    font-size: 13.5px;
    font-weight: 800;
    color: #072355;
    margin: 0 0 10px;
}

.kz-bank-row {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 8px;
    font-size: 12.5px;
    padding: 4px 0;
}

.kz-bank-k {
    color: #64748b;
    font-weight: 600;
}

.kz-bank-v-wrap {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    text-align: right;
}

.kz-bank-v {
    color: #072355;
    font-weight: 800;
    word-break: break-all;
}

.kz-copy-btn {
    border: 1px solid #cbd5e1;
    background: #ffffff;
    color: #072355;
    font-size: 11px;
    font-weight: 700;
    padding: 2px 8px;
    border-radius: 6px;
    cursor: pointer;
    transition: all 0.2s ease;
}

.kz-copy-btn:hover,
.kz-copy-btn.copied {
    background: #072355;
    color: #ffffff;
    border-color: #072355;
}

.kz-upi-box {
    background: rgba(11, 61, 145, 0.05);
    border: 1px solid rgba(11, 61, 145, 0.14);
    border-radius: 14px;
    padding: 12px 14px;
    margin-bottom: 12px;
}

.kz-upi-id-row {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 8px;
    margin-bottom: 8px;
}

.kz-upi-val {
    font-weight: 800;
    color: #0B3D91;
    font-size: 13px;
    word-break: break-all;
}

.kz-copy-upi-btn {
    border: none;
    background: linear-gradient(135deg, #072355 0%, #0B3D91 100%);
    color: #ffffff;
    font-size: 11.5px;
    font-weight: 700;
    padding: 5px 12px;
    border-radius: 8px;
    cursor: pointer;
}

.kz-pay-feature-list {
    list-style: none;
    padding: 0;
    margin: 0 0 10px;
}

.kz-pay-feature-list li {
    display: flex;
    align-items: center;
    gap: 8px;
    font-size: 12.5px;
    font-weight: 700;
    color: #1e293b;
    padding: 3px 0;
}

.kz-pay-feature-list i {
    color: #c89122;
}

.kz-pay-note-box {
    background: rgba(221, 171, 67, 0.12);
    border: 1px solid rgba(221, 171, 67, 0.38);
    border-radius: 10px;
    padding: 9px 12px;
    font-size: 11.5px;
    color: #6b4b08;
    line-height: 1.45;
    margin-bottom: 10px;
}

.kz-upi-apps-strip {
    display: flex;
    flex-wrap: wrap;
    gap: 6px;
}

.kz-upi-app-tag {
    font-size: 11px;
    font-weight: 700;
    padding: 4px 10px;
    border-radius: 7px;
    border: 1px solid #dbe4f0;
    background: #ffffff;
    color: #072355;
}

.kz-qr-panel {
    background: #eff5ff;
    border: 1px solid rgba(11, 61, 145, 0.14);
    border-radius: 16px;
    padding: 16px 14px;
    text-align: center;
    height: 100%;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
}

.kz-scan-pill {
    display: inline-block;
    background: #072355;
    color: #ffffff;
    font-size: 11px;
    font-weight: 800;
    letter-spacing: 0.08em;
    text-transform: uppercase;
    padding: 5px 16px;
    border-radius: 999px;
    margin-bottom: 12px;
}

.kz-qr-frame {
    background: #ffffff;
    border: 1px solid rgba(11, 61, 145, 0.12);
    border-radius: 12px;
    padding: 10px;
    margin-bottom: 10px;
    width: 100%;
    max-width: 190px;
}

.kz-qr-frame img {
    width: 100%;
    height: auto;
    display: block;
    border-radius: 6px;
}

.kz-qr-upi-caption {
    font-size: 11.5px;
    color: #475569;
    margin-bottom: 10px;
    word-break: break-all;
}

.kz-qr-upi-caption strong {
    color: #072355;
}

.kz-open-upi-btn {
    width: 100%;
    background: linear-gradient(135deg, #072355 0%, #0B3D91 100%);
    color: #ffffff !important;
    border-radius: 11px;
    padding: 10px 12px;
    font-size: 12.5px;
    font-weight: 700;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 7px;
    text-decoration: none;
    box-shadow: 0 6px 16px rgba(7, 35, 85, 0.22);
}

.kz-pay-wa-confirm {
    margin-top: auto;
    padding: 14px 16px;
    background: #effcf4;
    border: 1px solid rgba(37, 211, 102, 0.35);
    border-radius: 14px;
}

.kz-pay-wa-confirm p {
    font-size: 12px;
    color: #1e293b;
    margin: 0 0 10px;
}

.kz-pay-wa-btn {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    background: #25D366;
    color: #ffffff !important;
    border-radius: 999px;
    padding: 9px 18px;
    font-size: 12.5px;
    font-weight: 700;
    text-decoration: none;
    box-shadow: 0 6px 14px rgba(37, 211, 102, 0.3);
}

@media (max-width: 767.98px) {
    .kz-pay-hero {
        padding: 20px 0 16px;
    }

    .kz-pay-card {
        padding: 18px 15px;
        border-radius: 16px;
    }

    .kz-amt-presets {
        grid-template-columns: repeat(2, 1fr);
    }
}
</style>
@endsection

@section('content')
@php
    $phoneNumber = $setting->phone ?? '+91 7006338617';
    $phoneRaw    = preg_replace('/[^0-9]/', '', $phoneNumber) ?: '917006338617';
    $brandName   = $setting->name ?? 'Love Link Tour and Travels';

    $gatewayOption = $gatewayOptions->first();
    $gatewayUrl    = $gatewayOption?->gateway_url ?: 'https://razorpay.me/@lovelinktours';
    $razorpayKey   = trim((string) ($gatewayOption?->razorpay_key ?: config('services.razorpay.key')));
    $primaryUpi    = $upiOptions->first();
    $paymentNote   = $bankOptions->first()?->note
        ?? $upiOptions->first()?->note
        ?? $gatewayOption?->note
        ?? '2.5% payment gateway convenience fee may apply on credit card payments.';
@endphp

<!-- 1. Hero Strip -->
<section class="kz-pay-hero">
    <div class="container">
        <div class="kz-pay-eyebrow">
            <i class="fas fa-shield-alt"></i>
            <span>Verified Payment Gateway &amp; Direct Transfer</span>
        </div>
        <h1 class="kz-pay-title">
            <span class="kz-pay-accent">Make a</span> Payment
        </h1>
        <p class="kz-pay-subtitle">
            Pay your tour package advance or custom balance securely via instant online gateway or direct bank transfer &amp; UPI scan.
        </p>
    </div>
</section>

<!-- 2. Main Dual-Method Grid -->
<section class="kz-pay-section">
    <div class="container">
        <div class="row g-4 align-items-stretch">

            <!-- LEFT: METHOD 1 (INSTANT ONLINE PAYMENT) -->
            <div class="col-lg-6">
                <div class="kz-pay-card">
                    <div class="kz-pay-card-head">
                        <div>
                            <span class="kz-pay-method-tag">Method 1</span>
                            <h2 class="kz-pay-card-title">Instant Online Payment</h2>
                        </div>
                        <span class="kz-pay-pill kz-pay-pill-gateway">Razorpay</span>
                    </div>

                    <p class="kz-pay-lead">
                        Enter traveler details and pay instantly using Credit/Debit Cards, UPI apps, or NetBanking.
                    </p>

                    <form id="kzOnlinePayForm"
                          data-gateway-url="{{ $gatewayUrl }}"
                          data-razorpay-key="{{ $razorpayKey }}"
                          data-order-url="{{ route('home.payments.razorpay.order') }}"
                          data-verify-url="{{ route('home.payments.razorpay.verify') }}"
                          data-csrf="{{ csrf_token() }}"
                          data-brand-name="{{ $brandName }}">
                        <div class="mb-3">
                            <label class="kz-pay-label" for="payFullName">Full Name *</label>
                            <input type="text" id="payFullName" class="kz-pay-input" placeholder="e.g. Aarav Sharma" required>
                        </div>

                        <div class="row g-2 mb-3">
                            <div class="col-sm-6">
                                <label class="kz-pay-label" for="payPhone">Phone / WhatsApp *</label>
                                <input type="tel" id="payPhone" class="kz-pay-input" placeholder="+91 98765 43210" required>
                            </div>
                            <div class="col-sm-6">
                                <label class="kz-pay-label" for="payEmail">Email Address *</label>
                                <input type="email" id="payEmail" class="kz-pay-input" placeholder="name@example.com" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="kz-pay-label" for="payRef">Tour Package / Booking Reference</label>
                            <input type="text" id="payRef" class="kz-pay-input" placeholder="e.g. Kashmir 4N/5D Tour Advance">
                        </div>

                        <div class="mb-3">
                            <label class="kz-pay-label" for="payAmount">Payment Amount (₹ INR) *</label>
                            <div class="kz-amt-presets">
                                <button type="button" class="kz-amt-chip active" data-amt="5000">₹5,000</button>
                                <button type="button" class="kz-amt-chip" data-amt="10000">₹10,000</button>
                                <button type="button" class="kz-amt-chip" data-amt="25000">₹25,000</button>
                                <button type="button" class="kz-amt-chip" data-amt="50000">₹50,000</button>
                            </div>
                            <div class="kz-amt-input-wrap">
                                <span class="kz-amt-currency">₹</span>
                                <input type="number" id="payAmount" class="kz-pay-input" min="1" value="5000" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="kz-pay-label" for="payNotes">Additional Notes (Optional)</label>
                            <textarea id="payNotes" class="kz-pay-input" rows="2" placeholder="Any special requests or instructions..."></textarea>
                        </div>

                        <div class="kz-pay-trust-strip">
                            <span><i class="fas fa-lock"></i> 256-Bit SSL Encrypted</span>
                            <span><i class="fas fa-credit-card"></i> Cards &amp; UPI Accepted</span>
                            <span><i class="fas fa-check-circle"></i> Instant E-Receipt</span>
                        </div>

                        <div id="kzPayFeedback" class="alert alert-success small py-2 px-3 mt-2 mb-2 d-none"></div>

                        <button type="submit" class="kz-pay-submit-btn mt-2" id="kzPaySubmitBtn">
                            <i class="fas fa-shield-alt"></i>
                            <span id="kzPayBtnLabel">Pay ₹5,000 via Razorpay</span>
                        </button>

                        @if(empty($razorpayKey) && str_contains(strtolower((string)$gatewayUrl), 'razorpay.me'))
                        <div class="text-center text-muted mt-2" style="font-size: 11px;">
                            Amount is copied automatically — simply paste it on Razorpay if it opens at ₹0.
                        </div>
                        @endif
                    </form>
                </div>
            </div>

            <!-- RIGHT: METHOD 2 (OFFLINE BANK & UPI DETAILS) -->
            <div class="col-lg-6">
                <div class="kz-pay-card">
                    <div class="kz-pay-card-head">
                        <div>
                            <span class="kz-pay-method-tag">Method 2 (Offline &amp; UPI)</span>
                            <h2 class="kz-pay-card-title">Payment Details</h2>
                        </div>
                        <span class="kz-pay-pill kz-pay-pill-offline">
                            <i class="fas fa-university"></i> Bank &amp; UPI
                        </span>
                    </div>

                    <div class="row g-3 mt-1 mb-3">
                        <div class="col-md-7">
                            @if($bankOptions->isNotEmpty())
                                @foreach($bankOptions as $idx => $bank)
                                <div class="kz-pay-bank-box">
                                    <h3 class="kz-pay-box-title">
                                        {{ $bankOptions->count() > 1 ? ($idx + 1) . '. ' . $bank->title : '1. Account Transfer:' }}
                                    </h3>
                                    @if(!empty($bank->account_holder))
                                    <div class="kz-bank-row">
                                        <span class="kz-bank-k">A/C NAME:</span>
                                        <span class="kz-bank-v">{{ $bank->account_holder }}</span>
                                    </div>
                                    @endif
                                    @if(!empty($bank->bank_name))
                                    <div class="kz-bank-row">
                                        <span class="kz-bank-k">Bank Name:</span>
                                        <span class="kz-bank-v">{{ $bank->bank_name }}</span>
                                    </div>
                                    @endif
                                    @if(!empty($bank->branch_name))
                                    <div class="kz-bank-row">
                                        <span class="kz-bank-k">Branch:</span>
                                        <span class="kz-bank-v">{{ $bank->branch_name }}</span>
                                    </div>
                                    @endif
                                    @if(!empty($bank->account_number))
                                    <div class="kz-bank-row">
                                        <span class="kz-bank-k">A/C Number:</span>
                                        <span class="kz-bank-v-wrap">
                                            <span class="kz-bank-v">{{ $bank->account_number }}</span>
                                            <button type="button" class="kz-copy-btn" data-copy="{{ $bank->account_number }}">Copy</button>
                                        </span>
                                    </div>
                                    @endif
                                    @if(!empty($bank->ifsc_code))
                                    <div class="kz-bank-row">
                                        <span class="kz-bank-k">IFSC CODE:</span>
                                        <span class="kz-bank-v-wrap">
                                            <span class="kz-bank-v">{{ $bank->ifsc_code }}</span>
                                            <button type="button" class="kz-copy-btn" data-copy="{{ $bank->ifsc_code }}">Copy</button>
                                        </span>
                                    </div>
                                    @endif
                                </div>
                                @endforeach
                            @else
                                <div class="kz-pay-bank-box">
                                    <h3 class="kz-pay-box-title">1. Account Transfer:</h3>
                                    <p class="small text-muted mb-0">Bank transfer details will appear here once added in Admin → Payment Options.</p>
                                </div>
                            @endif

                            @if($upiOptions->isNotEmpty())
                                @foreach($upiOptions as $u)
                                    @if(!empty($u->upi_id))
                                    <div class="kz-upi-box">
                                        <div class="kz-upi-id-row">
                                            <span class="kz-bank-k">2. UPI IDs:</span>
                                            <span class="kz-upi-val">{{ $u->upi_id }}</span>
                                        </div>
                                        <button type="button" class="kz-copy-upi-btn" data-copy="{{ $u->upi_id }}">Copy UPI</button>
                                    </div>
                                    @endif
                                @endforeach
                            @endif

                            @if(isset($cardOptions) && $cardOptions->isNotEmpty())
                                @foreach($cardOptions as $card)
                                <div class="kz-pay-bank-box">
                                    <div class="d-flex align-items-center justify-content-between gap-2 mb-2">
                                        <h3 class="kz-pay-box-title mb-0">
                                            <i class="fas fa-credit-card text-gold me-1"></i> {{ $card->title }}
                                        </h3>
                                        @if(!empty($card->gateway_url))
                                            <a href="{{ $card->gateway_url }}" target="_blank" rel="noopener noreferrer" class="kz-copy-upi-btn text-decoration-none">
                                                Pay by Card
                                            </a>
                                        @endif
                                    </div>
                                    @if(!empty($card->accepted_cards))
                                    <div class="kz-upi-apps-strip mb-2">
                                        @foreach(array_filter(array_map('trim', explode(',', $card->accepted_cards))) as $cardBadge)
                                            <span class="kz-upi-app-tag">{{ $cardBadge }}</span>
                                        @endforeach
                                    </div>
                                    @endif
                                    @if(!empty($card->note))
                                    <div class="kz-pay-note-box mb-0">
                                        <strong>Note:</strong> {{ $card->note }}
                                    </div>
                                    @endif
                                </div>
                                @endforeach
                            @endif

                            @if(!empty($paymentNote) && (!isset($cardOptions) || $cardOptions->isEmpty()))
                            <div class="kz-pay-note-box">
                                <strong>Note:</strong> {{ $paymentNote }}
                            </div>
                            @endif

                            @if($upiOptions->isNotEmpty())
                            <div class="kz-upi-apps-strip">
                                <span class="kz-upi-app-tag">Paytm</span>
                                <span class="kz-upi-app-tag">PhonePe</span>
                                <span class="kz-upi-app-tag">G Pay</span>
                                <span class="kz-upi-app-tag">BHIM UPI</span>
                            </div>
                            @endif
                        </div>

                        <div class="col-md-5">
                            <div class="kz-qr-panel">
                                <span class="kz-scan-pill">SCAN &amp; PAY</span>
                                <div class="kz-qr-frame">
                                    @if($primaryUpi && !empty($primaryUpi->qr_code))
                                        <img src="{{ asset('storage/' . $primaryUpi->qr_code) }}" alt="UPI Scan QR Code">
                                    @else
                                        <div class="py-4 text-muted">
                                            <i class="fas fa-qrcode fa-4x opacity-50 mb-2"></i>
                                            <div class="small">Upload QR code in Admin</div>
                                        </div>
                                    @endif
                                </div>
                                @if($primaryUpi && !empty($primaryUpi->upi_id))
                                    <div class="kz-qr-upi-caption">
                                        UPI ID: <strong>{{ $primaryUpi->upi_id }}</strong>
                                    </div>
                                    <a id="kzOpenUpiAppBtn"
                                       href="upi://pay?pa={{ urlencode($primaryUpi->upi_id) }}&pn={{ urlencode($brandName) }}&cu=INR"
                                       data-upi="{{ $primaryUpi->upi_id }}"
                                       data-pn="{{ $brandName }}"
                                       class="kz-open-upi-btn">
                                        <i class="fas fa-mobile-alt"></i>
                                        <span>Open Installed UPI App</span>
                                    </a>
                                @endif
                            </div>
                        </div>
                    </div>

                    <div class="kz-pay-wa-confirm">
                        <p><strong>Transferred via Bank or UPI?</strong> Share your payment screenshot or UTR with our team for instant booking confirmation.</p>
                        <a href="https://wa.me/{{ $phoneRaw }}?text={{ urlencode('Hi Love Link Tour and Travels, I have made a payment and would like to share my UTR/screenshot for confirmation.') }}"
                           target="_blank"
                           rel="noopener noreferrer"
                           class="kz-pay-wa-btn">
                            <i class="fab fa-whatsapp fs-6"></i>
                            <span>Share on WhatsApp</span>
                        </a>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

@if(!empty($razorpayKey))
<script src="https://checkout.razorpay.com/v1/checkout.js" defer></script>
@endif

<script>
document.addEventListener('DOMContentLoaded', function () {
    const amountInput = document.getElementById('payAmount');
    const chips = document.querySelectorAll('.kz-amt-chip');
    const payBtnLabel = document.getElementById('kzPayBtnLabel');
    const openUpiBtn = document.getElementById('kzOpenUpiAppBtn');
    const payForm = document.getElementById('kzOnlinePayForm');
    const feedbackEl = document.getElementById('kzPayFeedback');

    function formatInr(val) {
        const num = parseInt(val, 10);
        return isNaN(num) || num <= 0 ? '0' : num.toLocaleString('en-IN');
    }

    function copyTextQuietly(val) {
        try {
            if (navigator.clipboard && navigator.clipboard.writeText) {
                navigator.clipboard.writeText(String(val));
            }
        } catch (e) {}
    }

    function syncAmount(val) {
        const clean = Math.max(1, parseInt(val, 10) || 5000);
        if (payBtnLabel) {
            payBtnLabel.textContent = 'Pay ₹' + formatInr(clean) + ' via Razorpay';
        }
        chips.forEach(c => {
            c.classList.toggle('active', parseInt(c.dataset.amt, 10) === clean);
        });
        if (openUpiBtn) {
            const pa = openUpiBtn.dataset.upi;
            const pn = openUpiBtn.dataset.pn || 'Love Link';
            openUpiBtn.href = 'upi://pay?pa=' + encodeURIComponent(pa) + '&pn=' + encodeURIComponent(pn) + '&am=' + clean + '&cu=INR';
        }
    }

    chips.forEach(chip => {
        chip.addEventListener('click', function () {
            amountInput.value = this.dataset.amt;
            syncAmount(this.dataset.amt);
        });
    });

    if (amountInput) {
        amountInput.addEventListener('input', function () {
            syncAmount(this.value);
        });
    }

    if (payForm) {
        payForm.addEventListener('submit', async function (e) {
            e.preventDefault();
            const rzpKey = (payForm.dataset.razorpayKey || '').trim();
            const orderUrl = (payForm.dataset.orderUrl || '').trim();
            const verifyUrl = (payForm.dataset.verifyUrl || '').trim();
            const csrfToken = (payForm.dataset.csrf || '').trim();
            const baseUrl = (payForm.dataset.gatewayUrl || 'https://razorpay.me/@lovelinktours').trim();
            const brand = payForm.dataset.brandName || 'Love Link Tour and Travels';
            const fullName = (document.getElementById('payFullName')?.value || '').trim();
            const phone = (document.getElementById('payPhone')?.value || '').trim();
            const email = (document.getElementById('payEmail')?.value || '').trim();
            const bookingRef = (document.getElementById('payRef')?.value || 'Tour Booking Advance').trim();
            const notesVal = (document.getElementById('payNotes')?.value || '').trim();
            const submitBtn = document.getElementById('kzPaySubmitBtn');
            const amt = Math.max(1, parseInt(amountInput.value, 10) || 0);

            // 1. Razorpay Standard Checkout (creates server order + prefills exact INR amount & customer details)
            if (rzpKey && typeof window.Razorpay === 'function') {
                let orderId = null;
                let checkoutAmount = amt * 100;
                const origBtnHtml = submitBtn ? submitBtn.innerHTML : '';

                if (submitBtn) {
                    submitBtn.disabled = true;
                    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> <span>Opening Razorpay Checkout...</span>';
                }

                try {
                    if (orderUrl) {
                        const orderRes = await fetch(orderUrl, {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': csrfToken
                            },
                            body: JSON.stringify({
                                amount: amt,
                                name: fullName,
                                email: email,
                                phone: phone,
                                booking_reference: bookingRef,
                                notes: notesVal
                            })
                        });
                        if (orderRes.ok) {
                            const orderData = await orderRes.json();
                            if (orderData && orderData.ok) {
                                orderId = orderData.order_id || null;
                                checkoutAmount = orderData.amount || checkoutAmount;
                            }
                        }
                    }
                } catch (err) {
                    // Graceful fallback to direct client-side Checkout amount if order API is unreachable
                } finally {
                    if (submitBtn) {
                        submitBtn.disabled = false;
                        submitBtn.innerHTML = origBtnHtml;
                    }
                }

                const options = {
                    key: rzpKey,
                    amount: checkoutAmount,
                    currency: 'INR',
                    name: brand,
                    description: bookingRef,
                    prefill: {
                        name: fullName,
                        email: email,
                        contact: phone
                    },
                    notes: {
                        booking_reference: bookingRef,
                        notes: notesVal
                    },
                    theme: { color: '#072355' },
                    handler: async function (response) {
                        let verifiedLabel = 'Payment Successful!';
                        let redirectUrl = '';
                        if (verifyUrl) {
                            try {
                                const verRes = await fetch(verifyUrl, {
                                    method: 'POST',
                                    headers: {
                                        'Content-Type': 'application/json',
                                        'Accept': 'application/json',
                                        'X-CSRF-TOKEN': csrfToken
                                    },
                                    body: JSON.stringify({
                                        razorpay_payment_id: response.razorpay_payment_id || '',
                                        razorpay_order_id: response.razorpay_order_id || '',
                                        razorpay_signature: response.razorpay_signature || '',
                                        amount: amt,
                                        name: fullName,
                                        email: email,
                                        phone: phone,
                                        booking_reference: bookingRef,
                                        notes: notesVal
                                    })
                                });
                                if (verRes.ok) {
                                    const verData = await verRes.json();
                                    if (verData && verData.verified) {
                                        verifiedLabel = 'Payment Verified Successfully!';
                                    }
                                    if (verData && verData.redirect_url) {
                                        redirectUrl = verData.redirect_url;
                                    }
                                }
                            } catch (err) {}
                        }
                        if (feedbackEl) {
                            feedbackEl.classList.remove('d-none');
                            feedbackEl.innerHTML = '<strong>' + verifiedLabel + '</strong> Redirecting to your receipt...';
                        }
                        if (redirectUrl) {
                            window.location.href = redirectUrl;
                        }
                    }
                };
                if (orderId) {
                    options.order_id = orderId;
                }

                const rzp = new window.Razorpay(options);
                rzp.open();
                return;
            }

            // 2. Expanded Razorpay Payment Page (pages.razorpay.com supports query prefill)
            if (baseUrl.includes('pages.razorpay.com')) {
                const sep = baseUrl.includes('?') ? '&' : '?';
                const params = new URLSearchParams({ amount: String(amt) });
                if (email) params.set('email', email);
                if (phone) params.set('phone', phone);
                window.open(baseUrl + sep + params.toString(), '_blank', 'noopener,noreferrer');
                return;
            }

            // 3. Static razorpay.me/@handle link (does not support URL amount prefill)
            copyTextQuietly(amt);
            if (feedbackEl) {
                feedbackEl.classList.remove('d-none');
                feedbackEl.innerHTML = 'Amount <strong>₹' + formatInr(amt) + '</strong> copied to clipboard — paste it on Razorpay if needed.';
            }
            window.open(baseUrl, '_blank', 'noopener,noreferrer');
        });
    }

    document.querySelectorAll('[data-copy]').forEach(btn => {
        btn.addEventListener('click', function () {
            const val = this.getAttribute('data-copy');
            const origText = this.textContent;
            if (navigator.clipboard && navigator.clipboard.writeText) {
                navigator.clipboard.writeText(val);
            } else {
                const ta = document.createElement('textarea');
                ta.value = val;
                document.body.appendChild(ta);
                ta.select();
                document.execCommand('copy');
                document.body.removeChild(ta);
            }
            this.classList.add('copied');
            this.textContent = 'Copied!';
            setTimeout(() => {
                this.classList.remove('copied');
                this.textContent = origText;
            }, 1500);
        });
    });
});
</script>
@endsection
