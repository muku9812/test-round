<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PyramidController extends Controller
{
    public function calculateHeight(Request $request)
    {
        $no_of_blocks = $request->input('no_of_blocks');

        if (!is_numeric($no_of_blocks) || $no_of_blocks < 0) {
            return response()->json(['error' => 'Invalid number of blocks'], 400);
        }

        $n = (int) $no_of_blocks;
        $height = (int) ((-1 + sqrt(1 + 8 * $n)) / 2);

        return response()->json(['The height of the pyramid is ' => $height]);
    }
}
