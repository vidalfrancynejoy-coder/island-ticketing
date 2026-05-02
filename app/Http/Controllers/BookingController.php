<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Booking;
use App\Models\Schedule;
use App\Models\Boat;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class BookingController extends Controller
{
    public function create()
    {
        $boats = Boat::all();
        $schedules = Schedule::all();

        return view('booking.create', compact('boats', 'schedules'));
    }

    public function store(Request $request)
    {
        // ✅ PRICE LOGIC (MOVED FIRST so it exists before use)
        $price = 200;

        if ($request->category == 'student') {
            $price = 180;
        } elseif ($request->category == 'child') {
            $price = 100;
        } elseif ($request->category == 'senior') {
            $price = 150;
        }

        // ✅ CHECK SCHEDULE CAPACITY
        $schedule = Schedule::find($request->schedule_id);

        if (!$schedule) {
            return back()->with('error', 'Invalid schedule!');
        }

        $scheduleCount = Booking::where('schedule_id', $request->schedule_id)->count();

        if ($scheduleCount >= $schedule->max_passengers) {
            return back()->with('error', 'Schedule is full!');
        }

        // ✅ CHECK BOAT CAPACITY
        $boat = Boat::find($request->boat_id);

        if (!$boat) {
            return back()->with('error', 'Invalid boat!');
        }

        $boatCount = Booking::where('boat_id', $request->boat_id)->count();

        if ($boatCount >= $boat->capacity) {
            return back()->with('error', 'Boat is full!');
        }

        // ✅ SAVE BOOKING (ONLY ONCE)
        $booking = Booking::create([
            'user_id' => auth()->id(),
            'boat_id' => $request->boat_id,
            'schedule_id' => $request->schedule_id,
            'full_name' => $request->full_name,
            'age' => $request->age,
            'address' => $request->address,
            'contact_number' => $request->contact_number,
            'nationality' => $request->nationality,
            'category' => $request->category,
            'price' => $price,
        ]);

        // ✅ GENERATE QR CODE (AFTER SAVE)
        $qr = QrCode::size(200)->generate('Booking ID: ' . $booking->id);

        // ✅ RETURN TICKET VIEW
        return view('ticket', compact('booking', 'qr'));
    }
}