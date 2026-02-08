@extends('layouts.app')

@section('title', 'Semua Booking')

@section('content')
<div class="container py-5">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h4 class="mb-0"><i class="bi bi-calendar-check"></i> Semua Booking</h4>
                <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-primary">
                    <i class="bi bi-arrow-left"></i> Kembali
                </a>
            </div>

            <div class="card">
                <div class="card-body p-0">
                    @if($bookings->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Pelanggan</th>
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
                                        <td>#{{ $booking->id }}</td>
                                        <td>{{ $booking->user->name }}</td>
                                        <td>{{ $booking->service->name }}</td>
                                        <td>{{ $booking->therapist->name }}</td>
                                        <td>
                                            {{ $booking->formatted_date }}<br>
                                            <small class="text-muted">{{ $booking->formatted_time }}</small>
                                        </td>
                                        <td>{{ $booking->payment->formatted_amount ?? $booking->service->formatted_price }}</td>
                                        <td>
                                            <span class="badge bg-{{ $booking->status_badge }}">
                                                {{ $booking->status_label }}
                                            </span>
                                        </td>
                                        <td>
                                            <a href="{{ route('admin.bookings.detail', $booking->id) }}" class="btn btn-sm btn-primary">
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
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
