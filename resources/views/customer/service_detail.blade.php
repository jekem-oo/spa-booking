@extends('layouts.app')

@section('title', $service->name)

@section('content')
<div class="container py-5">
    <div class="row">
        <!-- Service Detail -->
        <div class="col-lg-8">
            <nav aria-label="breadcrumb" class="mb-4">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('landing') }}">Beranda</a></li>
                    <li class="breadcrumb-item active">{{ $service->name }}</li>
                </ol>
            </nav>

            <div class="card mb-4">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center mb-4">
                        <div class="stats-icon bg-success text-white me-4" style="width: 80px; height: 80px; font-size: 2rem;">
                            <i class="bi bi-spa"></i>
                        </div>
                        <div>
                            <h2 class="mb-2">{{ $service->name }}</h2>
                            <div class="d-flex gap-2">
                                <span class="badge bg-primary">
                                    <i class="bi bi-clock"></i> {{ $service->formatted_duration }}
                                </span>
                                <span class="badge bg-success">
                                    <i class="bi bi-tag"></i> {{ $service->formatted_price }}
                                </span>
                            </div>
                        </div>
                    </div>

                    <hr class="my-4">

                    <h5 class="mb-3"><i class="bi bi-info-circle"></i> Deskripsi Layanan</h5>
                    <p class="text-muted" style="line-height: 1.8;">{{ $service->description }}</p>

                    <div class="alert alert-info mt-4">
                        <i class="bi bi-info-circle"></i> 
                        <strong>Catatan:</strong> Harap datang 15 menit sebelum jadwal booking Anda.
                    </div>
                </div>
            </div>

            <!-- Available Therapists -->
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0"><i class="bi bi-people"></i> Terapis Tersedia</h5>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        @foreach($therapists as $therapist)
                        <div class="col-md-6">
                            <div class="d-flex align-items-center p-3 bg-light rounded">
                                <div class="rounded-circle bg-success text-white d-flex align-items-center justify-content-center me-3" 
                                     style="width: 50px; height: 50px;">
                                    <i class="bi bi-person"></i>
                                </div>
                                <div>
                                    <h6 class="mb-1">{{ $therapist->name }}</h6>
                                    <small class="text-muted">{{ $therapist->specialization }}</small>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        <!-- Booking Card -->
        <div class="col-lg-4">
            <div class="card sticky-top" style="top: 20px; z-index: 100;">
                <div class="card-header">
                    <h5 class="mb-0"><i class="bi bi-calendar-plus"></i> Booking Sekarang</h5>
                </div>
                <div class="card-body p-4">
                    <div class="text-center mb-4">
                        <h3 class="text-success mb-2">{{ $service->formatted_price }}</h3>
                        <p class="text-muted mb-0">
                            <i class="bi bi-clock"></i> {{ $service->formatted_duration }}
                        </p>
                    </div>

                    @auth
                        @if(auth()->user()->isCustomer())
                            <a href="{{ route('customer.booking.form', $service->id) }}" class="btn btn-primary w-100 btn-lg">
                                <i class="bi bi-calendar-check"></i> Pesan Sekarang
                            </a>
                        @else
                            <div class="alert alert-warning">
                                <i class="bi bi-exclamation-triangle"></i> 
                                Hanya pelanggan yang dapat melakukan booking.
                            </div>
                        @endif
                    @else
                        <div class="alert alert-info">
                            <i class="bi bi-info-circle"></i> 
                            Silakan login atau daftar untuk melakukan booking.
                        </div>
                        <div class="d-grid gap-2">
                            <a href="{{ route('login') }}" class="btn btn-primary">
                                <i class="bi bi-box-arrow-in-right"></i> Login
                            </a>
                            <a href="{{ route('register') }}" class="btn btn-outline-primary">
                                <i class="bi bi-person-plus"></i> Daftar
                            </a>
                        </div>
                    @endauth
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
