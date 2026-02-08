@extends('layouts.app')

@section('title', 'Detail Booking')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <nav aria-label="breadcrumb" class="mb-4">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('admin.bookings') }}">Semua Booking</a></li>
                    <li class="breadcrumb-item active">Detail Booking</li>
                </ol>
            </nav>

            <!-- Booking Status -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0"><i class="bi bi-info-circle"></i> Status Booking</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <span class="text-muted">Status Booking:</span>
                                <span class="badge bg-{{ $booking->status_badge }} fs-6">
                                    {{ $booking->status_label }}
                                </span>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <span class="text-muted">Status Pembayaran:</span>
                                <span class="badge bg-{{ $booking->payment->status_badge ?? 'secondary' }}">
                                    {{ $booking->payment->status_label ?? '-' }}
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Customer Info -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0"><i class="bi bi-person"></i> Informasi Pelanggan</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <label class="text-muted">Nama</label>
                            <p class="mb-0 fw-bold">{{ $booking->user->name }}</p>
                        </div>
                        <div class="col-md-6">
                            <label class="text-muted">Email</label>
                            <p class="mb-0">{{ $booking->user->email }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Service Details -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0"><i class="bi bi-calendar-check"></i> Detail Layanan</h5>
                </div>
                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="text-muted">Layanan</label>
                            <p class="mb-0 fw-bold">{{ $booking->service->name }}</p>
                        </div>
                        <div class="col-md-6">
                            <label class="text-muted">Durasi</label>
                            <p class="mb-0">{{ $booking->service->formatted_duration }}</p>
                        </div>
                    </div>

                    <hr>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="text-muted">Terapis</label>
                            <p class="mb-0 fw-bold">{{ $booking->therapist->name }}</p>
                        </div>
                        <div class="col-md-6">
                            <label class="text-muted">Spesialisasi</label>
                            <p class="mb-0">{{ $booking->therapist->specialization }}</p>
                        </div>
                    </div>

                    <hr>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="text-muted">Tanggal</label>
                            <p class="mb-0 fw-bold">
                                <i class="bi bi-calendar"></i> {{ $booking->formatted_date }}
                            </p>
                        </div>
                        <div class="col-md-6">
                            <label class="text-muted">Jam</label>
                            <p class="mb-0 fw-bold">
                                <i class="bi bi-clock"></i> {{ $booking->formatted_time }}
                            </p>
                        </div>
                    </div>

                    @if($booking->notes)
                        <hr>
                        <div class="mb-0">
                            <label class="text-muted">Catatan</label>
                            <p class="mb-0">{{ $booking->notes }}</p>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Payment Info -->
            @if($booking->payment)
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0"><i class="bi bi-credit-card"></i> Informasi Pembayaran</h5>
                </div>
                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="text-muted">Order ID</label>
                            <p class="mb-0 fw-bold">{{ $booking->payment->order_id }}</p>
                        </div>
                        <div class="col-md-6">
                            <label class="text-muted">Metode Pembayaran</label>
                            <p class="mb-0">{{ $booking->payment->method_label }}</p>
                        </div>
                    </div>

                    <hr>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="text-muted">Total Pembayaran</label>
                            <p class="mb-0 fw-bold text-success fs-5">{{ $booking->payment->formatted_amount }}</p>
                        </div>
                        <div class="col-md-6">
                            <label class="text-muted">Status</label>
                            <p class="mb-0">
                                <span class="badge bg-{{ $booking->payment->status_badge }}">
                                    {{ $booking->payment->status_label }}
                                </span>
                            </p>
                        </div>
                    </div>

                    @if($booking->payment->paid_at)
                        <hr>
                        <div class="mb-0">
                            <label class="text-muted">Dibayar Pada</label>
                            <p class="mb-0 fw-bold">
                                <i class="bi bi-check-circle-fill text-success"></i>
                                {{ $booking->payment->paid_at->format('d F Y H:i') }}
                            </p>
                        </div>
                    @endif
                </div>
            </div>
            @endif

            <!-- Actions -->
            <div class="d-flex gap-2 justify-content-between">
                <a href="{{ route('admin.bookings') }}" class="btn btn-outline-primary">
                    <i class="bi bi-arrow-left"></i> Kembali
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
