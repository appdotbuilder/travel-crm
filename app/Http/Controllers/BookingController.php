<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreBookingRequest;
use App\Http\Requests\UpdateBookingRequest;
use App\Models\Booking;
use App\Models\Client;
use App\Models\TravelPackage;
use Inertia\Inertia;

class BookingController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $bookings = Booking::with(['client', 'travelPackage'])
            ->latest()
            ->paginate(10);
        
        return Inertia::render('bookings/index', [
            'bookings' => $bookings
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $clients = Client::active()->get(['id', 'name', 'email']);
        $packages = TravelPackage::active()->get(['id', 'name', 'destination', 'price', 'available_spots']);
        
        return Inertia::render('bookings/create', [
            'clients' => $clients,
            'packages' => $packages
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreBookingRequest $request)
    {
        $data = $request->validated();
        
        // Generate booking reference
        $data['booking_reference'] = Booking::generateBookingReference();
        
        // Calculate amount pending
        $amountPaid = $data['amount_paid'] ?? 0;
        $data['amount_pending'] = $data['total_amount'] - $amountPaid;
        
        // Determine payment status
        if ($amountPaid === 0.0) {
            $data['payment_status'] = 'pending';
        } elseif ($amountPaid < $data['total_amount']) {
            $data['payment_status'] = 'partial';
        } else {
            $data['payment_status'] = 'paid';
        }
        
        $booking = Booking::create($data);

        return redirect()->route('bookings.show', $booking)
            ->with('success', 'Booking created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Booking $booking)
    {
        $booking->load(['client', 'travelPackage']);
        
        return Inertia::render('bookings/show', [
            'booking' => $booking
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Booking $booking)
    {
        $clients = Client::active()->get(['id', 'name', 'email']);
        $packages = TravelPackage::active()->get(['id', 'name', 'destination', 'price', 'available_spots']);
        
        return Inertia::render('bookings/edit', [
            'booking' => $booking,
            'clients' => $clients,
            'packages' => $packages
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateBookingRequest $request, Booking $booking)
    {
        $data = $request->validated();
        
        // Calculate amount pending
        $amountPaid = $data['amount_paid'] ?? 0;
        $data['amount_pending'] = $data['total_amount'] - $amountPaid;
        
        // Determine payment status
        if ($amountPaid === 0.0) {
            $data['payment_status'] = 'pending';
        } elseif ($amountPaid < $data['total_amount']) {
            $data['payment_status'] = 'partial';
        } else {
            $data['payment_status'] = 'paid';
        }
        
        $booking->update($data);

        return redirect()->route('bookings.show', $booking)
            ->with('success', 'Booking updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Booking $booking)
    {
        $booking->delete();

        return redirect()->route('bookings.index')
            ->with('success', 'Booking deleted successfully.');
    }
}