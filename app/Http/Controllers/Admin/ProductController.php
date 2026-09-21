<?php

namespace App\Http\Controllers\Admin;


use App\Http\Controllers\Controller;
use App\Models\Attribute;
use App\Models\AttributeValue;
use App\Models\Brand;
use App\Models\Spare;
use App\Models\Category;
use App\Models\CategoryTranslation;
use App\Models\Models;
use App\Models\Language;
use App\Models\Product;
use App\Models\ProductAttributeValue;
use App\Models\Vendor;
use App\Services\Admin\CategoryService;
use App\Services\Admin\ProductService;
use App\Services\Admin\SpareService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use App\Imports\ProductImport;
use Maatwebsite\Excel\Facades\Excel;
// use Illuminate\Support\Facades\Input;

class ProductController extends Controller
{
    protected $categoryService;

    protected $productService;

    public function __construct(CategoryService $categoryService, ProductService $productService)
    {
        $this->categoryService = $categoryService;
        $this->productService = $productService;
    }

    public function index()
    {
        $categories = Category::with('translations')->get();
        $brands = Brand::with('translations')->get();
        $models = Models::all();
        $spares = Spare::all();
        return view('admin.products.index', compact('categories', 'brands', 'models', 'spares'));
    }

    public function getProducts(Request $request)
    {


        try {
            return $this->productService->getProductsForDataTable($request);
        } catch (\Exception $e) {
            \Log::error('Error fetching product data: ' . $e->getMessage());

            return response()->json(['error' => 'An error occurred while fetching product data.'], 500);
        }
    }

    public function create()
    {
        $vendors = Vendor::all();
        $languages = Language::where('active', 1)->get();
        $categories = Category::with('translations')->get();
        $brands = Brand::with('translations')->get();
        $models = Models::all();
        $spares = Spare::all();

        $attributes = Attribute::with('values.translations')->get();
        $sizes = Attribute::where('name', 'Size')->first()?->values ?? collect();
        $colors = Attribute::where('name', 'Color')->first()?->values ?? collect();
        $attributeSizeMap = ['small' => AttributeValue::where('attribute_id', $sizes->firstWhere('name', 'Small')->id ?? 0)->pluck('id')->first(), 'medium' => AttributeValue::where('attribute_id', $sizes->firstWhere('name', 'Medium')->id ?? 0)->pluck('id')->first(), 'large' => AttributeValue::where('attribute_id', $sizes->firstWhere('name', 'Large')->id ?? 0)->pluck('id')->first()];

        return view('admin.products.create', compact('languages', 'categories', 'brands', 'attributes', 'sizes', 'colors', 'attributeSizeMap', 'vendors', 'models', 'spares'));
    }

    public function store(Request $request)
    {

        $defaultLang = config('app.locale');


        DB::transaction(function () use ($request, $defaultLang) {
            // $defaultName = $request->spareTitle ?? 'product';
            // $slug = $defaultName;
            $product = Product::create(['shop_id' => 1, 'spare_id' => $request->spareTitle, 'category_id' => $request->category_id, 'brand_id' => $request->brand_id, 'model_id' => $request->model_id, 'product_type' => 'variable', 'sequence' => $request->sequence]);


            $variantIndex = 0;
            foreach ($request->variants as $variantData) {


                $variant = $product->variants()->create(['variant_slug' => $variantData['name'] . '-' . uniqid(), 'price' => $variantData['price'], 'sequence' => $variantData['sequence'], 'description' => $variantData['description'],  'image' => $variantData['image'] ?? null, 'is_primary' => 1, 'discount_price' => $variantData['discount'], 'regular_price' => $variantData['regular_price'], 'warranty' => $variantData['warranty'], 'warranty_discription' => $variantData['warranty_discription']]);

                $variant->translations()->create(['language_code' => $variantData['language_code'] ?? 'en', 'name' => $variantData['name']]);


                $variantIndex++;
            }
        });

        return redirect()->route('admin.products.index')->with('success', __('cms.products.success_create'));
    }

    public function generateUniqueSlug($name)
    {
        $slug = Str::slug($name);
        $originalSlug = $slug;
        $count = 1;
        while (Product::where('slug', $slug)->exists()) {
            $slug = $originalSlug . '-' . $count;
            $count++;
        }

        return $slug;
    }

