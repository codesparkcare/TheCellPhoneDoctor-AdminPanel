<?php

// app/Services/Admin/ProductService.php

namespace App\Services\Admin;

use App\Models\Product;
use App\Models\ProductTranslation;
use App\Repositories\Admin\Product\ProductRepository;
use Illuminate\Support\Arr;
use Illuminate\Support\Str;
use Yajra\DataTables\DataTables;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Models;
use App\Models\Spare;
use Illuminate\Database\Eloquent\Model;

class ProductService
{
    protected $productRepository;

    public function __construct(ProductRepository $productRepository)
    {
        $this->productRepository = $productRepository;
    }

    public function getProductsForDataTable($request)
    {



        $products = Product::with([
            'translations',
            'primaryVariant' => function ($q) {
                $q->where('is_primary', 1);
            },
        ])->orderBy('id', 'desc');


        if ($request->category_id) {
            $products->where('category_id', $request->category_id);
        }

        if ($request->brand_id) {
            $products->where('brand_id', $request->brand_id);
        }


        if ($request->spare_id) {
            $products->where('spare_id', $request->spare_id);
        }


        if ($request->model_id) {
            $products->where('model_id', $request->model_id);
        }


        return DataTables::of($products)
            ->addColumn('checkbox', function ($row) {
                return '<input type="checkbox" name="ids[]" value="' . $row->id . '">';
            })
            ->addColumn('brand', function ($product) {

                $brand = Brand::where('id', $product->brand_id)->get()->first();
                return $brand ? $brand->slug : 'No Record'; //TODO
            })
            ->addColumn('product', function ($product) {
                $model = Models::where('id', $product->model_id)->get()->first();
                return $model ? $model->slug : 'No Record'; //TODO
            })
            ->addColumn('spare', function ($product) {

                $spare = Spare::where('id', $product->spare_id)->get()->first();
                return $spare ? $spare->title : 'No Record'; //TODO
            })
            ->addColumn('price', function ($product) {
                $primaryVariant = $product->variants->firstWhere('is_primary', true);

                return $primaryVariant; // $primaryVariant ? 'Rs.' . number_format($primaryVariant->price, 2) : 'No price';
            })
            ->addColumn('status', function ($product) {
                return $product->status;
            })
            ->addColumn('action', function ($product) {
                return '
                        <a href="' . route('admin.products.edit', $product->id) . '" class="btn btn-primary btn-sm">Edit</a>
                        <form action="' . route('admin.products.destroy', $product->id) . '" method="POST" class="d-inline" onsubmit="return confirm(\'Are you sure you want to delete this product?\');">
                            ' . csrf_field() . '
                            ' . method_field('DELETE') . '
                            <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                        </form>';
            })
            ->rawColumns(['checkbox'], ['action'])
            ->make(true);
    }

    public function store(array $translations, array $data)
    {
        $data = Arr::add($data, 'slug', $this->createSlug($data['name']));
        $product = $this->productRepository->store($data);

        foreach ($translations as $languageCode => $translation) {
            ProductTranslation::create([
                'product_id' => $product->id,
                'locale' => $languageCode,
                'language_code' => $languageCode,
                'name' => $translation['name'],
                'description' => $translation['description'] ?? null,
            ]);
        }

        return $product;
    }

    public function update($id, array $data, array $translations)
    {
        try {
            // Update the product using the repository
            $updatedProduct = $this->productRepository->update($id, $data);

            // Handle translations, create or update the translations
            foreach ($translations as $languageCode => $translation) {
                ProductTranslation::updateOrCreate(
                    ['product_id' => $updatedProduct->id, 'language_code' => $languageCode],
                    [
                        'name' => $translation['name'],
                        'description' => $translation['description'] ?? null,
                    ]
                );
            }

            return $updatedProduct;  // Return the updated product
        } catch (\Exception $e) {
            return ['error' => 'Error updating product: ' . $e->getMessage()];
        }
    }

    public function destroy($id)
    {
        try {
            // Call the repository's destroy method
            return $this->productRepository->destroy($id);
        } catch (\Exception $e) {
            // Log the error
            \Log::error("Error deleting product with ID {$id}: " . $e->getMessage());

            return false;  // Indicate failure
        }
    }

    private function createSlug($slug)
    {
        $slug = Str::slug($slug);
        $counter = 1;
        while (Product::where('slug', $slug)->exists()) {
            $slug = $slugBase . '-' . $counter;
            $counter++;
        }

        return $slug;
    }
}
