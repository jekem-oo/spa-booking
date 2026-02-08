@extends('layouts.app')

@section('title', 'Tambah Layanan')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h4 class="mb-0"><i class="bi bi-plus-circle"></i> Tambah Layanan</h4>
                <a href="{{ route('admin.services') }}" class="btn btn-outline-primary">
                    <i class="bi bi-arrow-left"></i> Kembali
                </a>
            </div>

            <div class="card">
                <div class="card-body p-4">
                    <form action="{{ route('admin.services.store') }}"
                        method="POST"
                        enctype="multipart/form-data">

                        @csrf

                        <div class="mb-3">
                            <label class="form-label">Nama Layanan</label>
                            <input type="text" name="name" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Deskripsi</label>
                            <textarea name="description" class="form-control" required></textarea>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Durasi (menit)</label>
                            <input type="number" name="duration" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Harga</label>
                            <input type="number" name="price" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Foto Layanan</label>
                            <input type="file" name="image" class="form-control" accept="image/*">
                        </div>

                        <button class="btn btn-success">Simpan Layanan</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