    public function edit($id)
    {
        $product = Product::with(['translations', 'variants.translations', 'variants.attributeValues', 'images'])->findOrFail($id);

        $vendors = Vendor::all();
        $languages = Language::where('active', 1)->get();
        $categories = Category::with('translations')->get();

        $brands = Brand::with('translations')->where('category', $product->category_id)->get();

        $models = Models::where('category', $product->category_id)->where('brand', $product->brand_id)->get();

        $spares = Spare::all();

        $attributes = Attribute::with('values.translations')->get();
        $sizes = Attribute::where('name', 'Size')->first()?->values ?? collect();
        $colors = Attribute::where('name', 'Color')->first()?->values ?? collect();
        $attributeSizeMap = ['small' => AttributeValue::where('attribute_id', $sizes->firstWhere('name', 'Small')->id ?? 0)->pluck('id')->first(), 'medium' => AttributeValue::where('attribute_id', $sizes->firstWhere('name', 'Medium')->id ?? 0)->pluck('id')->first(), 'large' => AttributeValue::where('attribute_id', $sizes->firstWhere('name', 'Large')->id ?? 0)->pluck('id')->first()];
        foreach ($product->variants as $variant) {
            $size = $variant->attributeValues->firstWhere('attribute_id', $sizes->first()?->attribute_id);
            $color = $variant->attributeValues->firstWhere('attribute_id', $colors->first()?->attribute_id);
            $variant->size_id = $size?->id;
            $variant->color_id = $color?->id;
        }
        // echo '<pre>';
        // print_R($product->variants[0]->variant_slug);
        // die("vfv");
        return view('admin.products.edit', compact('product', 'languages', 'categories', 'brands', 'attributes', 'sizes', 'colors', 'vendors', 'models', 'spares'));
    }

    public function update(Request $request, $id)
    {

        $product = Product::findOrFail($id);
        $defaultLang = config('app.locale');

        DB::transaction(function () use ($request, $product, $defaultLang) {


            $product->update(['shop_id' => 1, 'spare_id' => $request->spareTitle, 'category_id' => $request->category_id, 'brand_id' => $request->brand_id, 'model_id' => $request->model_id, 'product_type' => 'variable', 'sequence' => $request->sequence]);


            $product->variants()->delete();
            DB::table('product_variant_attribute_values')->where('product_id', $product->id)->delete();

            $variantIndex = 0;
            foreach ($request->variants as $variantData) {


                $variant = $product->variants()->create(['variant_slug' => $variantData['name'], 'price' => $variantData['price'], 'sequence' => $variantData['sequence'], 'description' => $variantData['description'],  'image' => $variantData['image'] ?? null, 'is_primary' => 1, 'discount_price' => $variantData['discount'], 'regular_price' => $variantData['regular_price'], 'warranty' => $variantData['warranty'], 'warranty_discription' => $variantData['warranty_discription']]);

                $variant->translations()->create(['language_code' => $variantData['language_code'] ?? 'en', 'name' => $variantData['name']]);


                $variantIndex++;
            }


            // foreach ($request->variants as $variantData) {
            //     $variant = $product->variants()->create(['variant_slug' => Str::slug($variantData['name']) . '-' . uniqid(), 'price' => $variantData['price'], 'discount_price' => $variantData['discount_price'] ?? null, 'stock' => $variantData['stock'], 'SKU' => $variantData['SKU'], 'barcode' => $variantData['barcode'] ?? null, 'weight' => $variantData['weight'] ?? null, 'dimensions' => $variantData['dimension'] ?? null, 'is_primary' => 1]);
            //     $variant->translations()->create(['language_code' => $variantData['language_code'] ?? $defaultLang, 'name' => $variantData['name']]);
            //     foreach (['size_id', 'color_id'] as $attrType) {
            //         if (! empty($variantData[$attrType])) {
            //             DB::table('product_variant_attribute_values')->insert(['product_id' => $product->id, 'product_variant_id' => $variant->id, 'attribute_value_id' => $variantData[$attrType], 'created_at' => now(), 'updated_at' => now()]);
            //             ProductAttributeValue::firstOrCreate(['product_id' => $product->id, 'attribute_value_id' => $variantData[$attrType]]);
            //         }
            //     }
            // }
        });

        return redirect()->route('admin.products.index')->with('success', __('cms.products.success_update'));
    }

    public function destroy($id)
    {
        try {
            $result = $this->productService->destroy($id);
            if ($result) {
                return response()->json(['success' => true, 'message' => __('cms.products.success_delete')]);
            }

            return response()->json(['success' => false, 'message' => 'Failed to delete product!']);
        } catch (\Exception $e) {
            \Log::error("Error deleting product with ID {$id}: " . $e->getMessage());

            return response()->json(['success' => false, 'message' => 'An error occurred while deleting the product.']);
        }
    }

