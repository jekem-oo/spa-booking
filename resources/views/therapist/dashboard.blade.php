@extends('layouts.app')

@section('title', 'Dashboard Terapis')

@section('content')
<div class="container py-5">
    <!-- Welcome Section -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card bg-gradient text-white" style="background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-dark) 100%);">
                <div class="card-body p-4">
                    <h4 class="mb-1">Selamat Datang, {{ auth()->user()->name }}!</h4>
                    <p class="mb-0 opacity-75">Kelola jadwal dan booking layanan Anda.</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="row g-4 mb-4">
        <div class="col-md-3">
            <div class="stats-card">
                <div class="stats-icon bg-warning text-dark">
                    <i class="bi bi-hourglass-split"></i>
                </div>
                <div class="stats-number">{{ $pendingBookings }}</div>
                <div class="stats-label">Menunggu Konfirmasi</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stats-card">
                <div class="stats-icon bg-primary text-white">
                    <i class="bi bi-check-circle"></i>
                </div>
                <div class="stats-number">{{ $confirmedBookings }}</div>
                <div class="stats-label">Dikonfirmasi</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stats-card">
                <div class="stats-icon bg-success text-white">
                    <i class="bi bi-calendar-check"></i>
                </div>
                <div class="stats-number">{{ $completedBookings }}</div>
                <div class="stats-label">Selesai</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stats-card">
                <div class="stats-icon bg-info text-white">
                    <i class="bi bi-calendar-day"></i>
                </div>
                <div class="stats-number">{{ $todayBookings->count() }}</div>
                <div class="stats-label">Booking Hari Ini</div>
            </div>
        </div>
    </div>

    <!-- Today's Bookings -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><i class="bi bi-calendar-day"></i> Booking Hari Ini</h5>
                    <a href="{{ route('therapist.bookings') }}" class="btn btn-sm btn-light">
                        Lihat Semua <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
                <div class="card-body p-0">
                    @if($todayBookings->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead>
                                    <tr>
                                        <th>Jam</th>
                                        <th>Pelanggan</th>
                                        <th>Layanan</th>
                                        <th>Status</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($todayBookings as $booking)
                                    <tr>
                                        <td>
                                            <strong>{{ $booking->formatted_time }}</strong>
                                        </td>
                                        <td>{{ $booking->user->name }}</td>
                                        <td>
                                            {{ $booking->service->name }}<br>
                                            <small class="text-muted">{{ $booking->service->formatted_duration }}</small>
                                        </td>
                                        <td>
                                            <span class="badge bg-{{ $booking->status_badge }}">
                                                {{ $booking->status_label }}
                                            </span>
                                        </td>
                                        <td>
                                            <a href="{{ route('therapist.booking.detail', $booking->id) }}" class="btn btn-sm btn-primary">
                                                <i class="bi bi-eye"></i> Detail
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
                            <p class="mt-3 text-muted">Tidak ada booking untuk hari ini.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
