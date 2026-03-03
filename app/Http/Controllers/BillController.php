<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;

class BillController extends Controller
{
    /**
     * Calculate electricity bill based on units consumed.
     *
     * @param Request $request
     * @return Response
     */
    public function calculate(Request $request)
    {
        $units = $request->input('units');
        if (!is_numeric($units) || $units < 0) {
            return response()->json(['error' => 'Invalid units value'], 422);
        }

        // Example slab rates
        $bill = 0;
        if ($units <= 100) {
            $bill = $units * 5; // Rs. 5 per unit for first 100 units
        } elseif ($units <= 200) {
            $bill = (100 * 5) + (($units - 100) * 7); // Rs. 7 per unit for next 100 units
        } else {
            $bill = (100 * 5) + (100 * 7) + (($units - 200) * 10); // Rs. 10 per unit above 200 units
        }

        return response()->json([
            'units' => $units,
            'bill' => $bill
        ]);
    }
}
