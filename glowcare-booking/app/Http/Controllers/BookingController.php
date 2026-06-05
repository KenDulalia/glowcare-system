<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreBookingRequest;
use App\Http\Requests\UpdateBookingStatusRequest;
use App\Models\Booking;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BookingController extends Controller
{
    public function create(): View
    {
        return view('booking', [
            'services' => config('bookings.services'),
        ]);
    }

    public function index(Request $request): View
    {
        $statuses = config('bookings.statuses');
        $currentStatus = $request->query('status');
        $summary = [
            'All' => Booking::count(),
            'Pending' => Booking::where('status', 'Pending')->count(),
            'Confirmed' => Booking::where('status', 'Confirmed')->count(),
            'Cancelled' => Booking::where('status', 'Cancelled')->count(),
        ];

        $bookings = Booking::query()
            ->when(in_array($currentStatus, $statuses, true), function ($query) use ($currentStatus) {
                $query->where('status', $currentStatus);
            })
            ->latest()
            ->get();

        return view('bookings.index', [
            'bookings' => $bookings,
            'currentStatus' => $currentStatus,
            'summary' => $summary,
            'statuses' => $statuses,
        ]);
    }

    public function store(StoreBookingRequest $request): RedirectResponse
    {
        $bookingData = $request->validated();
        $serviceDetails = config('bookings.services.' . $bookingData['service']);

        $bookingData['service_duration'] = $serviceDetails['duration'];
        $bookingData['service_price'] = $serviceDetails['price'];

        $booking = Booking::create($bookingData);

        return back()->with('success', 'Thanks, ' . $booking->name . '. Your appointment request #' . $booking->id . ' has been saved.');
    }

    public function show(Booking $booking): View
    {
        return view('bookings.show', [
            'booking' => $booking,
            'statuses' => config('bookings.statuses'),
        ]);
    }

    public function updateStatus(UpdateBookingStatusRequest $request, Booking $booking): RedirectResponse
    {
        $statusData = $request->validated();

        $booking->update($statusData);

        return back()->with('success', 'Booking #' . $booking->id . ' was marked as ' . $booking->status . '.');
    }
}
