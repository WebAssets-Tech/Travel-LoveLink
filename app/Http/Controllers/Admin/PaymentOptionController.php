<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StorePaymentOptionRequest;
use App\Http\Requests\UpdatePaymentOptionRequest;
use App\Models\PaymentOption;
use App\Support\GalleryHelper;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class PaymentOptionController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('permission:view-payment-option|create-payment-option|edit-payment-option|delete-payment-option', ['only' => ['index', 'show']]);
        $this->middleware('permission:create-payment-option', ['only' => ['create', 'store']]);
        $this->middleware('permission:edit-payment-option', ['only' => ['edit', 'update']]);
        $this->middleware('permission:delete-payment-option', ['only' => ['destroy']]);
    }

    public function index(): View
    {
        return view('admin.payment-option.index', [
            'paymentOptions' => PaymentOption::orderBy('sort_order')->orderByDesc('id')->paginate(20),
        ]);
    }

    public function create(): View
    {
        return view('admin.payment-option.create');
    }

    public function store(StorePaymentOptionRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['sort_order'] = $data['sort_order'] ?? 0;
        $data['status'] = $request->boolean('status', true);

        try {
            if ($stored = GalleryHelper::storeSingleField($request, 'qr_code', 'payment_options')) {
                $data['qr_code'] = $stored;
            }
        } catch (\Throwable $e) {
            return redirect()->back()->withInput()->with('error', $e->getMessage());
        }

        PaymentOption::create($data);

        return redirect()->route('payment-option.index')
            ->withSuccess('Payment option added successfully.');
    }

    public function edit(PaymentOption $paymentOption): View
    {
        return view('admin.payment-option.edit', compact('paymentOption'));
    }

    public function update(UpdatePaymentOptionRequest $request, PaymentOption $paymentOption): RedirectResponse
    {
        $data = $request->validated();
        $data['sort_order'] = $data['sort_order'] ?? 0;
        $data['status'] = $request->boolean('status', true);

        if ($request->boolean('remove_qr_code') && !empty($paymentOption->qr_code)) {
            GalleryHelper::deletePath($paymentOption->qr_code);
            $data['qr_code'] = null;
        }

        try {
            if ($stored = GalleryHelper::storeSingleField($request, 'qr_code', 'payment_options', $paymentOption->qr_code)) {
                $data['qr_code'] = $stored;
            }
        } catch (\Throwable $e) {
            return redirect()->back()->withInput()->with('error', $e->getMessage());
        }

        unset($data['remove_qr_code']);
        $paymentOption->update($data);

        return redirect()->route('payment-option.index')
            ->withSuccess('Payment option updated successfully.');
    }

    public function destroy(PaymentOption $paymentOption): RedirectResponse
    {
        if (!empty($paymentOption->qr_code) && Storage::disk('public')->exists($paymentOption->qr_code)) {
            Storage::disk('public')->delete($paymentOption->qr_code);
        }

        $paymentOption->delete();

        return redirect()->route('payment-option.index')
            ->withSuccess('Payment option deleted successfully.');
    }
}
