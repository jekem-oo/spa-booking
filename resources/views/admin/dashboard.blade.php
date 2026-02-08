@extends('layouts.app')

@section('title', 'Dashboard Admin')

@section('content')
<div class="container py-5">
    <!-- Welcome Section -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card bg-gradient text-white" style="background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-dark) 100%);">
                <div class="card-body p-4">
                    <h4 class="mb-1">Selamat Datang, Administrator!</h4>
                    <p class="mb-0 opacity-75">Kelola layanan, terapis, dan monitoring booking.</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="row g-4 mb-4">
        <div class="col-md-4 col-lg-2">
            <div class="stats-card">
                <div class="stats-icon bg-primary text-white">
                    <i class="bi bi-basket"></i>
                </div>
                <div class="stats-number">{{ $totalServices }}</div>
                <div class="stats-label">Layanan</div>
            </div>
        </div>
        <div class="col-md-4 col-lg-2">
            <div class="stats-card">
                <div class="stats-icon bg-success text-white">
                    <i class="bi bi-people"></i>
                </div>
                <div class="stats-number">{{ $totalTherapists }}</div>
                <div class="stats-label">Terapis</div>
            </div>
        </div>
        <div class="col-md-4 col-lg-2">
            <div class="stats-card">
                <div class="stats-icon bg-info text-white">
                    <i class="bi bi-person"></i>
                </div>
                <div class="stats-number">{{ $totalCustomers }}</div>
                <div class="stats-label">Pelanggan</div>
            </div>
        </div>
        <div class="col-md-4 col-lg-2">
            <div class="stats-card">
                <div class="stats-icon bg-warning text-dark">
                    <i class="bi bi-calendar-check"></i>
                </div>
                <div class="stats-number">{{ $totalBookings }}</div>
                <div class="stats-label">Total Booking</div>
            </div>
        </div>
        <div class="col-md-4 col-lg-2">
            <div class="stats-card">
                <div class="stats-icon bg-danger text-white">
                    <i class="bi bi-calendar-day"></i>
                </div>
                <div class="stats-number">{{ $todayBookings }}</div>
                <div class="stats-label">Booking Hari Ini</div>
            </div>
        </div>
        <div class="col-md-4 col-lg-2">
            <div class="stats-card">
                <div class="stats-icon bg-secondary text-white">
                    <i class="bi bi-hourglass-split"></i>
                </div>
                <div class="stats-number">{{ $pendingPayments }}</div>
                <div class="stats-label">Menunggu Bayar</div>
            </div>
        </div>
    </div>

    <!-- Revenue Card -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0"><i class="bi bi-cash-stack"></i> Ringkasan Pendapatan</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="d-flex align-items-center">
                                <div class="stats-icon bg-success text-white me-3">
                                    <i class="bi bi-cash"></i>
                                </div>
                                <div>
                                    <h6 class="text-muted mb-1">Total Pendapatan</h6>
                                    <h4 class="mb-0 text-success">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</h4>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Bookings -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><i class="bi bi-calendar"></i> Booking Terbaru</h5>
                    <a href="{{ route('admin.bookings') }}" class="btn btn-sm btn-light">
                        Lihat Semua <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
                <div class="card-body p-0">
                    @if($recentBookings->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Pelanggan</th>
                                        <th>Layanan</th>
                                        <th>Terapis</th>
                                        <th>Tanggal</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($recentBookings as $booking)
                                    <tr>
                                        <td>#{{ $booking->id }}</td>
                                        <td>{{ $booking->user->name }}</td>
                                        <td>{{ $booking->service->name }}</td>
                                        <td>{{ $booking->therapist->name }}</td>
                                        <td>
                                            {{ $booking->formatted_date }}<br>
                                            <small class="text-muted">{{ $booking->formatted_time }}</small>
                                        </td>
                                        <td>
                                            <span class="badge bg-{{ $booking->status_badge }}">
                                                {{ $booking->status_label }}
                                            </span>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center py-5">
                            <i class="bi bi-calendar-x" style="font-size: 3rem; color: var(--text-muted);"></i>
                            <p class="mt-3 text-muted">Belum ada booking.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
