<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Apartment;
use App\Services\NotificationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;


class BookingController extends Controller
{
    protected $notificationService;

    public function __construct(NotificationService $notificationService)
    {
        $this->notificationService = $notificationService;
    }

    public function index()
    {
        $user = Auth::user();

        $bookings = Booking::with(['apartment.images', 'apartment.owner'])
            ->where('tenant_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return response()->json($bookings);
    }

    public function show($id)
    {
        $booking = Booking::with(['apartment.images', 'apartment.owner', 'tenant'])
            ->findOrFail($id);

        // Check authorization
        if ($booking->tenant_id !== Auth::id() && $booking->apartment->owner_id !== Auth::id()) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        return response()->json($booking);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'apartment_id' => 'required|exists:apartments,id',
            'check_in_date' => 'required|date|after:today',
            'check_out_date' => 'required|date|after:check_in_date',
            'payment_method' => 'required|string',
            'payment_info' => 'required|array',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $apartment = Apartment::findOrFail($request->apartment_id);

        // Check availability
        if (Booking::checkAvailability($request->apartment_id, $request->check_in_date, $request->check_out_date)) {
            return response()->json(['error' => 'Apartment not available for selected dates'], 400);
        }

        // Calculate total price
        $days = Carbon::parse($request->check_in_date)->diffInDays(Carbon::parse($request->check_out_date));
        $totalPrice = $days * $apartment->price_per_night;

        $booking = Booking::create([
            'apartment_id' => $request->apartment_id,
            'tenant_id' => Auth::id(),
            'check_in_date' => $request->check_in_date,
            'check_out_date' => $request->check_out_date,
            'total_price' => $totalPrice,
            'payment_method' => $request->payment_method,
            'payment_info' => $request->payment_info,
            'status' => 'pending',
        ]);

        // Send notification to owner
        $this->notificationService->sendBookingNotification($apartment->owner, $booking, 'new');

        return response()->json([
            'message' => 'Booking created successfully',
            'booking' => $booking->load('apartment'),
        ], 201);
    }

    public function update(Request $request, $id)
    {
        $booking = Booking::findOrFail($id);

        if ($booking->tenant_id !== Auth::id()) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        if (!in_array($booking->status, ['pending', 'approved'])) {
            return response()->json(['error' => 'Cannot update this booking'], 400);
        }

        $validator = Validator::make($request->all(), [
            'check_in_date' => 'sometimes|date|after:today',
            'check_out_date' => 'sometimes|date|after:check_in_date',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $checkIn = $request->check_in_date ?? $booking->check_in_date;
        $checkOut = $request->check_out_date ?? $booking->check_out_date;

        // Check availability
        if (Booking::checkAvailability($booking->apartment_id, $checkIn, $checkOut, $booking->id)) {
            return response()->json(['error' => 'Apartment not available for selected dates'], 400);
        }

        // Recalculate price if dates changed
        if ($request->has('check_in_date') || $request->has('check_out_date')) {
            $days = Carbon::parse($checkIn)->diffInDays(Carbon::parse($checkOut));
            $booking->total_price = $days * $booking->apartment->price_per_night;
            $booking->status = 'pending'; // Reset to pending for owner approval
        }

        $booking->update($request->only(['check_in_date', 'check_out_date']));

        // Notify owner
        $this->notificationService->sendBookingNotification($booking->apartment->owner, $booking, 'updated');

        return response()->json([
            'message' => 'Booking updated successfully',
            'booking' => $booking,
        ]);
    }

    public function destroy($id)
    {
        $booking = Booking::findOrFail($id);

        if ($booking->tenant_id !== Auth::id()) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        if ($booking->status === 'completed') {
            return response()->json(['error' => 'Cannot cancel completed booking'], 400);
        }

        $booking->update(['status' => 'cancelled']);

        // Notify owner
        $this->notificationService->sendBookingNotification($booking->apartment->owner, $booking, 'cancelled');

        return response()->json(['message' => 'Booking cancelled successfully']);
    }

    public function approve($id)
    {
        $booking = Booking::findOrFail($id);

        if ($booking->apartment->owner_id !== Auth::id()) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        if ($booking->status !== 'pending') {
            return response()->json(['error' => 'Booking is not pending'], 400);
        }

        $booking->update(['status' => 'approved']);

        // Notify tenant
        $this->notificationService->sendBookingNotification($booking->tenant, $booking, 'approved');

        return response()->json([
            'message' => 'Booking approved successfully',
            'booking' => $booking,
        ]);
    }

    public function reject(Request $request, $id)
    {
        $booking = Booking::findOrFail($id);

        if ($booking->apartment->owner_id !== Auth::id()) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        if ($booking->status !== 'pending') {
            return response()->json(['error' => 'Booking is not pending'], 400);
        }

        $booking->update([
            'status' => 'rejected',
            'cancellation_reason' => $request->reason,
        ]);

        // Notify tenant
        $this->notificationService->sendBookingNotification($booking->tenant, $booking, 'rejected');

        return response()->json([
            'message' => 'Booking rejected successfully',
            'booking' => $booking,
        ]);
    }

    public function ownerBookings()
    {
        $apartments = Auth::user()->apartments()->pluck('id');

        $bookings = Booking::with(['apartment.images', 'tenant'])
            ->whereIn('apartment_id', $apartments)
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return response()->json($bookings);
    }
}
