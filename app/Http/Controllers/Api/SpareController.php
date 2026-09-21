<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Spare;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;

class SpareController extends Controller
{
    public function index($id)
    {
        if (!empty($id)) {
            $Spare = Spare::where('status', 'active')->where('type', $id)->orderBy('sequence', 'asc')
                ->get();
        } else {
            $Spare = Spare::where('status', 'active')->orderBy('sequence', 'asc')
                ->get();
        }

        return response()->json([
            'status' => true,
            'data' => $Spare,
        ]);
    }
}
