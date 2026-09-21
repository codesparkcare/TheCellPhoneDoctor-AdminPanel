<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Language;
use App\Services\Admin\CustomerStoryService;
use App\Models\CustomerStory;
use App\Models\Customer;
use Illuminate\Http\Request;

class CustomerStoryController extends Controller
{

    protected $CustomerStoryService;

    public function __construct(CustomerStoryService $customerStoryService)
    {
        $this->customerStoryService = $customerStoryService;
    }

    public function index()
    {
        return view('admin.customerstory.index');
    }

    public function getData(Request $request)
    {

        $customerstory = $this->customerStoryService->getAllStore();

        return datatables()->of($customerstory)
            // ->addColumn('status', function ($customer) {
            //     return $customer->status == 1 ?
            //         '<span class="badge bg-success">Active</span>' :
            //         '<span class="badge bg-danger">Inactive</span>';
            // })
            // ->addColumn('action', function ($customer) {
            //     return '<span class="border border-danger dt-trash rounded-3 d-inline-block" onclick="deleteCustomer(' . $customer->id . ')"><i class="bi bi-trash-fill text-danger"></i></span>';
            // })
            ->addColumn('checkbox', function ($row) {
                return '<input type="checkbox" name="ids[]" value="' . $row->id . '">';
            })
            ->addColumn('action', function ($customerstory) {
                return view('admin.customerstory.index', compact('customerstory'));
            })
            ->rawColumns(['checkbox', 'action'])
            ->make(true);



        // ->addColumn('action', function ($customerstory) {
        //     return view('admin.customerstory.index', compact('stores'));
        // })
        // ->make(true);
    }

    public function create()
    {
        $customer = Customer::all();
        $languages = Language::where('active', 1)->get();

        return view('admin.customerstory.create', compact('languages', 'customer'));
    }

    public function store(Request $request)
    {
        $result = $this->customerStoryService->store($request->all());

        if ($result instanceof \Illuminate\Support\MessageBag) {
            return redirect()->back()->withErrors($result)->withInput();
        }

        return redirect()->route('admin.customerstory.index')->with('success', __('CustomerStory Created Successfully'));
    }

    public function edit($id)
    {
        $customer = Customer::all();

        $customerstory = CustomerStory::findOrFail($id);
        $languages = Language::active()->get();

        return view('admin.customerstory.edit', compact('languages', 'customerstory', 'customer'));
    }

    public function update(Request $request, $id)
    {

        $result = $this->customerStoryService->updateStore($id, $request->all());

        if ($result instanceof \Illuminate\Support\MessageBag) {
            return redirect()->back()->withErrors($result)->withInput();
        }

        return redirect()->route('admin.customerstory.index')->with('success', __('Data Updated Successfully'));
    }

    public function destroy($id)
    {
        $result = $this->customerStoryService->deleteStore($id);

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

    public function destroyall(Request $request)
    {
        $ids = $request->ids;
        if (is_array($ids) && count($ids) > 0) {
            for ($i = 0; $i < count($ids); $i++) {
                $this->customerStoryService->deleteStore($ids[$i]);
            }
            return response()->json([
                'success' => true,
                'message' => __('Customer Story Deleted successfully!'),
            ]);
        } else {
            return response()->json([
                'success' => false,
                'message' => __('No customer stories selected.'),
            ]);
        }
    }

    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,csv,xls'
        ]);
        try {
            set_time_limit(600);
            \Maatwebsite\Excel\Facades\Excel::import(new \App\Imports\CustomerStoryImport, $request->file('file'));

            return redirect()->route('admin.customerstory.index')
                ->with('success', __('Data imported successfully!'));
        } catch (\Exception $e) {
            \Log::error('CustomerStory import error: ' . $e->getMessage());
            return redirect()->route('admin.customerstory.index')->with('error', __('Error importing data.'));
        }
    }

    public function updateStatus(Request $request)
    {
        $store = CustomerStory::find($request->id);
        $store->status = (int) $request->status;
        $store->save();

        if ($store) {
            return response()->json([
                'success' => true,
                'message' => 'customerstory Status updated Successfully',
            ]);
        } else {
            return response()->json([
                'success' => false,
                'message' => 'customerstory status could not be updated.',
            ]);
        }
    }
}
