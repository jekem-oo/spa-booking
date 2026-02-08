@extends('layouts.app')

@section('title', 'Kelola Terapis')

@section('content')
<div class="container py-5">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h4 class="mb-0"><i class="bi bi-people"></i> Kelola Terapis</h4>
                <a href="{{ route('admin.therapists.create') }}" class="btn btn-success">
                    <i class="bi bi-plus-circle"></i> Tambah Terapis
                </a>
            </div>

            @if(session('success'))
                <div class="alert alert-success">
                    <i class="bi bi-check-circle"></i> {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger">
                    <i class="bi bi-exclamation-circle"></i> {{ session('error') }}
                </div>
            @endif

            <div class="card">
                <div class="card-body p-0">
                    @if($therapists->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead>
                                    <tr>
                                        <th>Nama</th>
                                        <th>Spesialisasi</th>
                                        <th>Telepon</th>
                                        <th>Status</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($therapists as $therapist)
                                    <tr>
                                        <td>
                                            <strong>{{ $therapist->name }}</strong><br>
                                            <small class="text-muted">{{ $therapist->user->email }}</small>
                                        </td>
                                        <td>{{ $therapist->specialization }}</td>
                                        <td>{{ $therapist->phone }}</td>
                                        <td>
                                            @if($therapist->is_active)
                                                <span class="badge bg-success">Aktif</span>
                                            @else
                                                <span class="badge bg-secondary">Nonaktif</span>
                                            @endif
                                        </td>
                                        <td>
                                            <a href="{{ route('admin.therapist.schedules', $therapist->id) }}" class="btn btn-sm btn-info">
                                                <i class="bi bi-clock"></i> Jadwal
                                            </a>
                                            <a href="{{ route('admin.therapists.edit', $therapist->id) }}" class="btn btn-sm btn-warning">
                                                <i class="bi bi-pencil"></i> Edit
                                            </a>
                                            <form action="{{ route('admin.therapists.delete', $therapist->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus terapis ini?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger">
                                                    <i class="bi bi-trash"></i> Hapus
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <div class="p-3">
                            {{ $therapists->links() }}
                        </div>
                    @else
                        <div class="text-center py-5">
                            <i class="bi bi-people" style="font-size: 4rem; color: var(--text-muted);"></i>
                            <h5 class="mt-3 text-muted">Belum Ada Terapis</h5>
                            <a href="{{ route('admin.therapists.create') }}" class="btn btn-success">
                                <i class="bi bi-plus-circle"></i> Tambah Terapis
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
