@extends('layouts.app')

@section('title', 'Beranda')

@section('content')
<!-- Hero Section -->
<section class="hero-section">
    <div class="container text-center">
        <h1 class="display-4 fw-bold mb-3">Selamat Datang di SpaBooking</h1>
        <p class="lead mb-4">Nikmati pengalaman spa dan pijat terbaik dengan terapis profesional kami.<br>Booking online mudah dan cepat!</p>
        @guest
            <div class="d-flex justify-content-center gap-3">
                <a href="{{ route('register') }}" class="btn btn-light btn-lg">
                    <i class="bi bi-person-plus"></i> Daftar Sekarang
                </a>
                <a href="{{ route('login') }}" class="btn btn-outline-light btn-lg">
                    <i class="bi bi-box-arrow-in-right"></i> Login
                </a>
            </div>
        @else
            <a href="{{ route('customer.dashboard') }}" class="btn btn-light btn-lg">
                <i class="bi bi-speedometer2"></i> Ke Dashboard
            </a>
        @endguest
    </div>
</section>

<!-- Services Section -->
<section class="container mb-5">
    <div class="text-center mb-5">
        <h2 class="fw-bold" style="color: var(--primary-color);">
            <i class="bi bi-basket"></i> Layanan Kami
        </h2>
        <p class="text-muted">Pilih layanan spa dan massage sesuai kebutuhan Anda</p>
    </div>

    <div class="row g-4">
        @foreach($services as $service)
        <div class="col-md-6 col-lg-4">
            <div class="card h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center mb-3">
                        <div class="stats-icon bg-success text-white me-3">
                            <i class="bi bi-spa"></i>
                        </div>
                        <h5 class="card-title mb-0">{{ $service->name }}</h5>
                    </div>
                    <p class="card-text text-muted">{{ Str::limit($service->description, 100) }}</p>
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <span class="badge bg-primary">
                            <i class="bi bi-clock"></i> {{ $service->formatted_duration }}
                        </span>
                        <span class="fw-bold" style="color: var(--primary-color);">
                            {{ $service->formatted_price }}
                        </span>
                    </div>
                    <a href="{{ route('service.detail', $service->id) }}" class="btn btn-outline-primary w-100">
                        <i class="bi bi-info-circle"></i> Lihat Detail
                    </a>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</section>

<!-- Therapists Section -->
<section class="container mb-5">
    <div class="text-center mb-5">
        <h2 class="fw-bold" style="color: var(--primary-color);">
            <i class="bi bi-people"></i> Tim Terapis Kami
        </h2>
        <p class="text-muted">Profesional dan berpengalaman dalam memberikan pelayanan terbaik</p>
    </div>

    <div class="row g-4">
        @foreach($therapists as $therapist)
        <div class="col-md-6 col-lg-4">
            <div class="card h-100 text-center">
                <div class="card-body">
                    <div class="mb-3">
                        <div class="rounded-circle bg-success text-white d-inline-flex align-items-center justify-content-center" 
                             style="width: 80px; height: 80px; font-size: 2rem;">
                            <i class="bi bi-person"></i>
                        </div>
                    </div>
                    <h5 class="card-title">{{ $therapist->name }}</h5>
                    <p class="text-muted mb-2">
                        <i class="bi bi-star-fill text-warning"></i> {{ $therapist->specialization }}
                    </p>
                    <p class="card-text small text-muted">{{ Str::limit($therapist->bio, 80) }}</p>
                    <span class="badge bg-success">
                        <i class="bi bi-check-circle"></i> Tersedia
                    </span>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</section>

<!-- Why Choose Us Section -->
<section class="container mb-5">
    <div class="text-center mb-5">
        <h2 class="fw-bold" style="color: var(--primary-color);">
            <i class="bi bi-heart"></i> Mengapa Memilih Kami?
        </h2>
    </div>

    <div class="row g-4">
        <div class="col-md-4">
            <div class="card h-100 text-center">
                <div class="card-body">
                    <div class="stats-icon bg-primary text-white mx-auto mb-3">
                        <i class="bi bi-calendar-check"></i>
                    </div>
                    <h5>Booking Mudah</h5>
                    <p class="text-muted">Pesan layanan spa kapan saja dan di mana saja melalui sistem online kami.</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card h-100 text-center">
                <div class="card-body">
                    <div class="stats-icon bg-success text-white mx-auto mb-3">
                        <i class="bi bi-award"></i>
                    </div>
                    <h5>Terapis Profesional</h5>
                    <p class="text-muted">Tim terapis kami berpengalaman dan tersertifikasi dalam bidangnya.</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card h-100 text-center">
                <div class="card-body">
                    <div class="stats-icon bg-info text-white mx-auto mb-3">
                        <i class="bi bi-shield-check"></i>
                    </div>
                    <h5>Kebersihan Terjamin</h5>
                    <p class="text-muted">Kami menjaga kebersihan dan higienitas di setiap sesi treatment.</p>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
