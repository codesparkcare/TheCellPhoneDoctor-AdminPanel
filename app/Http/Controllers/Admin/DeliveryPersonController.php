<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Yajra\DataTables\Facades\DataTables;

class DeliveryPersonController extends Controller
{
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $data = User::where('role', 'delivery_person')->latest()->get();
            return Datatables::of($data)
                ->addIndexColumn()
                ->addColumn('action', function($row){
                    $editBtn = '<a href="'.route('admin.delivery-persons.edit', $row->id).'" class="btn btn-sm btn-primary"><i class="bi bi-pencil-fill"></i></a>';
                    $deleteBtn = '<form action="'.route('admin.delivery-persons.destroy', $row->id).'" method="POST" class="d-inline" onsubmit="return confirm(\'Are you sure you want to delete this delivery person?\');">
                                    '.csrf_field().'
                                    '.method_field('DELETE').'
                                    <button type="submit" class="btn btn-sm btn-danger"><i class="bi bi-trash-fill"></i></button>
                                  </form>';
                    return $editBtn . ' ' . $deleteBtn;
                })
                ->rawColumns(['action'])
                ->make(true);
        }
        
        return view('admin.delivery_persons.index');
    }

    public function create()
    {
        return view('admin.delivery_persons.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'delivery_person',
        ]);

        return redirect()->route('admin.delivery-persons.index')
                         ->with('success', 'Delivery Person created successfully.');
    }

    public function edit($id)
    {
        $deliveryPerson = User::findOrFail($id);
        if ($deliveryPerson->role !== 'delivery_person') {
            return redirect()->route('admin.delivery-persons.index')->with('error', 'User is not a delivery person.');
        }

        return view('admin.delivery_persons.edit', compact('deliveryPerson'));
    }

    public function update(Request $request, $id)
    {
        $deliveryPerson = User::findOrFail($id);
        
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,'.$id,
            'password' => 'nullable|string|min:8|confirmed',
        ]);

        $deliveryPerson->name = $request->name;
        $deliveryPerson->email = $request->email;
        if ($request->filled('password')) {
            $deliveryPerson->password = Hash::make($request->password);
        }
        $deliveryPerson->save();

        return redirect()->route('admin.delivery-persons.index')
                         ->with('success', 'Delivery Person updated successfully.');
    }

    public function destroy($id)
    {
        $deliveryPerson = User::findOrFail($id);
        if ($deliveryPerson->role === 'delivery_person') {
            $deliveryPerson->delete();
            return redirect()->route('admin.delivery-persons.index')
                             ->with('success', 'Delivery Person deleted successfully.');
        }
        
        return redirect()->route('admin.delivery-persons.index')
                         ->with('error', 'Cannot delete this user.');
    }
}
