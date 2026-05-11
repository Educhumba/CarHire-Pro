<?php

namespace App\Http\Controllers;

use App\Models\Car;
use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class BookingController extends Controller
{
    public function store(Request $request, Car $car)
    {
        $request->validate([
            'start_date' => 'required|date|after_or_equal:today',
            'end_date' => 'required|date|after_or_equal:start_date',
        ]);

        // 1. calculate days
        $start = Carbon::parse($request->start_date);
        $end = Carbon::parse($request->end_date);

        $days = $start->diffInDays($end) + 1;

        // 2. check availability (simple version)
        if (!Booking::isCarAvailable($car->id, $request->start_date, $request->end_date)) {
            return back()->withErrors('Car is not available for selected dates');
        }

        // 3. total cost
        $total = $days * $car->price_per_day;

        // 4. create booking
        Booking::create([
            'user_id' => auth()->id(),
            'car_id' => $car->id,
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'total_days' => $days,
            'total_amount' => $total,
            'status' => 'pending'
        ]);

        // 5. mark car as booked (optional logic)
        $car->update(['status' => 'booked']);

        return redirect('/cars/' . $car->id)
            ->with('success', 'Booking created successfully!');
    }

    public function approve(Booking $booking)
    {
        // security check
        if (auth()->user()->role !== 'admin') {
            abort(403);
        }

        // update booking
        $booking->update([
            'status' => 'approved'
        ]);

        // mark car as booked
        $booking->car->update([
            'status' => 'booked'
        ]);

        return back()->with('success', 'Booking approved successfully');
    }

    public function reject(Booking $booking)
    {
        if (auth()->user()->role !== 'admin') {
            abort(403);
        }

        // update booking
        $booking->update([
            'status' => 'rejected'
        ]);

        // check if car has other active bookings
        $activeBookings = Booking::where('car_id', $booking->car_id)
            ->where('status', 'approved')
            ->exists();

        if (!$activeBookings) {
            $booking->car->update([
                'status' => 'available'
            ]);
        }

        return back()->with('success', 'Booking rejected successfully');
    }
}