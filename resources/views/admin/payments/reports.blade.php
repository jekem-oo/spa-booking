@extends('layouts.app')

@section('title', 'Laporan Pembayaran')

@section('content')
<div class="container py-5">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h4 class="mb-0"><i class="bi bi-cash-stack"></i> Laporan Pembayaran</h4>
                <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-primary">
                    <i class="bi bi-arrow-left"></i> Kembali
                </a>
            </div>

            <!-- Summary Cards -->
            <div class="row g-4 mb-4">
                <div class="col-md-4">
                    <div class="stats-card">
                        <div class="stats-icon bg-success text-white">
                            <i class="bi bi-cash"></i>
                        </div>
                        <div class="stats-number">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</div>
                        <div class="stats-label">Total Pendapatan</div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="stats-card">
                        <div class="stats-icon bg-warning text-dark">
                            <i class="bi bi-hourglass-split"></i>
                        </div>
                        <div class="stats-number">Rp {{ number_format($totalPending, 0, ',', '.') }}</div>
                        <div class="stats-label">Menunggu Pembayaran</div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="stats-card">
                        <div class="stats-icon bg-info text-white">
                            <i class="bi bi-calendar-month"></i>
                        </div>
                        <div class="stats-number">Rp {{ number_format($monthlyRevenue, 0, ',', '.') }}</div>
                        <div class="stats-label">Pendapatan Bulan Ini</div>
                    </div>
                </div>
            </div>

            <!-- Payments Table -->
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0"><i class="bi bi-receipt"></i> Riwayat Pembayaran</h5>
                </div>
                <div class="card-body p-0">
                    @if($payments->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead>
                                    <tr>
                                        <th>Order ID</th>
                                        <th>Pelanggan</th>
                                        <th>Layanan</th>
                                        <th>Metode</th>
                                        <th>Jumlah</th>
                                        <th>Status</th>
                                        <th>Tanggal</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($payments as $payment)
                                    <tr>
                                        <td><small>{{ $payment->order_id }}</small></td>
                                        <td>{{ $payment->booking->user->name }}</td>
                                        <td>{{ $payment->booking->service->name }}</td>
                                        <td>{{ $payment->method_label }}</td>
                                        <td>{{ $payment->formatted_amount }}</td>
                                        <td>
                                            <span class="badge bg-{{ $payment->status_badge }}">
                                                {{ $payment->status_label }}
                                            </span>
                                        </td>
                                        <td>
                                            @if($payment->paid_at)
                                                {{ $payment->paid_at->format('d/m/Y H:i') }}
                                            @else
                                                <span class="text-muted">-</span>
                                            @endif
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <div class="p-3">
                            {{ $payments->links() }}
                        </div>
                    @else
                        <div class="text-center py-5">
                            <i class="bi bi-receipt" style="font-size: 4rem; color: var(--text-muted);"></i>
                            <h5 class="mt-3 text-muted">Belum Ada Pembayaran</h5>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
