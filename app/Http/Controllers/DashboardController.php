<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Client;
use App\Models\TravelPackage;
use Inertia\Inertia;

class DashboardController extends Controller
{
    /**
     * Display the dashboard.
     */
    public function index()
    {
        $stats = [
            'total_clients' => Client::count(),
            'active_clients' => Client::active()->count(),
            'total_packages' => TravelPackage::count(),
            'active_packages' => TravelPackage::active()->count(),
            'total_bookings' => Booking::count(),
            'confirmed_bookings' => Booking::where('booking_status', 'confirmed')->count(),
            'pending_bookings' => Booking::where('booking_status', 'pending')->count(),
            'total_revenue' => Booking::sum('total_amount'),
            'pending_payments' => Booking::sum('amount_pending'),
        ];
        
        $recentBookings = Booking::with(['client', 'travelPackage'])
            ->latest()
            ->take(5)
            ->get();
            
        $recentClients = Client::latest()
            ->take(5)
            ->get();
            
        $upcomingPackages = TravelPackage::active()
            ->where('start_date', '>', now())
            ->orderBy('start_date')
            ->take(5)
            ->get();
        
        return Inertia::render('dashboard', [
            'stats' => $stats,
            'recentBookings' => $recentBookings,
            'recentClients' => $recentClients,
            'upcomingPackages' => $upcomingPackages,
        ]);
    }
}