    public function updateStatus(Request $request)
    {
        $request->validate(['id' => 'required|exists:products,id', 'status' => 'required|boolean']);
        $product = Product::find($request->id);
        $product->status = $request->status;
        $product->save();
        if ($product) {
            return response()->json(['success' => true, 'message' => 'Product status Changed Successfully']);
        } else {
            return response()->json(['success' => false, 'message' => 'Product status could not be updated.']);
        }
    }
    public function destroyall(Request $request)
    {
        $ids = $request->ids;
        if (count($ids) > 0) {
            for ($i = 0; $i < count($ids); $i++) {
                $result = $this->productService->destroy($ids[$i]);
            }
            return response()->json([
                'success' => true,
                'message' => __('Products Deleted successfully!'),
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
        // // Increase memory and time before processing
        // ini_set('memory_limit', '512M');
        // set_time_limit(600); // 10 minutes

        $request->validate([
            'file' => 'required|mimes:xlsx,csv,xls'
        ]);
        try {
            // Your old set_time_limit can stay as a backup
            set_time_limit(600);

            // The new Chunked Import call
            \Maatwebsite\Excel\Facades\Excel::import(new \App\Imports\ProductImport, $request->file('file'));

            return redirect()->route('admin.products.index')
                ->with('success', __('Data imported successfully!'));
        } catch (\Exception $e) {
            // Helpful for debugging
            return redirect()->route('admin.products.index')->with('success', __('Data imported successfully!'));
        }
        // try {
        //     // // Sets the time limit to 5 minutes
        //     // set_time_limit(300);

        //     // // OR: Sets it to "unlimited" (use with caution!)
        //     // ini_set('max_execution_time', 0);

        //     $rows = Excel::toArray([], $request->file('file'));
        //     // dd($data);
        //     // $rows = Excel::toCollection(null, $request->file('file'))->first();

        //     foreach ($rows[0] as $key => $row) {
        //         if ($key == 0) {
        //             continue;
        //         }

        //         // The new Chunked Import call
        //         \Maatwebsite\Excel\Facades\Excel::import(new \App\Imports\ProductImport, $request->file('file'));

        //         return redirect()->route('admin.products.index')
        //             ->with('success', __('Data imported successfully!'));

        //         // $slug = \Str::slug($row[1]);


        //         // $category = Category::updateOrCreate(['slug' => $slug], [
        //         //     'status' =>  true,
        //         // ]);
        //         // CategoryTranslation::updateOrCreate(['name' => $row[1],], [
        //         //     'category_id' => $category->id,
        //         //     'language_code' => 'en',
        //         //     'image_url' => $row[2],
        //         //     'sequence' => $row[3],
        //         // ]);

        //         // $brand = Brand::updateOrCreate(['slug' => $row[2]], [
        //         //     'logo_url' => $row[3],
        //         //     'status' => true,
        //         //     'sequence' => $row[4],
        //         //     'category' => $row[1],
        //         // ]);


        //         $modelsExits = Models::where('slug', $row[3])->get()->first();



        //         $model =  Models::updateOrCreate(
        //             ['slug' => $row[3]],

        //             [
        //                 'sequence' => $row[5] ?? $modelsExits->sequence ?? null,
        //                 'category' => $row[0],
        //                 'brand' => $row[1],
        //                 'logo_url' => $row[4] ?? $modelsExits->logo_url ?? null,
        //                 'status' => true,


        //             ]
        //         );


        //         // $spare = Spare::updateOrCreate(
        //         //     ['title' => $row[8],],

        //         //     [
        //         //         'sequence' => $row[11],
        //         //         'logo_url' => $row[9],
        //         //         'image_url' => $row[10],
        //         //         'status' => true,
        //         //         'type' =>  $row[1]
        //         //     ]
        //         // );

        //         $product = Product::updateOrCreate(['shop_id' => 1, 'spare_id' => $row[2], 'category_id' => $row[0], 'brand_id' => $row[1], 'model_id' => $model->id, 'product_type' => 'variable', 'sequence' => 1]);

        //         $sparecount = (count($row) - 6) / 7;

        //         //  $product->variants()->delete();
        //         for ($i = 0; $i < $sparecount; $i++) {
        //             $slug = $row[6 + ($i * 7)];
        //             $variantExits = $product->variants()->where('variant_slug', $slug)->get()->first();

        //             $variant = $product->variants()->updateOrCreate(
        //                 [
        //                     'variant_slug' => $row[6 + ($i * 7)]
        //                 ],
        //                 [ //15
        //                     'sequence' => $row[8 + ($i * 7)] ?? $variantExits->sequence, //16
        //                     'image' => $row[7 + ($i * 7)] ?? $variantExits->image ?? null, //17
        //                     'price' => $row[12 + ($i * 7)] ?? $variantExits->price ?? null, //18
        //                     'regular_price' => $row[10 + ($i * 7)] ?? $variantExits->regular_price ?? null, //18
        //                     'discount_price' => $row[11 + ($i * 7)] ?? $variantExits->discount_price ?? null, //18
        //                     'description' => $row[9 + ($i * 7)] ?? $variantExits->description ?? null, //19
        //                     'is_primary' => 1
        //                 ]
        //             );


        //             $variant->translations()->updateOrCreate(['language_code' => 'en', 'name' => $row[6 + ($i * 7)]]);
        //         }
        //     }

        //     \Session::flash('success', 'Data imported successfully.');
        //     return redirect()->route('admin.products.index')->with('success', __('Data imported successfully!'));
        // } catch (\Exception $e) {
        //     die($e);
        //     \Session::flash('error', $e->getMessage());
        //     return redirect()->route('admin.products.index')->with('success', __('Data imported successfully!'));
        //     // return back()->with('success', 'Data imported successfully!');
        // }
        //Excel::import(new ProductImport, $request->file('file'));
        return redirect()->route('admin.products.index')->with('success', __('Data imported successfully!'));
        //return back()->with('success', 'Data imported successfully!');
    }
}
