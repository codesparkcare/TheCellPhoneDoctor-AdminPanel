<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Wishlist;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $category = $request->category;
        $brand = $request->brand;
        $model = $request->model;
        $spare = $request->spare;
        $lang = 'en';
        $customer = $request->user;

        if (empty($customer)) {

            $products = Product::with([

                'variants.translations'
            ])
                ->where('products.status', 1)
                ->where('products.spare_id', $spare)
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
                ])
                ->get()
                ->map(function ($product) {
                    $translation = $product->translations->first();
                    $spare = array();
                    if (!empty($product->variants)) {
                        foreach ($product->variants as $key => $value) {
                            $spare[$key] = $value;
                            $spare[$key]['is_cart'] = 0;
                            $spare[$key]['name'] = $value->translations->first()->name;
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
                        //'rating' => round($product->averageRating(), 1),
                        'spare' =>  $spare

                    ];
                });
        } else {
            $exists = Wishlist::where('customer_id', $customer)->select('variant_id')->get();
            $variantIds = $exists->pluck('variant_id')->toArray();

            $products = Product::with([

                'variants.translations'
            ])
                ->where('products.status', 1)
                ->where('products.spare_id', $spare)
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
                ])
                ->get()
                ->map(function ($product) use ($variantIds) {



                    $translation = $product->translations->first();
                    $spare = array();
                    if (!empty($product->variants)) {
                        foreach ($product->variants as $key => $value) {
                            $spare[$key] = $value;
                            $spare[$key]['is_cart'] = 0;
                            $spare[$key]['name'] = $value->translations->first()->name;
                            if (in_array($value->id, $variantIds)) {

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
                        //'rating' => round($product->averageRating(), 1),
                        'spare' =>  $spare

                    ];
                });
        }

        return response()->json([
            'status' => true,
            'data' => $products,
        ]);
    }
}
