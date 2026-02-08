<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Payment;
use App\Models\Service;
use App\Models\Therapist;
use App\Models\TherapistSchedule;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use Midtrans\Snap;
use Midtrans\Config;

class CustomerController extends Controller
{
    /**
     * Show customer dashboard
     */
    public function dashboard()
    {
        $user = Auth::user();
        
        $upcomingBookings = Booking::forCustomer($user->id)
            ->whereIn('status', ['waiting_payment', 'ready', 'confirmed'])
            ->where('booking_date', '>=', now()->toDateString())
            ->with(['service', 'therapist.user', 'payment'])
            ->orderBy('booking_date', 'asc')
            ->orderBy('booking_time', 'asc')
            ->take(5)
            ->get();

        $totalBookings = Booking::forCustomer($user->id)->count();
        $completedBookings = Booking::forCustomer($user->id)->where('status', 'completed')->count();

        return view('customer.dashboard', compact('upcomingBookings', 'totalBookings', 'completedBookings'));
    }

    /**
     * Show landing page with services
     */
    public function landing()
    {
        $services = Service::all();
        $therapists = Therapist::active()->with('user')->get();
        
        return view('customer.landing', compact('services', 'therapists'));
    }

    /**
     * Show service details
     */
    public function serviceDetail($id)
    {
        $service = Service::findOrFail($id);
        $therapists = Therapist::active()->with('user')->get();
        
        return view('customer.service_detail', compact('service', 'therapists'));
    }

    /**
     * Show booking form
     */
    public function showBookingForm($serviceId)
    {
        $service = Service::findOrFail($serviceId);
        $therapists = Therapist::active()->with('user')->get();
        
        return view('customer.booking_form', compact('service', 'therapists'));
    }

    /**
     * Get available time slots for therapist
     */
    public function getAvailableSlots(Request $request)
    {
        $request->validate([
            'therapist_id' => 'required|exists:therapists,id',
            'date' => 'required|date',
        ]);

        $therapist = Therapist::findOrFail($request->therapist_id);
        $date = Carbon::parse($request->date);
        $dayName = $this->getDayName($date->format('l'));

        // Get therapist schedule for the day
        $schedule = TherapistSchedule::where('therapist_id', $therapist->id)
            ->where('day', $dayName)
            ->first();

        if (!$schedule) {
            return response()->json(['slots' => []]);
        }

        // Get existing bookings for the date
        $existingBookings = Booking::where('therapist_id', $therapist->id)
            ->where('booking_date', $request->date)
            ->whereIn('status', ['waiting_payment', 'ready', 'confirmed'])
            ->pluck('booking_time')
            ->toArray();

        // Generate time slots
        $slots = [];
        $startTime = Carbon::parse($schedule->start_time);
        $endTime = Carbon::parse($schedule->end_time);

        while ($startTime->lessThan($endTime)) {
            $timeString = $startTime->format('H:i:s');
            
            if (!in_array($timeString, $existingBookings)) {
                $slots[] = $startTime->format('H:i');
            }
            
            $startTime->addMinutes(60); // 1 hour intervals
        }

        return response()->json(['slots' => $slots]);
    }

    /**
     * Process booking
     */
    public function storeBooking(Request $request)
    {
        $request->validate([
            'service_id' => 'required|exists:services,id',
            'therapist_id' => 'required|exists:therapists,id',
            'booking_date' => 'required|date|after_or_equal:today',
            'booking_time' => 'required',
            'notes' => 'nullable|string|max:500',
        ], [
            'service_id.required' => 'Layanan wajib dipilih',
            'therapist_id.required' => 'Terapis wajib dipilih',
            'booking_date.required' => 'Tanggal booking wajib diisi',
            'booking_date.after_or_equal' => 'Tanggal booking minimal hari ini',
            'booking_time.required' => 'Jam booking wajib dipilih',
        ]);

        $service = Service::findOrFail($request->service_id);

        // Create booking
        $booking = Booking::create([
            'user_id' => Auth::id(),
            'therapist_id' => $request->therapist_id,
            'service_id' => $request->service_id,
            'booking_date' => $request->booking_date,
            'booking_time' => $request->booking_time,
            'status' => 'waiting_payment',
            'notes' => $request->notes,
        ]);

        // Create payment
        Payment::create([
            'booking_id' => $booking->id,
            'order_id' => Payment::generateOrderId(),
            'payment_method' => 'transfer_bank',
            'amount' => $service->price,
            'status' => 'pending',
        ]);

        return redirect()->route('customer.booking.detail', $booking->id)
            ->with('success', 'Booking berhasil dibuat. Silakan lakukan pembayaran.');
    }

