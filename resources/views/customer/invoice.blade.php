@extends('layouts.app')

@section('title', 'Struk Pembayaran')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-6">

            <div class="card">
                <div class="card-header text-center">
                    <h4 class="mb-0">
                        <i class="bi bi-receipt"></i> Struk Pembayaran
                    </h4>
                </div>

                <div class="card-body p-4">

                    {{-- STATUS --}}
                    <div class="text-center mb-4">
                        @if($booking->payment->status === 'paid')
                            <span class="badge bg-success fs-6">
                                <i class="bi bi-check-circle"></i> LUNAS
                            </span>
                        @else
                            <span class="badge bg-warning text-dark fs-6">
                                <i class="bi bi-hourglass-split"></i>
                                Menunggu Konfirmasi Pembayaran
                            </span>
                        @endif
                    </div>

                    {{-- DETAIL STRUK --}}
                    <ul class="list-group mb-4">
                        <li class="list-group-item d-flex justify-content-between">
                            <span>Order ID</span>
                            <strong>{{ $booking->payment->order_id }}</strong>
                        </li>
                        <li class="list-group-item d-flex justify-content-between">
                            <span>Layanan</span>
                            <strong>{{ $booking->service->name }}</strong>
                        </li>
                        <li class="list-group-item d-flex justify-content-between">
                            <span>Terapis</span>
                            <strong>{{ $booking->therapist->user->name }}</strong>
                        </li>
                        <li class="list-group-item d-flex justify-content-between">
                            <span>Tanggal & Jam</span>
                            <strong>
                                {{ \Carbon\Carbon::parse($booking->booking_date)->format('d M Y') }}
                                {{ $booking->booking_time }}
                            </strong>
                        </li>
                        <li class="list-group-item d-flex justify-content-between">
                            <span>Total Pembayaran</span>
                            <strong class="text-success">
                                {{ $booking->payment->formatted_amount }}
                            </strong>
                        </li>
                        <li class="list-group-item d-flex justify-content-between">
                            <span>Metode Pembayaran</span>
                            <strong>
                                {{ $booking->payment->payment_method ?? '-' }}
                            </strong>
                        </li>
                    </ul>

                    {{-- TOMBOL (STYLE SAMA DENGAN PAYMENT) --}}
                    <div class="d-grid gap-2">
                        <a href="{{ route('customer.dashboard') }}"
                           class="btn btn-outline-secondary">
                            <i class="bi bi-arrow-left"></i> Kembali ke Dashboard
                        </a>
                    </div>

                </div>
            </div>

            {{-- AUTO REFRESH STATUS --}}
            @if($booking->payment->status !== 'paid')
            <div class="text-center mt-3 text-muted small">
                <i class="bi bi-arrow-clockwise"></i>
                Status akan diperbarui otomatis…
            </div>

            <script>
                setTimeout(() => location.reload(), 3000);
            </script>
            @endif

        </div>
    </div>
</div>
@endsection
