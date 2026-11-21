<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\Wishlist;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use App\Models\Order;
use App\Models\OrderDetail;
use App\Models\Product;
use App\Models\Store;
use App\Models\Models;
use App\Models\ProductVariant;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Razorpay\Api\Api;

class OrderController extends Controller
{
    public function index()
    {
        $data = array();
        $customer = Auth::user();
        $order = Order::where('customer_id', $customer->id)
            ->get();


        for ($i = 0; $i < count($order); $i++) {
            $item = array();
            $orderDetails = OrderDetail::join('products', 'order_details.product_id', '=', 'products.id')
                ->join('model', 'model.id', '=', 'products.model_id')
                ->where('order_id', $order[$i]->id)
                ->select('order_details.*', 'model.slug as product_name', 'model.logo_url as  product_image')
                ->get();

            for ($j = 0; $j < count($orderDetails); $j++) {
                $order[$i]['product_name'] = $orderDetails[$j]->product_name;
                $order[$i]['product_image'] = $orderDetails[$j]->product_image;

                $productVariant =  ProductVariant::where('id', $orderDetails[$j]->variant_id)
                    ->get()->first();
                $item[] = $productVariant;
            }
            $orderVal = $order[$i];
            $orderVal['items'] = $item;
            $data[] = $orderVal;
        }

        $site_settings = \App\Models\SiteSetting::first();
        $delivery_charge = $site_settings ? $site_settings->delivery_charge : 99.00;

        return response()->json(['message' => 'success', 'data' =>  $data, 'delivery_charge' => $delivery_charge], 200);
    }
    public function cart(Request $request)
    {

        $request->validate([
            'product_id' => 'required|exists:products,id',
        ]);

        $customer = Auth::user();

        // Check if product already in wishlist
        $exists = Wishlist::where('customer_id', $customer->id)
            ->where('product_id', $request->product_id)
            ->where('variant_id', $request->variant_id)
            ->exists();

        if ($exists) {
            return response()->json(['message' => 'Already in wishlist'], 200);
        }
        //check spare only chanages
        $getproduct1 = Product::where('id', '=', $request->product_id)->get()->first();
        $existsproductid = Wishlist::where('customer_id', $customer->id)->get()->first();
        if (!empty($existsproductid)) {
            $getproduct2 = Product::where('id', '=', $existsproductid->product_id)->get()->first();
            if ($getproduct1->category_id == $getproduct2->category_id && $getproduct1->brand_id == $getproduct1->brand_id && $getproduct1->model_id == $getproduct1->model_id && $getproduct1->spare_id != $getproduct1->spare_id) {
            } else {
                //clear cart if any exists
                Wishlist::where('customer_id', $customer->id)->where('product_id', '!=', $request->product_id)->delete();
            }
        }


        Wishlist::create([
            'customer_id' => $customer->id,
            'product_id' => $request->product_id,
            'variant_id' => $request->variant_id,
        ]);

        return response()->json(['message' => 'Added to wishlist'], 200);
    }
    public function getCart()
    {
        $user = Auth::user();
        $data = array();
        $has_cart = false;

        $getWhishlist = Wishlist::where('customer_id', $user->id)->get();
        if (count($getWhishlist) > 0) {
            $has_cart = true;
        }

        for ($i = 0; $i < count($getWhishlist); $i++) {
            $product =  Product::where('products.status', 1)
                ->where('products.id', $getWhishlist[$i]->product_id)

                ->join('brands', function ($join) {
                    $join->on('brands.id', '=', 'products.brand_id');
                })

                ->join('model', function ($join) {
                    $join->on('model.id', '=', 'products.model_id');
                })
                ->select([
                    'products.*',
                    'model.slug as name',
                    'brands.slug as parentname',
                    'model.logo_url as image'
                ])


                ->get()->first();
            $product['spare'] =  ProductVariant::where('id', $getWhishlist[$i]->variant_id)
                ->get()->first();
            $data[] = $product;
        }
        // $product = $user->wishlistProducts()
        // ->with(['variants.translations' => function ($q) use ($locale) {
        //     $q->where('id', $locale);
        // }, 'primaryVariant'])
        // // ->withCount('reviews')
        // ->orderBy('wishlists.created_at', 'desc')
        // ->get()->map(function ($product) {
        //     $translation = $product->translations->first();
        //     $spare = array();
        //     if (!empty($product->variants)) {
        //         foreach ($product->variants as $key => $value) {
        //             $spare[$key] = $value;
        //             $spare[$key]['name'] = $value->translations->first()->name;
        //         }
        //     }

        //     return [
        //         'id' => $product->id,
        //         'category' => $product->category_id,
        //         'brand' => $product->brand_id,
        //         'model' => $product->model_id,
        //         'sparetitle' => $product->spare_id,
        //         'sequence' => $product->sequence,
        //         //'rating' => round($product->averageRating(), 1),
        //         'spare' =>  $spare

        //     ];
        // });
        $site_settings = \App\Models\SiteSetting::first();
        $delivery_charge = $site_settings ? $site_settings->delivery_charge : 99.00;
        return response()->json(['message' => 'success', 'has_cart' => $has_cart, 'data' => $data, 'delivery_charge' => $delivery_charge], 200);
    }
    public function createOrder(Request $request)
    {

        $customer = Auth::user();
        $total = 0;
        $item = array();
        $cart = explode(',', $request->variant_id);

        $image = self::upload($request);



        // $folder = 'Order';
        // // create folder inside LFM's photos folder
        // Storage::disk('public')->makeDirectory("photos/1/{$folder}");
        //Storage::disk('public')->makeDirectory("photos/{$folder}");

        //http://localhost/Service/cellphone/cellphone/public/storage/photos/1/slider/contractors-app.png
        //  $url = asset("storage/photos/1/{$folder}/{$filename}");


        // Save Order
        $order = Order::create([
            'customer_id' => $customer->id,
            'address' => '',
            'payment_method' => $request->payment_method,
            'payment_status' => 'Not Paid',
            'store_id' => $request->store_id,
            'total_amount' => $request->totalAmount,
            'images' => $image,
            'service_type' => $request->service_type,
            'delivery_address' => $request->delivery_address,
            'pickup_address' => $request->pickup_address,
            'delivery_map' => $request->delivery_map ?? $request->delivery_address,
            'pickup_map' => $request->pickup_map ?? $request->pickup_address,
            'door_location_map' => $request->door_location_map ?? $request->door_location_address,
            'door_location_address' => $request->door_location_address,
            'doorstep_type' => $request->doorstep_type,
            'delivery_type' => $request->delivery_type,
            'pickup_type' => $request->pickup_type,
            'pickup_date' => $request->pickup_date,
            'pickup_time' => $request->pickup_time,
            'status' => 'New Order',
        ]);

        // Save Order Items
        foreach ($cart as $id) {
            $item[] = self::products($id, $order->id);
        }
        if (!empty($item)) {

            Wishlist::where('customer_id', $customer->id)->delete();

            $store = Store::where('id', $request->store_id)
                ->get();
            return response()->json(['message' => 'success', 'data' =>  $order, 'store' => $store], 200);
        }
        return response()->json(['message' => 'Please try again later'], 400);
    }
    public function upload(Request $request)
    {

        if ($request->hasFile('image')) {

            $image = $request->file('image');

            // Set folder inside LFM
            $folder = 'Order';

            // create folder if not exists
            Storage::disk('public')->makeDirectory("photos/1/{$folder}");

            // filename
            $filename = time() . '.' . $image->getClientOriginalExtension();

            // save image
            Storage::disk('public')->put(
                "photos/1/{$folder}/{$filename}",
                file_get_contents($image)
            );

            return asset("storage/photos/1/{$folder}/{$filename}");
        }

        return false;
    }

