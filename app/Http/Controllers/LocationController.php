<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class LocationController extends Controller
{
    public function search(Request $request)
    {
        $query = trim($request->get('q', ''));

        if (strlen($query) < 3) {
            return response()->json([]);
        }

        $response = Http::withHeaders([
            'User-Agent' => 'MagsaysayHealthcare/1.0 (Laravel Appointment Search)',
            'Accept' => 'application/json',
        ])->get('https://nominatim.openstreetmap.org/search', [
            'q' => $query,
            'format' => 'jsonv2',
            'limit' => 5,
            'addressdetails' => 1,
        ]);

        if (! $response->successful()) {
            return response()->json([
                'error' => 'Unable to fetch locations',
            ], 500);
        }

        return response()->json($response->json());
    }


}
