@extends('layouts.app')

@section('title', 'Pembayaran')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-6">
            <nav aria-label="breadcrumb" class="mb-4">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('customer.dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('customer.booking.detail', $booking->id) }}">Detail Booking</a></li>
                    <li class="breadcrumb-item active">Pembayaran</li>
                </ol>
            </nav>

            <div class="card">
                <div class="card-header text-center">
                    <h4 class="mb-0"><i class="bi bi-credit-card"></i> Pembayaran</h4>
                </div>
                <div class="card-body p-4">
                    <!-- Order Summary -->
                    <div class="alert alert-light border mb-4">
                        <h6 class="mb-3"><i class="bi bi-receipt"></i> Ringkasan Pesanan</h6>
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted">Order ID</span>
                            <strong>{{ $booking->payment->order_id }}</strong>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted">Layanan</span>
                            <strong>{{ $booking->service->name }}</strong>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted">Durasi</span>
                            <strong>{{ $booking->service->formatted_duration }}</strong>
                        </div>
                        <hr>
                        <div class="d-flex justify-content-between">
                            <span class="text-muted">Total Pembayaran</span>
                            <strong class="text-success fs-5">{{ $booking->payment->formatted_amount }}</strong>
                        </div>
                    </div>

                    <!-- Payment Methods -->
                    

                        <h6 class="mb-3"><i class="bi bi-wallet2"></i> Pilih Metode Pembayaran</h6>

                        <div class="mb-3">
                            <div class="form-check mb-2">
                                <input class="form-check-input" type="radio" name="payment_method" 
                                       id="transfer_bank" value="transfer_bank" checked>
                                <label class="form-check-label d-flex align-items-center" for="transfer_bank">
                                    <i class="bi bi-bank me-2 text-primary"></i>
                                    <div>
                                        <strong>Transfer Bank</strong>
                                        <small class="d-block text-muted">BCA, Mandiri, BNI, BRI</small>
                                    </div>
                                </label>
                            </div>

                            <div class="form-check mb-2">
                                <input class="form-check-input" type="radio" name="payment_method" 
                                       id="e_wallet" value="e_wallet">
                                <label class="form-check-label d-flex align-items-center" for="e_wallet">
                                    <i class="bi bi-phone me-2 text-success"></i>
                                    <div>
                                        <strong>E-Wallet</strong>
                                        <small class="d-block text-muted">GoPay, OVO, DANA, LinkAja</small>
                                    </div>
                                </label>
                            </div>

                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="payment_method" 
                                       id="cash" value="cash">
                                <label class="form-check-label d-flex align-items-center" for="cash">
                                    <i class="bi bi-cash me-2 text-warning"></i>
                                    <div>
                                        <strong>Tunai</strong>
                                        <small class="d-block text-muted">Bayar di tempat</small>
                                    </div>
                                </label>
                            </div>
                        </div>
                        <div class="alert alert-info">
                            <i class="bi bi-shield-lock"></i>
                            Pembayaran diproses secara aman melalui <strong>Midtrans</strong>.
                        </div>
                        <div class="d-grid gap-2">
                            <button type="button" id="pay-button" class="btn btn-success btn-lg">
                                <i class="bi bi-credit-card"></i> Bayar Sekarang
                            </button>

                            <a href="{{ route('customer.booking.detail', $booking->id) }}" class="btn btn-outline-secondary">
                                <i class="bi bi-arrow-left"></i> Kembali
                            </a>
                        </div>

                    
                </div>
            </div>

            <!-- Payment Instructions -->
            <div class="card mt-4">
                <div class="card-header">
                    <h6 class="mb-0"><i class="bi bi-info-circle"></i> Petunjuk Pembayaran</h6>
                </div>
                <div class="card-body">
                    <div class="accordion" id="paymentInstructions">
                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#transferInstructions">
                                    <i class="bi bi-bank me-2"></i> Transfer Bank
                                </button>
                            </h2>
                            <div id="transferInstructions" class="accordion-collapse collapse" data-bs-parent="#paymentInstructions">
                                <div class="accordion-body">
                                    <ol class="mb-0">
                                        <li>Pilih bank tujuan transfer</li>
                                        <li>Transfer sesuai nominal yang tertera</li>
                                        <li>Simpan bukti transfer</li>
                                        <li>Konfirmasi pembayaran Anda</li>
                                    </ol>
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#ewalletInstructions">
                                    <i class="bi bi-phone me-2"></i> E-Wallet
                                </button>
                            </h2>
                            <div id="ewalletInstructions" class="accordion-collapse collapse" data-bs-parent="#paymentInstructions">
                                <div class="accordion-body">
                                    <ol class="mb-0">
                                        <li>Buka aplikasi e-wallet Anda</li>
                                        <li>Pilih menu pembayaran/transfer</li>
                                        <li>Masukkan nominal yang tertera</li>
                                        <li>Konfirmasi pembayaran</li>
                                    </ol>
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#cashInstructions">
                                    <i class="bi bi-cash me-2"></i> Tunai
                                </button>
                            </h2>
                            <div id="cashInstructions" class="accordion-collapse collapse" data-bs-parent="#paymentInstructions">
                                <div class="accordion-body">
                                    <ol class="mb-0">
                                        <li>Datang ke lokasi spa</li>
                                        <li>Bayar di kasir sebelum treatment</li>
                                        <li>Simpan struk pembayaran</li>
                                    </ol>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<script src="https://app.sandbox.midtrans.com/snap/snap.js"
        data-client-key="{{ config('midtrans.client_key') }}"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const payBtn = document.getElementById('pay-button');

    if (!payBtn) {
        console.error('Pay button not found');
        return;
    }

    payBtn.addEventListener('click', function (e) {
        e.preventDefault();

        snap.pay('{{ $snapToken }}', {
            onSuccess: function () {
                window.location.replace(
                    "{{ route('customer.booking.invoice', $booking->id) }}"
                );
            },
            onPending: function () {
                window.location.replace(
                    "{{ route('customer.booking.invoice', $booking->id) }}"
                );
            },
            onError: function () {
                alert('Pembayaran gagal');
            }
        });
    });
});
</script>

@endsection
