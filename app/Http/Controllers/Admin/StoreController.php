<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Language;
use App\Services\Admin\StoreService;
use App\Models\Store;
use Illuminate\Http\Request;

class StoreController extends Controller
{

    protected $StoreService;

    public function __construct(StoreService $storeService)
    {
        $this->storeService = $storeService;
    }

    public function index()
    {
        return view('admin.store.index');
    }

    public function getData(Request $request)
    {
        $stores = $this->storeService->getAllStore();

        return datatables()->of($stores)
            ->addColumn('action', function ($stores) {
                return view('admin.store.index', compact('stores'));
            })
            ->make(true);
    }

    public function create()
    {
        $languages = Language::where('active', 1)->get();

        return view('admin.store.create', compact('languages'));
    }

    public function store(Request $request)
    {
        $result = $this->storeService->store($request->all());

        if ($result instanceof \Illuminate\Support\MessageBag) {
            return redirect()->back()->withErrors($result)->withInput();
        }

        return redirect()->route('admin.store.index')->with('success', __('Store Created Successfully'));
    }

    public function edit($id)
    {
        $store = Store::findOrFail($id);

        $languages = Language::active()->get();

        return view('admin.store.edit', compact('languages', 'store'));
    }

    public function update(Request $request, $id)
    {

        $result = $this->storeService->updateStore($id, $request->all());

        if ($result instanceof \Illuminate\Support\MessageBag) {
            return redirect()->back()->withErrors($result)->withInput();
        }

        return redirect()->route('admin.store.index')->with('success', __('Data Updated Successfully'));
    }

    public function destroy($id)
    {
        $result = $this->storeService->deleteStore($id);

        if ($result) {
            return response()->json([
                'success' => true,
                'message' => __('Store Deleted Successfully'),
            ]);
        } else {
            return response()->json([
                'success' => false,
                'message' => 'Error deleting Store.',
            ]);
        }
    }

    public function updateStatus(Request $request)
    {
        $store = Store::find($request->id);
        $store->status = (int) $request->status;
        $store->save();

        if ($store) {
            return response()->json([
                'success' => true,
                'message' => 'Store Status updated Successfully',
            ]);
        } else {
            return response()->json([
                'success' => false,
                'message' => 'Store status could not be updated.',
            ]);
        }
    }
}
