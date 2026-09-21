<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Language;
use App\Models\Category;
use App\Services\Admin\SpareService;
use App\Models\Spare;
use Illuminate\Http\Request;

class SpareController extends Controller
{

    protected $SpareService;


    public function __construct(SpareService $SpareService)
    {
        $this->spareService = $SpareService;
    }

    public function index()
    {
        return view('admin.spare.index');
    }

    public function getData(Request $request)
    {
        $spare = $this->spareService->getAllSpare();

        return datatables()->of($spare)
            ->addColumn('checkbox', function ($row) {
                return '<input type="checkbox" name="ids[]" value="' . $row->id . '">';
            })
            ->addColumn('type', function ($row) {

                $category = Category::where('id', $row->type)->get()->first();
                return $category ? $category->slug : 'No Record'; //TODO
            })
            ->addColumn('action', function ($spare) {
                return view('admin.spare.index', compact('spare'));
            })
            ->rawColumns(['checkbox'], ['action'])
            ->make(true);
    }

    public function create()
    {
        $categories = Category::with('translations')->get();
        $languages = Language::where('active', 1)->get();
        return view('admin.spare.create', compact('languages', 'categories'));
    }

    public function store(Request $request)
    {

        $result = $this->spareService->store($request->all());

        if ($result instanceof \Illuminate\Support\MessageBag) {
            return redirect()->back()->withErrors($result)->withInput();
        }

        return redirect()->route('admin.spare.index')->with('success', __('Spare Created successfully'));
    }

    public function edit($id)
    {
        $spare = Spare::findOrFail($id);
        $categories = Category::with('translations')->get();
        $languages = Language::active()->get();

        return view('admin.spare.edit', compact('spare', 'languages', 'categories'));
    }

    public function update(Request $request, $id)
    {


        $result = $this->spareService->updateSpare($id, $request->all());

        if ($result instanceof \Illuminate\Support\MessageBag) {
            return redirect()->back()->withErrors($result)->withInput();
        }

        return redirect()->route('admin.spare.index')->with('success', __('Spare updated Successfully'));
    }

    public function destroy($id)
    {
        $result = $this->spareService->deleteSpare($id);

        if ($result) {
            return response()->json([
                'success' => true,
                'message' => __('Spare deleted Successfully'),
            ]);
        } else {
            return response()->json([
                'success' => false,
                'message' => 'Error deleting Spare.',
            ]);
        }
    }
    public function destroyall(Request $request)
    {
        $ids = $request->ids;
        if (count($ids) > 0) {
            for ($i = 0; $i < count($ids); $i++) {
                $result = $this->spareService->deleteSpare($ids[$i]);
            }
            return response()->json([
                'success' => true,
                'message' => __('Spare Deleted successfully!'),
            ]);
        } else {
            return response()->json([
                'success' => false,
                'message' => __('No Record Found!'),
            ]);
        }
    }

    public function updateStatus(Request $request)
    {

        $Spare = Spare::find($request->id);
        $Spare->status = $request->status;
        $Spare->save();

        if ($Spare) {
            return response()->json([
                'success' => true,
                'message' => __('Spare Status updated'),
            ]);
        } else {
            return response()->json([
                'success' => false,
                'message' => 'Spare status could not be updated.',
            ]);
        }
    }
}
