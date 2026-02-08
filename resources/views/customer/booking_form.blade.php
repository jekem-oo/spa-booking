@extends('layouts.app')

@section('title', 'Booking ' . $service->name)

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <nav aria-label="breadcrumb" class="mb-4">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('landing') }}">Beranda</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('service.detail', $service->id) }}">{{ $service->name }}</a></li>
                    <li class="breadcrumb-item active">Booking</li>
                </ol>
            </nav>

            <div class="card">
                <div class="card-header">
                    <h4 class="mb-0"><i class="bi bi-calendar-plus"></i> Form Booking</h4>
                </div>
                <div class="card-body p-4">
                    <!-- Service Info -->
                    <div class="alert alert-light border mb-4">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h5 class="mb-1">{{ $service->name }}</h5>
                                <p class="mb-0 text-muted">
                                    <i class="bi bi-clock"></i> {{ $service->formatted_duration }}
                                </p>
                            </div>
                            <h4 class="text-success mb-0">{{ $service->formatted_price }}</h4>
                        </div>
                    </div>

                    <form method="POST" action="{{ route('customer.booking.store') }}" id="bookingForm">
                        @csrf
                        <input type="hidden" name="service_id" value="{{ $service->id }}">

                        <!-- Therapist Selection -->
                        <div class="mb-4">
                            <label for="therapist_id" class="form-label">
                                <i class="bi bi-person"></i> Pilih Terapis <span class="text-danger">*</span>
                            </label>
                            <select class="form-select @error('therapist_id') is-invalid @enderror" 
                                    id="therapist_id" 
                                    name="therapist_id" 
                                    required>
                                <option value="">-- Pilih Terapis --</option>
                                @foreach($therapists as $therapist)
                                    <option value="{{ $therapist->id }}" {{ old('therapist_id') == $therapist->id ? 'selected' : '' }}>
                                        {{ $therapist->name }} - {{ $therapist->specialization }}
                                    </option>
                                @endforeach
                            </select>
                            @error('therapist_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Date Selection -->
                        <div class="mb-4">
                            <label for="booking_date" class="form-label">
                                <i class="bi bi-calendar"></i> Tanggal Booking <span class="text-danger">*</span>
                            </label>
                            <input type="date" 
                                   class="form-control @error('booking_date') is-invalid @enderror" 
                                   id="booking_date" 
                                   name="booking_date" 
                                   value="{{ old('booking_date') }}"
                                   min="{{ date('Y-m-d') }}"
                                   required>
                            @error('booking_date')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Time Selection -->
                        <div class="mb-4">
                            <label for="booking_time" class="form-label">
                                <i class="bi bi-clock"></i> Jam Booking <span class="text-danger">*</span>
                            </label>
                            <select class="form-select @error('booking_time') is-invalid @enderror" 
                                    id="booking_time" 
                                    name="booking_time" 
                                    required
                                    disabled>
                                <option value="">-- Pilih Tanggal & Terapis Terlebih Dahulu --</option>
                            </select>
                            @error('booking_time')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="text-muted">Pilih terapis dan tanggal untuk melihat jam yang tersedia.</small>
                        </div>

                        <!-- Notes -->
                        <div class="mb-4">
                            <label for="notes" class="form-label">
                                <i class="bi bi-chat-left-text"></i> Catatan (Opsional)
                            </label>
                            <textarea class="form-control @error('notes') is-invalid @enderror" 
                                      id="notes" 
                                      name="notes" 
                                      rows="3"
                                      placeholder="Tambahkan catatan khusus jika diperlukan">{{ old('notes') }}</textarea>
                            @error('notes')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <hr class="my-4">

                        <!-- Submit Button -->
                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary btn-lg" id="submitBtn" disabled>
                                <i class="bi bi-check-circle"></i> Konfirmasi Booking
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const therapistSelect = document.getElementById('therapist_id');
    const dateInput = document.getElementById('booking_date');
    const timeSelect = document.getElementById('booking_time');
    const submitBtn = document.getElementById('submitBtn');

    function loadAvailableSlots() {
        const therapistId = therapistSelect.value;
        const date = dateInput.value;

        if (therapistId && date) {
            timeSelect.disabled = true;
            timeSelect.innerHTML = '<option value="">Memuat jam tersedia...</option>';

            fetch(`{{ route('customer.available.slots') }}?therapist_id=${therapistId}&date=${date}`)
                .then(response => response.json())
                .then(data => {
                    timeSelect.innerHTML = '<option value="">-- Pilih Jam --</option>';
                    
                    if (data.slots && data.slots.length > 0) {
                        data.slots.forEach(slot => {
                            const option = document.createElement('option');
                            option.value = slot + ':00';
                            option.textContent = slot;
                            timeSelect.appendChild(option);
                        });
                        timeSelect.disabled = false;
                        submitBtn.disabled = false;
                    } else {
                        timeSelect.innerHTML = '<option value="">Tidak ada jam tersedia</option>';
                        submitBtn.disabled = true;
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    timeSelect.innerHTML = '<option value="">Gagal memuat jam</option>';
                });
        }
    }

    therapistSelect.addEventListener('change', loadAvailableSlots);
    dateInput.addEventListener('change', loadAvailableSlots);
});
</script>
@endsection
