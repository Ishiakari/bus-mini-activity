<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class TripController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('trips.index', [
            'trips' => \App\Models\Trip::with(['bus', 'route'])->get()
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('trips.create', [
            'buses' => \App\Models\Bus::all(),
            'routes' => \App\Models\Route::all(),
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'bus_id' => 'required|exists:buses,id',
            'route_id' => 'required|exists:routes,id',
            'departure_date' => 'required|date',
            'departure_hour' => 'required',
            'departure_period' => 'required',
        ]);

        // Combine inputs into a valid timestamp
        $departureTime = \Carbon\Carbon::createFromFormat(
            'Y-m-d h A', 
            $request->departure_date . ' ' . $request->departure_hour . ' ' . $request->departure_period
        );

        \App\Models\Trip::create([
            'bus_id' => $request->bus_id,
            'route_id' => $request->route_id,
            'departure_time' => $departureTime,
        ]);

        return redirect()->route('trips.index')->with('success', 'Trip scheduled successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