    public function products($id, $orderId)
    {
        $products = ProductVariant::where('id', $id)
            ->get()->first();

        $orderItem = OrderDetail::create([
            'order_id' => $orderId,
            'product_id' => $products->product_id,
            'variant_id' => $id,
            'quantity' => 1,
            'price' => $products->price,
            'attributes' => json_encode($products),
        ]);

        return $orderItem->id;
    }
    public function deleteCart($id)
    {
        $customer = Auth::user();
        Wishlist::where('variant_id', $id)->where('customer_id', $customer->id)->delete();
        // Delete the banner
        return response()->json(['message' => 'Cart Deleted Successfully !'], 200);
    }

    public function handlePaymentCallback(Request $request)
    {
        $api = new Api(env('RAZORPAY_KEY_ID'), env('RAZORPAY_KEY_SECRET'));

        try {

            $razorpay_signature = hash_hmac('sha256', $request->razorpay_order_id . '|' . $request->razorpay_payment_id, env('RAZORPAY_KEY_SECRET'));

            $attributes = [
                'razorpay_order_id' => $request->razorpay_order_id,
                'razorpay_payment_id' => $request->razorpay_payment_id,
                'razorpay_signature' => $razorpay_signature
            ];
            $id = $request->orderId;

            // This will throw an exception if the signature is invalid
            $api->utility->verifyPaymentSignature($attributes);

            $order = Order::updateOrCreate(['id' => $id], [
                'payment_status' => 'Paid',
            ]);

            // If it reaches here, payment is AUTHENTIC
            // Now update your Order status in the database
            return response()->json(['status' => true, 'message' => 'Payment Verified Successfully !'], 200);
        } catch (\Exception $e) {
            return response()->json(['status' => false, 'message' => 'Payment Verification Failed!'], 400);
        }
    }
}
