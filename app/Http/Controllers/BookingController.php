<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class BookingController extends Controller
{
    public function index(Request $request)
    {

        return response()->json(
            $request->user()->bookings()->with('service')->get()
        );
    }

    public function store(Request $request)
    {

        $validator = Validator::make($request->all(), [
            'service_id' => 'required|exists:services,id',
            'booking_date' => 'required|date|after:now',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'The given data was invalid.',
                'errors' => $validator->errors()
            ], 422);
        }


        $booking = $request->user()->bookings()->create([
            'service_id' => $request->service_id,
            'booking_date' => $request->booking_date,
            'status' => 'confirmed',
        ]);

        return response()->json($booking, 201);
    }
}
