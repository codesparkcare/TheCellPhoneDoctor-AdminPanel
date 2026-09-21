<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Vendor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Services\Admin\StoreService;
use Yajra\DataTables\Facades\DataTables;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class VendorController extends Controller
{
    protected $StoreService;

    public function __construct(StoreService $storeService)
    {
        $this->storeService = $storeService;
    }

    public function index()
    {
        return view('admin.vendors.index');
    }

    public function getVendorData()
    {
        $vendors = Vendor::select(['id', 'name', 'email', 'phone', 'status']);

        return DataTables::of($vendors)
            ->addColumn('checkbox', function ($row) {
                return '<input type="checkbox" name="ids[]" value="' . $row->id . '">';
            })
            ->addColumn('action', function ($vendor) {
                return '<span class="border border-danger dt-trash rounded-3 d-inline-block" onclick="deleteVendor(' . $vendor->id . ')"><i class="bi bi-trash-fill text-danger"></i></span>';
            })
            ->rawColumns(['checkbox'], ['action'])
            ->make(true);
    }

    public function create()
    {
        $stores = $this->storeService->getAllStore();
        return view('admin.vendors.create', compact('stores'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:vendors,email',
            'password' => 'required|min:6|confirmed',
            'phone' => 'nullable|string|max:20',
            'status' => 'required|in:active,inactive,banned',
        ]);

        Vendor::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'phone' => $request->phone,
            'store' => $request->store,
            'status' => $request->status,
        ]);
        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'staff'
        ]);

        return redirect()->route('admin.vendors.index')->with('success', 'Staff registered successfully!');
    }


    public function edit($id)
    {
        $stores = $this->storeService->getAllStore();
        $vendors = Vendor::findOrFail($id);

        return view('admin.vendors.edit', compact('stores', 'vendors'));
    }

    public function update(Request $request, $id)
    {
        if (!empty($request->password)) {
            Vendor::updateOrCreate(['id' => $id], [
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'phone' => $request->phone,
                'store' => $request->store,
                'status' => $request->status,
            ]);

            User::updateOrCreate(['email' => $request->email], [
                'name' => $request->name,
                'password' => Hash::make($request->password),

            ]);
        } else {
            Vendor::updateOrCreate(['id' => $id], [
                'name' => $request->name,
                'email' => $request->email,
                'phone' => $request->phone,
                'store' => $request->store,
                'status' => $request->status,
            ]);
            User::updateOrCreate(['email' => $request->email], [
                'name' => $request->name,
            ]);
        }


        return redirect()->route('admin.vendors.index')->with('success', 'Vendor Updated successfully!');
    }

    public function destroy($id)
    {
        $vendor = Vendor::findOrFail($id);
        $vendor->delete();

        return response()->json([
            'success' => true,
            'message' => __('Staff Deleted successfully!'),
        ]);
    }

    public function destroyall(Request $request)
    {
        $ids = $request->ids;
        if (count($ids) > 0) {
            for ($i = 0; $i < count($ids); $i++) {

                $vendor = Vendor::findOrFail($ids[$i]);
                $vendor->delete();;
            }
            return response()->json([
                'success' => true,
                'message' => __('Staff Deleted successfully!'),
            ]);
        } else {
            return response()->json([
                'success' => false,
                'message' => __('No Record Found!'),
            ]);
        }
    }
}
