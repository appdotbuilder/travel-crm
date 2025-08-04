<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreTravelPackageRequest;
use App\Http\Requests\UpdateTravelPackageRequest;
use App\Models\TravelPackage;
use Inertia\Inertia;

class TravelPackageController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $packages = TravelPackage::with('bookings')
            ->latest()
            ->paginate(10);
        
        return Inertia::render('travel-packages/index', [
            'packages' => $packages
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return Inertia::render('travel-packages/create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreTravelPackageRequest $request)
    {
        $package = TravelPackage::create($request->validated());

        return redirect()->route('travel-packages.show', $package)
            ->with('success', 'Travel package created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(TravelPackage $travelPackage)
    {
        $travelPackage->load(['bookings.client']);
        
        return Inertia::render('travel-packages/show', [
            'package' => $travelPackage
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(TravelPackage $travelPackage)
    {
        return Inertia::render('travel-packages/edit', [
            'package' => $travelPackage
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateTravelPackageRequest $request, TravelPackage $travelPackage)
    {
        $travelPackage->update($request->validated());

        return redirect()->route('travel-packages.show', $travelPackage)
            ->with('success', 'Travel package updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(TravelPackage $travelPackage)
    {
        $travelPackage->delete();

        return redirect()->route('travel-packages.index')
            ->with('success', 'Travel package deleted successfully.');
    }
}