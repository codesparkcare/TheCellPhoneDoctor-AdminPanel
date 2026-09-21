<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Models;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;

class ModelsController extends Controller
{
    public function index(Request $request)
    {
        if (isset($request->search) && $request->search == true) {
            $param = $request->param;
            $models = Models::where('status', 'active')
                ->where('slug', 'like', '%' . $param . '%')->orderBy('sequence', 'asc')
                ->get();
        } else {
            $category = $request->category;
            $brand = $request->brand;
            $models = Models::where('status', 'active')
                ->where('category', $category)
                ->where('brand', $brand)->orderBy('sequence', 'asc')
                ->get();
        }

        return response()->json([
            'status' => true,
            'data' => $models,
        ]);
    }
}
