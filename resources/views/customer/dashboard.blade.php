@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="container py-5">
    <!-- Welcome Section -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card bg-gradient text-white" style="background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-dark) 100%);">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h4 class="mb-1">Selamat Datang, {{ auth()->user()->name }}!</h4>
                            <p class="mb-0 opacity-75">Kelola booking dan lihat riwayat layanan Anda.</p>
                        </div>
                        <a href="{{ route('landing') }}" class="btn btn-light">
                            <i class="bi bi-plus-circle"></i> Booking Baru
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="row g-4 mb-4">
        <div class="col-md-4">
            <div class="stats-card">
                <div class="stats-icon bg-primary text-white">
                    <i class="bi bi-calendar-check"></i>
                </div>
                <div class="stats-number">{{ $totalBookings }}</div>
                <div class="stats-label">Total Booking</div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stats-card">
                <div class="stats-icon bg-success text-white">
                    <i class="bi bi-check-circle"></i>
                </div>
                <div class="stats-number">{{ $completedBookings }}</div>
                <div class="stats-label">Layanan Selesai</div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stats-card">
                <div class="stats-icon bg-warning text-dark">
                    <i class="bi bi-hourglass-split"></i>
                </div>
                <div class="stats-number">{{ $upcomingBookings->count() }}</div>
                <div class="stats-label">Booking Aktif</div>
            </div>
        </div>
    </div>

    <!-- Upcoming Bookings -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><i class="bi bi-calendar"></i> Booking Mendatang</h5>
                    <a href="{{ route('customer.bookings') }}" class="btn btn-sm btn-light">
                        Lihat Semua <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
                <div class="card-body p-0">
                    @if($upcomingBookings->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead>
                                    <tr>
                                        <th>Layanan</th>
                                        <th>Terapis</th>
                                        <th>Tanggal & Jam</th>
                                        <th>Status</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($upcomingBookings as $booking)
                                    <tr>
                                        <td>
                                            <strong>{{ $booking->service->name }}</strong><br>
                                            <small class="text-muted">{{ $booking->service->formatted_price }}</small>
                                        </td>
                                        <td>{{ $booking->therapist->name }}</td>
                                        <td>
                                            <i class="bi bi-calendar"></i> {{ $booking->formatted_date }}<br>
                                            <i class="bi bi-clock"></i> {{ $booking->formatted_time }}
                                        </td>
                                        <td>
                                            <span class="badge bg-{{ $booking->status_badge }}">
                                                {{ $booking->status_label }}
                                            </span>
                                            @if($booking->payment)
                                                <br><small class="text-muted">{{ $booking->payment->status_label }}</small>
                                            @endif
                                        </td>
                                        <td>
                                            <a href="{{ route('customer.booking.detail', $booking->id) }}" class="btn btn-sm btn-primary">
                                                <i class="bi bi-eye"></i>
                                            </a>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center py-5">
                            <i class="bi bi-calendar-x" style="font-size: 3rem; color: var(--text-muted);"></i>
                            <p class="mt-3 text-muted">Belum ada booking mendatang.</p>
                            <a href="{{ route('landing') }}" class="btn btn-primary">
                                <i class="bi bi-plus-circle"></i> Booking Sekarang
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
