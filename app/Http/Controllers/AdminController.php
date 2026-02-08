<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Payment;
use App\Models\Service;
use App\Models\Therapist;
use App\Models\TherapistSchedule;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class AdminController extends Controller
{
    /**
     * Show admin dashboard
     */
    public function dashboard()
    {
        $totalServices = Service::count();
        $totalTherapists = Therapist::count();
        $totalCustomers = User::where('role', 'customer')->count();
        $totalBookings = Booking::count();
        
        $todayBookings = Booking::where('booking_date', today())
            ->whereIn('status', ['ready', 'confirmed'])
            ->count();

        $pendingPayments = Payment::where('status', 'pending')->count();
        $totalRevenue = Payment::where('status', 'paid')->sum('amount');

        $recentBookings = Booking::with(['service', 'user', 'therapist.user'])
            ->orderBy('created_at', 'desc')
            ->take(10)
            ->get();

        return view('admin.dashboard', compact(
            'totalServices',
            'totalTherapists',
            'totalCustomers',
            'totalBookings',
            'todayBookings',
            'pendingPayments',
            'totalRevenue',
            'recentBookings'
        ));
    }

    // ==================== SERVICES ====================

    /**
     * Show services list
     */
    public function services()
    {
        $services = Service::orderBy('name')->paginate(10);
        return view('admin.services.index', compact('services'));
    }

    /**
     * Show create service form
     */
    public function createService()
    {
        return view('admin.services.create');
    }

    /**
     * Store new service
     */
    public function storeService(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'duration' => 'required|integer|min:15',
            'price' => 'required|numeric|min:0',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $data = $request->only([
            'name', 'description', 'duration', 'price'
        ]);

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')
                                    ->store('services', 'public');
        }

        Service::create($data);

        return redirect()->route('admin.services')
            ->with('success', 'Layanan berhasil ditambahkan');
    }

    /**
     * Show edit service form
     */
    public function editService($id)
    {
        $service = Service::findOrFail($id);
        return view('admin.services.edit', compact('service'));
    }

    /**
     * Update service
     */
    public function updateService(Request $request, $id)
    {
        $service = Service::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'duration' => 'required|integer|min:15',
            'price' => 'required|numeric|min:0',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $data = $request->only([
            'name', 'description', 'duration', 'price'
        ]);

        if ($request->hasFile('image')) {
            if ($service->image) {
                Storage::disk('public')->delete($service->image);
            }

            $data['image'] = $request->file('image')
                                    ->store('services', 'public');
        }

        $service->update($data);

        return redirect()->route('admin.services')
            ->with('success', 'Layanan berhasil diperbarui');
    }


    /**
     * Delete service
     */
    public function deleteService($id)
    {
        $service = Service::findOrFail($id);
        
        // Check if service has bookings
        if ($service->bookings()->count() > 0) {
            return redirect()->route('admin.services')
                ->with('error', 'Layanan tidak dapat dihapus karena memiliki booking.');
        }

        $service->delete();

        return redirect()->route('admin.services')
            ->with('success', 'Layanan berhasil dihapus.');
    }

    // ==================== THERAPISTS ====================

    /**
     * Show therapists list
     */
    public function therapists()
    {
        $therapists = Therapist::with('user')->orderBy('id', 'desc')->paginate(10);
        return view('admin.therapists.index', compact('therapists'));
    }

    /**
     * Show create therapist form
     */
    public function createTherapist()
    {
        return view('admin.therapists.create');
    }

    /**
     * Store new therapist
     */
    public function storeTherapist(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'password' => 'required|string|min:8',
            'specialization' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'bio' => 'nullable|string',
        ], [
            'name.required' => 'Nama wajib diisi',
            'email.required' => 'Email wajib diisi',
            'email.unique' => 'Email sudah terdaftar',
            'password.required' => 'Password wajib diisi',
            'password.min' => 'Password minimal 8 karakter',
            'specialization.required' => 'Spesialisasi wajib diisi',
            'phone.required' => 'Nomor telepon wajib diisi',
        ]);

        // Create user
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'therapist',
        ]);

        // Create therapist
        Therapist::create([
            'user_id' => $user->id,
            'specialization' => $request->specialization,
            'phone' => $request->phone,
            'bio' => $request->bio,
            'is_active' => true,
        ]);

        return redirect()->route('admin.therapists')
            ->with('success', 'Terapis berhasil ditambahkan.');
    }

    /**
     * Show edit therapist form
     */
    public function editTherapist($id)
    {
        $therapist = Therapist::with('user')->findOrFail($id);
        return view('admin.therapists.edit', compact('therapist'));
    }

    /**
     * Update therapist
     */
    public function updateTherapist(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'specialization' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'bio' => 'nullable|string',
            'is_active' => 'boolean',
        ], [
            'name.required' => 'Nama wajib diisi',
            'email.required' => 'Email wajib diisi',
            'specialization.required' => 'Spesialisasi wajib diisi',
            'phone.required' => 'Nomor telepon wajib diisi',
        ]);

        $therapist = Therapist::findOrFail($id);
        
        // Update user
        $therapist->user->update([
            'name' => $request->name,
            'email' => $request->email,
        ]);

        // Update therapist
        $therapist->update([
            'specialization' => $request->specialization,
            'phone' => $request->phone,
            'bio' => $request->bio,
            'is_active' => $request->boolean('is_active', true),
        ]);

        return redirect()->route('admin.therapists')
            ->with('success', 'Terapis berhasil diperbarui.');
    }

    /**
     * Delete therapist
     */
    public function deleteTherapist($id)
    {
        $therapist = Therapist::findOrFail($id);
        
        // Check if therapist has bookings
        if ($therapist->bookings()->count() > 0) {
            return redirect()->route('admin.therapists')
                ->with('error', 'Terapis tidak dapat dihapus karena memiliki booking.');
        }

        // Delete user (cascade will delete therapist)
        $therapist->user->delete();

        return redirect()->route('admin.therapists')
            ->with('success', 'Terapis berhasil dihapus.');
    }

    // ==================== THERAPIST SCHEDULES ====================

    /**
     * Show therapist schedules
     */
    public function therapistSchedules($therapistId)
    {
        $therapist = Therapist::with('user')->findOrFail($therapistId);
        $schedules = TherapistSchedule::where('therapist_id', $therapistId)
            ->orderByRaw("FIELD(day, 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu')")
            ->get();

        return view('admin.therapists.schedules', compact('therapist', 'schedules'));
    }

    /**
     * Store new schedule
     */
    public function storeSchedule(Request $request, $therapistId)
    {
        $request->validate([
            'day' => 'required|in:Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu',
            'start_time' => 'required',
            'end_time' => 'required|after:start_time',
        ], [
            'day.required' => 'Hari wajib dipilih',
            'start_time.required' => 'Jam mulai wajib diisi',
            'end_time.required' => 'Jam selesai wajib diisi',
            'end_time.after' => 'Jam selesai harus setelah jam mulai',
        ]);

        // Check if schedule already exists for the day
        $existing = TherapistSchedule::where('therapist_id', $therapistId)
            ->where('day', $request->day)
            ->first();

        if ($existing) {
            return redirect()->back()
                ->with('error', 'Jadwal untuk hari ini sudah ada.');
        }

        TherapistSchedule::create([
            'therapist_id' => $therapistId,
            'day' => $request->day,
            'start_time' => $request->start_time,
            'end_time' => $request->end_time,
        ]);

        return redirect()->route('admin.therapist.schedules', $therapistId)
            ->with('success', 'Jadwal berhasil ditambahkan.');
    }

    /**
     * Update schedule
     */
    public function updateSchedule(Request $request, $scheduleId)
    {
        $request->validate([
            'start_time' => 'required',
            'end_time' => 'required|after:start_time',
        ], [
            'start_time.required' => 'Jam mulai wajib diisi',
            'end_time.required' => 'Jam selesai wajib diisi',
            'end_time.after' => 'Jam selesai harus setelah jam mulai',
        ]);

        $schedule = TherapistSchedule::findOrFail($scheduleId);
        $schedule->update([
            'start_time' => $request->start_time,
            'end_time' => $request->end_time,
        ]);

        return redirect()->route('admin.therapist.schedules', $schedule->therapist_id)
            ->with('success', 'Jadwal berhasil diperbarui.');
    }

    /**
     * Delete schedule
     */
    public function deleteSchedule($scheduleId)
    {
        $schedule = TherapistSchedule::findOrFail($scheduleId);
        $therapistId = $schedule->therapist_id;
        $schedule->delete();

        return redirect()->route('admin.therapist.schedules', $therapistId)
            ->with('success', 'Jadwal berhasil dihapus.');
    }

    // ==================== BOOKINGS ====================

    /**
     * Show all bookings
     */
    public function bookings()
    {
        $bookings = Booking::with(['service', 'user', 'therapist.user', 'payment'])
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        return view('admin.bookings.index', compact('bookings'));
    }

    /**
     * Show booking detail
     */
    public function bookingDetail($id)
    {
        $booking = Booking::with(['service', 'user', 'therapist.user', 'payment'])
            ->findOrFail($id);

        return view('admin.bookings.detail', compact('booking'));
    }

    // ==================== PAYMENTS ====================

    /**
     * Show payment reports
     */
    public function paymentReports()
    {
        $payments = Payment::with(['booking.service', 'booking.user'])
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        $totalRevenue = Payment::where('status', 'paid')->sum('amount');
        $totalPending = Payment::where('status', 'pending')->sum('amount');
        $monthlyRevenue = Payment::where('status', 'paid')
            ->whereMonth('paid_at', now()->month)
            ->whereYear('paid_at', now()->year)
            ->sum('amount');

        return view('admin.payments.reports', compact(
            'payments',
            'totalRevenue',
            'totalPending',
            'monthlyRevenue'
        ));
    }
}
