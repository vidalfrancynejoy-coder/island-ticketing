<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Booking;
use App\Models\Boat;
use App\Models\Schedule;

class AdminController extends Controller
{
    // ========================
    // 📊 VIEW BOOKINGS
    // ========================
    public function bookings()
    {
        $bookings = Booking::with(['boat', 'schedule'])->get();
        return view('admin.bookings', compact('bookings'));
    }

    // ========================
    // 🗑️ DELETE BOOKING
    // ========================
    public function deleteBooking($id)
    {
        Booking::findOrFail($id)->delete();
        return back()->with('success', 'Booking deleted!');
    }

    // ========================
    // 📅 ADD SCHEDULE
    // ========================
    public function addSchedule(Request $request)
    {
        Schedule::create([
            'date' => $request->date,
            'time' => $request->time,
            'max_passengers' => $request->max_passengers,
        ]);

        return back()->with('success', 'Schedule added!');
    }

    // ========================
    // 🚤 MONITOR BOATS
    // ========================
    public function boats()
    {
        $boats = Boat::all();

        foreach ($boats as $boat) {
            $boat->booked = Booking::where('boat_id', $boat->id)->count();
        }

        return view('admin.boats', compact('boats'));
    }
}