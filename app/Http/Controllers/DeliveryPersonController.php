<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DeliveryPersonController extends Controller
{
    public function dashboard()
    {
        $user = Auth::user();
        if ($user->role !== 'delivery_person') {
            return redirect('/')->with('error', 'Unauthorized access.');
        }

        $orders = Order::with('customer')
            ->where('delivery_person_id', $user->id)
            ->latest()
            ->get();

        return view('delivery.dashboard', compact('orders'));
    }
}
