<?php

namespace App\Http\Controllers;

use App\Models\Reading;
use Illuminate\Http\Request;

class ReadingController extends Controller
{
    // 1. Get the latest readings for the chart
    public function index()
    {
        // Get the last 50 readings, ordered chronologically
        $readings = Reading::orderBy('created_at', 'desc')
            ->take(50)
            ->get()
            ->reverse()
            ->values();

        return response()->json($readings);
    }

    // 2. Save a new simulated solar reading
    public function store(Request $request)
    {
        // Validate that they actually sent 'watts' and it's a number
        $request->validate([
            'watts' => 'required|integer|min:0'
        ]);

        $reading = Reading::create([
            'watts' => $request->watts
        ]);

        return response()->json($reading, 201);
    }
}