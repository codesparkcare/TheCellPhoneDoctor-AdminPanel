<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Language;
use App\Services\Admin\BrandService;
use App\Services\Admin\CategoryService;
use App\Services\Admin\ModelService;
use App\Models\Category;
use App\Models\Brand;
use App\Models\Models;
use Illuminate\Http\Request;

class ModelController extends Controller
{
    protected $brandService;
    protected $categoryService;
    protected $ModelService;

    public function __construct(CategoryService $categoryService, BrandService $brandService, ModelService $modelService)
    {
        $this->categoryService = $categoryService;
        $this->brandService = $brandService;
        $this->modelService = $modelService;
    }

    public function index()
    {
        $categories = Category::with('translations')->get();
        $brands = Brand::with('translations')->get();
        return view('admin.models.index',  compact('categories', 'brands'));
    }

    public function getData(Request $request)
    {
        return $this->modelService->getAllModels($request);
    }

    public function create()
    {
        $languages = Language::where('active', 1)->get();
        $categories = Category::with('translations')->get();
        $brands = Brand::with('translations')->get();
        return view('admin.models.create', compact('languages', 'categories', 'brands'));
    }

    public function store(Request $request)
    {
        // $rules = [
        //     'logo_url' => 'nullable|file|image|mimes:jpeg,png,jpg,gif,svg,webp|max:10000',
        //     'translations' => 'required|array',
        // ];

        // foreach ($request->input('translations', []) as $lang => $data) {
        //     $rules["translations.$lang.name"] = 'required|string|max:255';
        //     $rules["translations.$lang.description"] = 'required|string|min:5';
        // }

        // $validated = $request->validate($rules);

        $result = $this->modelService->store($request->all());

        if ($result instanceof \Illuminate\Support\MessageBag) {
            return redirect()->back()->withErrors($result)->withInput();
        }

        return redirect()->route('admin.models.index')->with('success', __('Models Created Successfully'));
    }

    public function edit($id)
    {

        $categories = Category::with('translations')->get();

        $brands = Brand::with('translations')->get();
        $model = Models::findOrFail($id);

        $languages = Language::active()->get();

        return view('admin.models.edit', compact('brands', 'languages', 'categories', 'model'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'logo_url' => 'nullable|file|image|mimes:jpeg,png,jpg,gif,svg|max:10000',

        ]);

        $result = $this->modelService->updateModel($id, $request->all());

        if ($result instanceof \Illuminate\Support\MessageBag) {
            return redirect()->back()->withErrors($result)->withInput();
        }

        return redirect()->route('admin.models.index')->with('success', __('Models Updated Successfully'));
    }

    public function destroy($id)
    {
        $result = $this->modelService->deleteModel($id);

        if ($result) {
            return response()->json([
                'success' => true,
                'message' => __('Models Deleted Successfully'),
            ]);
        } else {
            return response()->json([
                'success' => false,
                'message' => 'Error deleting Models.',
            ]);
        }
    }

    public function updateStatus(Request $request)
    {
        $request->validate([
            'id' => 'required|exists:brands,id',
            'status' => 'required|boolean',
        ]);
        $model = Models::find($request->id);
        $model->status = $request->status;
        $model->save();

        if ($model) {
            return response()->json([
                'success' => true,
                'message' => __('Models Status Changed'),
            ]);
        } else {
            return response()->json([
                'success' => false,
                'message' => 'Models status could not be updated.',
            ]);
        }
    }
    public function getmodels(Request $request)
    {
        $categoryId = $request->category_id;
        $brandId = $request->brand_id;

        $models = Models::where('category', $categoryId)->where('brand', $brandId)->pluck('slug', 'id');
        return response()->json($models);
    }
    public function destroyall(Request $request)
    {
        $ids = $request->ids;
        if (count($ids) > 0) {
            for ($i = 0; $i < count($ids); $i++) {
                $result = $this->modelService->deleteModel($ids[$i]);
            }
            return response()->json([
                'success' => true,
                'message' => __('Models Deleted successfully!'),
            ]);
        } else {
            return response()->json([
                'success' => false,
                'message' => __('No Record Found!'),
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
            \Maatwebsite\Excel\Facades\Excel::import(new \App\Imports\ModelImport, $request->file('file'));

            return redirect()->route('admin.models.index')
                ->with('success', __('Data imported successfully!'));
        } catch (\Exception $e) {
            \Log::error('Model import error: ' . $e->getMessage());
            return redirect()->route('admin.models.index')->with('error', __('Error importing data.'));
        }
    }

    public function export()
    {
        return \Maatwebsite\Excel\Facades\Excel::download(new \App\Exports\ModelExport, 'models.xlsx');
    }
}
