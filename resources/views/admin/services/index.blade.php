@extends('layouts.app')

@section('title', 'Kelola Layanan')

@section('content')
<div class="container py-5">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h4 class="mb-0"><i class="bi bi-basket"></i> Kelola Layanan</h4>
                <a href="{{ route('admin.services.create') }}" class="btn btn-success">
                    <i class="bi bi-plus-circle"></i> Tambah Layanan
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
                    @if($services->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead>
                                    <tr>
                                        <th>Nama Layanan</th>
                                        <th>Durasi</th>
                                        <th>Harga</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($services as $service)
                                    <tr>
                                        <td>
                                            <strong>{{ $service->name }}</strong><br>
                                            <small class="text-muted">{{ Str::limit($service->description, 50) }}</small>
                                        </td>
                                        <td>{{ $service->formatted_duration }}</td>
                                        <td>{{ $service->formatted_price }}</td>
                                        <td>
                                            <a href="{{ route('admin.services.edit', $service->id) }}" class="btn btn-sm btn-warning">
                                                <i class="bi bi-pencil"></i> Edit
                                            </a>
                                            <form action="{{ route('admin.services.delete', $service->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus layanan ini?');">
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
                            {{ $services->links() }}
                        </div>
                    @else
                        <div class="text-center py-5">
                            <i class="bi bi-basket" style="font-size: 4rem; color: var(--text-muted);"></i>
                            <h5 class="mt-3 text-muted">Belum Ada Layanan</h5>
                            <a href="{{ route('admin.services.create') }}" class="btn btn-success">
                                <i class="bi bi-plus-circle"></i> Tambah Layanan
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
