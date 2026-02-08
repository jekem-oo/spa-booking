@extends('layouts.app')

@section('title', 'Riwayat Booking')

@section('content')
<div class="container py-5">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h4 class="mb-0"><i class="bi bi-calendar-check"></i> Riwayat Booking</h4>
                <a href="{{ route('landing') }}" class="btn btn-primary">
                    <i class="bi bi-plus-circle"></i> Booking Baru
                </a>
            </div>

            <div class="card">
                <div class="card-body p-0">
                    @if($bookings->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead>
                                    <tr>
                                        <th>Order ID</th>
                                        <th>Layanan</th>
                                        <th>Terapis</th>
                                        <th>Tanggal & Jam</th>
                                        <th>Total</th>
                                        <th>Status</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($bookings as $booking)
                                    <tr>
                                        <td>
                                            <small class="text-muted">{{ $booking->payment->order_id ?? '-' }}</small>
                                        </td>
                                        <td>
                                            <strong>{{ $booking->service->name }}</strong><br>
                                            <small class="text-muted">{{ $booking->service->formatted_duration }}</small>
                                        </td>
                                        <td>{{ $booking->therapist->name }}</td>
                                        <td>
                                            <i class="bi bi-calendar"></i> {{ $booking->formatted_date }}<br>
                                            <i class="bi bi-clock"></i> {{ $booking->formatted_time }}
                                        </td>
                                        <td>
                                            <strong class="text-success">
                                                {{ $booking->payment->formatted_amount ?? $booking->service->formatted_price }}
                                            </strong>
                                        </td>
                                        <td>
                                            <span class="badge bg-{{ $booking->status_badge }}">
                                                {{ $booking->status_label }}
                                            </span>
                                        </td>
                                        <td>
                                            <a href="{{ route('customer.booking.detail', $booking->id) }}" class="btn btn-sm btn-primary">
                                                <i class="bi bi-eye"></i> Detail
                                            </a>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <div class="p-3">
                            {{ $bookings->links() }}
                        </div>
                    @else
                        <div class="text-center py-5">
                            <i class="bi bi-calendar-x" style="font-size: 4rem; color: var(--text-muted);"></i>
                            <h5 class="mt-3 text-muted">Belum Ada Booking</h5>
                            <p class="text-muted">Anda belum pernah melakukan booking layanan.</p>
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
