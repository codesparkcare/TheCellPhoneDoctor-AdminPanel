<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Spare;
use App\Models\Wishlist;
use Illuminate\Http\Request;

class ModelDetailsController extends Controller
{
    public function index(Request $request)
    {
        $category = $request->category;
        $brand = $request->brand;
        $model = $request->model;
        $customer = $request->user;

        // Fetch Spares (referred to as Categories in UI) for this type
        $spares = Spare::where('status', 'active')
            ->where('type', $category)
            ->orderBy('sequence', 'asc')
            ->get();

        // Fetch Products for this model (across all spares)
        $productsQuery = Product::with(['variants.translations'])
            ->where('products.status', 1)
            ->where('products.category_id', $category)
            ->where('products.brand_id', $brand)
            ->where('products.model_id', $model)
            ->orderBy('products.sequence', 'asc')
            ->join('brands', function ($join) {
                $join->on('brands.id', '=', 'products.brand_id');
            })
            ->join('model', function ($join) {
                $join->on('model.id', '=', 'products.model_id');
            })
            ->select([
                'products.*',
                'model.slug as slug',
                'brands.slug as brand_name',
                'model.logo_url as logo_url'
            ]);

        $products = $productsQuery->get();

        $variantIds = [];
        if (!empty($customer)) {
            $exists = Wishlist::where('customer_id', $customer)->select('variant_id')->get();
            $variantIds = $exists->pluck('variant_id')->toArray();
        }

        $formattedProducts = $products->map(function ($product) use ($variantIds, $customer) {
            $spare = array();
            if (!empty($product->variants)) {
                foreach ($product->variants as $key => $value) {
                    $spare[$key] = $value;
                    $spare[$key]['is_cart'] = 0;
                    if ($value->translations && $value->translations->first()) {
                        $spare[$key]['name'] = $value->translations->first()->name;
                    }
                    if (!empty($customer) && in_array($value->id, $variantIds)) {
                        $spare[$key]['is_cart'] = 1;
                    } else {
                        $spare[$key]['is_cart'] = 0;
                    }
                }
            }
            // Sort by sequence ascending
            usort($spare, function ($a, $b) {
                return $a['sequence'] <=> $b['sequence'];
            });

            return [
                'id' => $product->id,
                'category' => $product->category_id,
                'brand' => $product->brand_id,
                'model' => $product->model_id,
                'sparetitle' => $product->spare_id,
                'parentname' => $product->brand_name,
                'name' => $product->slug,
                'image' => $product->logo_url,
                'sequence' => $product->sequence,
                'spare' =>  $spare
            ];
        });

        // Group products by sparetitle (which is spare_id)
        $productsBySpare = $formattedProducts->groupBy('sparetitle');

        return response()->json([
            'status' => true,
            'data' => [
                'spares' => $spares,
                'products_by_spare' => $productsBySpare
            ]
        ]);
    }
}
