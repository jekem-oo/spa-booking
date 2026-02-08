<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Therapist;
use App\Models\TherapistSchedule;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class TherapistController extends Controller
{
    /**
     * Get therapist for logged in user
     */
    private function getTherapist()
    {
        return Therapist::where('user_id', Auth::id())->first();
    }

    /**
     * Show therapist dashboard
     */
    public function dashboard()
    {
        $therapist = $this->getTherapist();

        if (!$therapist) {
            abort(403, 'Data terapis tidak ditemukan.');
        }

        $today = now()->toDateString();

        $todayBookings = Booking::forTherapist($therapist->id)
            ->where('booking_date', $today)
            ->whereIn('status', ['ready', 'confirmed'])
            ->with(['service', 'user'])
            ->orderBy('booking_time', 'asc')
            ->get();

        $pendingBookings = Booking::forTherapist($therapist->id)
            ->where('status', 'ready')
            ->count();

        $confirmedBookings = Booking::forTherapist($therapist->id)
            ->where('status', 'confirmed')
            ->count();

        $completedBookings = Booking::forTherapist($therapist->id)
            ->where('status', 'completed')
            ->count();

        return view('therapist.dashboard', compact(
            'todayBookings',
            'pendingBookings',
            'confirmedBookings',
            'completedBookings'
        ));
    }

    /**
     * Show therapist schedule
     */
    public function schedule()
    {
        $therapist = $this->getTherapist();

        if (!$therapist) {
            abort(403, 'Data terapis tidak ditemukan.');
        }

        $schedules = TherapistSchedule::where('therapist_id', $therapist->id)
            ->orderByRaw("FIELD(day, 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu')")
            ->get();

        return view('therapist.schedule', compact('schedules'));
    }

    /**
     * Show bookings list
     */
    public function bookings()
    {
        $therapist = $this->getTherapist();

        if (!$therapist) {
            abort(403, 'Data terapis tidak ditemukan.');
        }

        $bookings = Booking::forTherapist($therapist->id)
            ->paid()
            ->with(['service', 'user', 'payment'])
            ->orderBy('booking_date', 'desc')
            ->orderBy('booking_time', 'desc')
            ->paginate(10);

        return view('therapist.bookings', compact('bookings'));
    }

    /**
     * Show booking detail
     */
    public function bookingDetail($id)
    {
        $therapist = $this->getTherapist();

        if (!$therapist) {
            abort(403, 'Data terapis tidak ditemukan.');
        }

        $booking = Booking::forTherapist($therapist->id)
            ->with(['service', 'user', 'payment'])
            ->findOrFail($id);

        return view('therapist.booking_detail', compact('booking'));
    }

    /**
     * Confirm booking
     */
    public function confirmBooking($id)
    {
        $therapist = $this->getTherapist();

        if (!$therapist) {
            abort(403, 'Data terapis tidak ditemukan.');
        }

        $booking = Booking::forTherapist($therapist->id)
            ->findOrFail($id);

        if (!$booking->canConfirm()) {
            return redirect()->route('therapist.booking.detail', $id)
                ->with('error', 'Booking ini tidak dapat dikonfirmasi.');
        }

        $booking->update(['status' => 'confirmed']);

        return redirect()->route('therapist.booking.detail', $id)
            ->with('success', 'Booking berhasil dikonfirmasi.');
    }

    /**
     * Complete booking
     */
    public function completeBooking($id)
    {
        $therapist = $this->getTherapist();

        if (!$therapist) {
            abort(403, 'Data terapis tidak ditemukan.');
        }

        $booking = Booking::forTherapist($therapist->id)
            ->findOrFail($id);

        if (!$booking->canComplete()) {
            return redirect()->route('therapist.booking.detail', $id)
                ->with('error', 'Booking ini tidak dapat diselesaikan.');
        }

        $booking->update(['status' => 'completed']);

        return redirect()->route('therapist.booking.detail', $id)
            ->with('success', 'Layanan berhasil diselesaikan.');
    }

    /**
     * Show service history
     */
    public function serviceHistory()
    {
        $therapist = $this->getTherapist();

        if (!$therapist) {
            abort(403, 'Data terapis tidak ditemukan.');
        }

        $bookings = Booking::forTherapist($therapist->id)
            ->where('status', 'completed')
            ->with(['service', 'user'])
            ->orderBy('booking_date', 'desc')
            ->paginate(10);

        return view('therapist.service_history', compact('bookings'));
    }

    /**
     * Reject booking
     */
    public function rejectBooking($id)
    {
        $therapist = $this->getTherapist();

        if (!$therapist) {
            abort(403, 'Data terapis tidak ditemukan.');
        }

        $booking = Booking::forTherapist($therapist->id)
            ->findOrFail($id);

        if (!$booking->canConfirm()) {
            return redirect()->route('therapist.booking.detail', $id)
                ->with('error', 'Booking ini tidak dapat ditolak.');
        }

        $booking->update(['status' => 'cancelled']);

        if ($booking->payment) {
            $booking->payment->update(['status' => 'expired']);
        }

        return redirect()->route('therapist.bookings')
            ->with('success', 'Booking berhasil ditolak.');
    }
}
