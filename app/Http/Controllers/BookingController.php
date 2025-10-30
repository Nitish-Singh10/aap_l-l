<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class BookingController extends Controller
{
    public function store(Request $request)
    {
        // 🪵 Log the incoming request for debugging
        Log::info('Incoming Booking Request:', $request->all());

        // ✅ Validate incoming request
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:15',
            'branch' => 'required|string|max:255',
            'date' => 'required|string|max:255',
            'slot_time' => 'required|string|max:255',
            'total' => 'required|numeric',
            'booked_services' => 'required|array',
        ]);

        try {
            // ✅ Create booking record
            $booking = Booking::create($validatedData);

            return response()->json([
                'success' => true,
                'message' => 'Booking created successfully',
                'data' => $booking
            ], 201);

        } catch (\Exception $e) {
            Log::error('Booking creation failed:', ['error' => $e->getMessage()]);

            return response()->json([
                'success' => false,
                'message' => 'Failed to create booking',
                'error' => $e->getMessage(),
            ], 500);
        }
    }
}
