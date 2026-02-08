@extends('layouts.app')

@section('title', 'Jadwal Saya')

@section('content')
<div class="container py-5">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h4 class="mb-0"><i class="bi bi-clock"></i> Jadwal Kerja Saya</h4>
                <a href="{{ route('therapist.dashboard') }}" class="btn btn-outline-primary">
                    <i class="bi bi-arrow-left"></i> Kembali
                </a>
            </div>

            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0"><i class="bi bi-calendar-week"></i> Jadwal Mingguan</h5>
                </div>
                <div class="card-body p-0">
                    @if($schedules->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead>
                                    <tr>
                                        <th>Hari</th>
                                        <th>Jam Mulai</th>
                                        <th>Jam Selesai</th>
                                        <th>Durasi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($schedules as $schedule)
                                    <tr>
                                        <td>
                                            <strong>{{ $schedule->day }}</strong>
                                        </td>
                                        <td>{{ substr($schedule->start_time, 0, 5) }}</td>
                                        <td>{{ substr($schedule->end_time, 0, 5) }}</td>
                                        <td>
                                            @php
                                                $start = \Carbon\Carbon::parse($schedule->start_time);
                                                $end = \Carbon\Carbon::parse($schedule->end_time);
                                                $duration = $start->diffInHours($end);
                                            @endphp
                                            {{ $duration }} jam
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center py-5">
                            <i class="bi bi-calendar-x" style="font-size: 3rem; color: var(--text-muted);"></i>
                            <p class="mt-3 text-muted">Belum ada jadwal yang ditetapkan.</p>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Info Card -->
            <div class="card mt-4">
                <div class="card-body">
                    <h6 class="mb-3"><i class="bi bi-info-circle"></i> Informasi</h6>
                    <ul class="mb-0">
                        <li>Jadwal kerja Anda ditetapkan oleh admin.</li>
                        <li>Pelanggan hanya dapat booking pada jam kerja Anda.</li>
                        <li>Booking dilakukan per jam (interval 1 jam).</li>
                        <li>Jika ada perubahan jadwal, silakan hubungi admin.</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
