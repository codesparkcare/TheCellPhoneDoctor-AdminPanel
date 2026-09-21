<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use App\Models\Language;
use App\Services\Admin\BrandService;
use App\Services\Admin\CategoryService;
use App\Models\Category;
use Illuminate\Http\Request;

class BrandController extends Controller
{
    protected $brandService;
    protected $categoryService;

    public function __construct(CategoryService $categoryService, BrandService $brandService)
    {
        $this->categoryService = $categoryService;
        $this->brandService = $brandService;
    }

    public function index()
    {
        return view('admin.brands.index');
    }

    public function getData(Request $request)
    {
        $brands = $this->brandService->getAllBrands();

        return datatables()->of($brands)
            ->addColumn('checkbox', function ($row) {
                return '<input type="checkbox" name="ids[]" value="' . $row->id . '">';
            })
            ->addColumn('parent_category', function ($brand) {
                if ($brand->parentCategory) {
                    $translation = $brand->parentCategory->translations->where('language_code', app()->getLocale())->first();
                    if (!$translation) {
                        $translation = $brand->parentCategory->translations->first();
                    }
                    return $translation ? $translation->name : $brand->parentCategory->slug;
                }
                return 'N/A';
            })
            ->addColumn('action', function ($brand) {
                return view('admin.brands.index', compact('brand'));
            })
            ->rawColumns(['checkbox'], ['action'])
            ->make(true);
    }

    public function create()
    {
        $languages = Language::where('active', 1)->get();
        $categories = Category::with('translations')->get();
        return view('admin.brands.create', compact('languages', 'categories'));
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

        $result = $this->brandService->store($request->all());

        if ($result instanceof \Illuminate\Support\MessageBag) {
            return redirect()->back()->withErrors($result)->withInput();
        }

        return redirect()->route('admin.brands.index')->with('success', __('cms.brands.created'));
    }

    public function edit($id)
    {

        $categories = Category::with('translations')->get();

        $brand = Brand::with('translations')->findOrFail($id);

        $languages = Language::active()->get();

        return view('admin.brands.edit', compact('brand', 'languages', 'categories'));
    }
    public function getbrand($categoryId)
    {

        $brand = Brand::where('category', $categoryId)->pluck('slug', 'id');
        return response()->json($brand);
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'logo_url' => 'nullable|file|image|mimes:jpeg,png,jpg,gif,svg|max:10000',
            'translations' => 'required|array',
        ]);

        $result = $this->brandService->updateBrand($id, $request->all());

        if ($result instanceof \Illuminate\Support\MessageBag) {
            return redirect()->back()->withErrors($result)->withInput();
        }

        return redirect()->route('admin.brands.index')->with('success', __('cms.brands.updated'));
    }

    public function destroy($id)
    {
        $result = $this->brandService->deleteBrand($id);

        if ($result) {
            return response()->json([
                'success' => true,
                'message' => __('cms.brands.deleted'),
            ]);
        } else {
            return response()->json([
                'success' => false,
                'message' => 'Error deleting brand.',
            ]);
        }
    }
    public function destroyall(Request $request)
    {
        $ids = $request->ids;
        if (count($ids) > 0) {
            for ($i = 0; $i < count($ids); $i++) {
                $result = $this->brandService->deleteBrand($ids[$i]);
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

    public function updateStatus(Request $request)
    {
        $request->validate([
            'id' => 'required|exists:brands,id',
            'status' => 'required|boolean',
        ]);

        $brand = Brand::find($request->id);
        $brand->status = $request->status;
        $brand->save();

        if ($brand) {
            return response()->json([
                'success' => true,
                'message' => __('cms.brands.status_updated'),
            ]);
        } else {
            return response()->json([
                'success' => false,
                'message' => 'Brand status could not be updated.',
            ]);
        }
    }
}
