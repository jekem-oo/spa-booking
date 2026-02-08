@extends('layouts.app')

@section('title', 'Daftar Booking')

@section('content')
<div class="container py-5">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h4 class="mb-0"><i class="bi bi-calendar-check"></i> Daftar Booking</h4>
                <a href="{{ route('therapist.dashboard') }}" class="btn btn-outline-primary">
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
                                        <th>Tanggal</th>
                                        <th>Jam</th>
                                        <th>Pelanggan</th>
                                        <th>Layanan</th>
                                        <th>Status</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($bookings as $booking)
                                    <tr>
                                        <td>{{ $booking->formatted_date }}</td>
                                        <td>{{ $booking->formatted_time }}</td>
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

                        <div class="p-3">
                            {{ $bookings->links() }}
                        </div>
                    @else
                        <div class="text-center py-5">
                            <i class="bi bi-calendar-x" style="font-size: 4rem; color: var(--text-muted);"></i>
                            <h5 class="mt-3 text-muted">Belum Ada Booking</h5>
                            <p class="text-muted">Anda belum memiliki booking yang sudah dibayar.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
