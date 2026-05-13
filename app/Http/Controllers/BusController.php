<?php

namespace App\Http\Controllers;

use App\Models\Bus;
use Illuminate\Http\Request;

class BusController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('buses.index', [
            'buses' => Bus::all()
        ]);
    }
    
    // ... rest of the file
}
