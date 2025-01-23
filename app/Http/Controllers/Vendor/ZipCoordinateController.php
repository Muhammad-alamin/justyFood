<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ZipCoordinate;

class ZipCoordinateController extends Controller
{
    public function getLocations(Request $request)
    {
        $zipcode = $request->input('zipcode');

        // Fetch locations matching the zip code
        $locations = ZipCoordinate::where('zipcode', $zipcode)->get();

        if ($locations->count() > 1) {
            // Multiple locations found
            return response()->json([
                'status' => 'multiple',
                'locations' => $locations,
            ]);
        } elseif ($locations->count() === 1) {
            // Single location found
            return response()->json([
                'status' => 'single',
                'location' => $locations->first()->name,
            ]);
        } else {
            // No locations found
            return response()->json([
                'status' => 'not_found',
                'message' => 'Für diese Postleitzahl wurden keine Standorte gefunden.',
            ]);
        }
    }
}