    /**
     * Show booking detail
     */
    public function bookingDetail($id)
    {
        $booking = Booking::forCustomer(Auth::id())
            ->with(['service', 'therapist.user', 'payment'])
            ->findOrFail($id);

        return view('customer.booking_detail', compact('booking'));
    }

    /**
     * Show payment page
     */
    public function showPayment($bookingId)
    {
        $booking = Booking::forCustomer(Auth::id())
            ->with(['service', 'payment'])
            ->findOrFail($bookingId);

        if (!$booking->canPay()) {
            return redirect()->route('customer.booking.detail', $bookingId)
                ->with('error', 'Booking ini tidak dapat dibayar.');
        }

        Config::$serverKey = config('midtrans.server_key');
        Config::$isProduction = false;
        Config::$isSanitized = true;
        Config::$is3ds = true;

        $params = [
            'transaction_details' => [
                'order_id' => $booking->payment->order_id,
                'gross_amount' => $booking->payment->amount,
            ],
            'customer_details' => [
                'first_name' => Auth::user()->name,
                'email' => Auth::user()->email,
            ],
            'item_details' => [
                [
                    'id' => $booking->service->id,
                    'price' => $booking->payment->amount,
                    'quantity' => 1,
                    'name' => $booking->service->name,
                ]
            ],
        ];

        $snapToken = Snap::getSnapToken($params);

        return view('customer.payment', compact('booking', 'snapToken'));
    }

    /**
     * Process payment (dummy/simulation)
     */
    public function processPayment(Request $request, $bookingId)
    {
        $booking = Booking::forCustomer(Auth::id())
            ->with('payment')
            ->findOrFail($bookingId);

        if (!$booking->canPay()) {
            return redirect()->route('customer.booking.detail', $bookingId)
                ->with('error', 'Booking ini tidak dapat dibayar.');
        }

        $request->validate([
            'payment_method' => 'required|in:transfer_bank,e_wallet,cash',
        ]);

        // Update payment method
        $booking->payment->update([
            'payment_method' => $request->payment_method,
        ]);

        // Simulate payment success
        $booking->payment->markAsPaid();

        return redirect()->route('customer.booking.detail', $bookingId)
            ->with('success', 'Pembayaran berhasil! Booking Anda siap dikerjakan.');
    }

    /**
     * Show booking history
     */
    public function bookingHistory()
    {
        $bookings = Booking::forCustomer(Auth::id())
            ->with(['service', 'therapist.user', 'payment'])
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('customer.booking_history', compact('bookings'));
    }

    /**
     * Cancel booking
     */
    public function cancelBooking($id)
    {
        $booking = Booking::forCustomer(Auth::id())
            ->findOrFail($id);

        if (!$booking->canCancel()) {
            return redirect()->route('customer.booking.detail', $id)
                ->with('error', 'Booking ini tidak dapat dibatalkan.');
        }

        $booking->update(['status' => 'cancelled']);

        if ($booking->payment) {
            $booking->payment->update(['status' => 'expired']);
        }

        return redirect()->route('customer.bookings')
            ->with('success', 'Booking berhasil dibatalkan.');
    }

    /**
     * Convert English day name to Indonesian
     */
    private function getDayName($englishDay)
    {
        $days = [
            'Monday' => 'Senin',
            'Tuesday' => 'Selasa',
            'Wednesday' => 'Rabu',
            'Thursday' => 'Kamis',
            'Friday' => 'Jumat',
            'Saturday' => 'Sabtu',
            'Sunday' => 'Minggu',
        ];

        return $days[$englishDay] ?? $englishDay;
    }

    public function invoice($id)
    {
        $booking = Booking::forCustomer(Auth::id())
            ->with(['service', 'therapist.user', 'payment'])
            ->findOrFail($id);

        return view('customer.invoice', compact('booking'));
    }

}
