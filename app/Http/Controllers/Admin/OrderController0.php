<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderDetail;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;
use App\Models\Product;
use App\Models\Attribute;
use App\Models\AttributeValue;
use App\Models\Brand;
use App\Models\Spare;
use App\Models\Category;
use App\Models\CategoryTranslation;
use App\Models\Models;
use App\Models\Language;
use App\Models\Customer;
use App\Models\ProductAttributeValue;
use App\Models\Vendor;
use App\Services\Admin\CategoryService;
use App\Services\Admin\ProductService;
use App\Services\Admin\SpareService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use App\Imports\ProductImport;
use Maatwebsite\Excel\Facades\Excel;
use App\Models\ProductVariant;

class OrderController extends Controller
{
    public function index()
    {
        return view('admin.orders.index');
    }

    public function getData(Request $request)
    {
        // $status = explode('?', $_SERVER['HTTP_REFERER']);
        // if (!empty($status)) {
        //     $query = Order::query()->where('status', $status)->latest();
        // } else {
        //  $query = Order::query()->latest();
        // }
        if ($request->user()->role == 'staff') {
            $storeId = Vendor::where('email', $request->user()->email)->select('store')->get()->first();
            $query = Order::query()
                ->where('orders.store_id', $storeId->store)
                ->join('customers', 'orders.customer_id', '=', 'customers.id')
                ->select('orders.*', 'customers.name', 'customers.phone')
                ->latest('orders.id')
                //->orderBy('orders.id', 'desc')
                ->get();
        } else {
            $query = Order::query()
                ->join('customers', 'orders.customer_id', '=', 'customers.id')
                ->select('orders.*', 'customers.name', 'customers.phone')
                ->latest('orders.id')
                //->orderBy('orders.id', 'desc')
                ->get();
        }

        return DataTables::of($query)
            ->addIndexColumn()
            ->addColumn('name', function (Order $order) {
                return $order->name;
            })
            ->addColumn('order_date', function (Order $order) {
                return $order->created_at?->format('d-m-y');
            })
            ->addColumn('total_price', function (Order $order) {
                return number_format((float) $order->total_amount, 2);
            })
            ->editColumn('status', function (Order $order) {
                return ucfirst($order->status);
            })
            ->addColumn('action', function (Order $order) {
                return '
                <span class="border border-edit dt-trash rounded-3 d-inline-block"><a href="' . route('admin.orders.edit', $order->id) . '"><i class="bi bi-pencil-fill pencil-edit-color"></i></a></span>
                    <span class="border border-danger dt-trash rounded-3 d-inline-block" onclick="deleteOrder(' . $order->id . ')">
                        <i class="bi bi-trash-fill text-danger"></i>
                    </span>
                ';
            })
            ->rawColumns(['action'])
            ->setRowId('id')
            ->make(true);
    }

    public function edit($id)
    {
        $item = $data = array();
        $productID = '';
        // $customer = Auth::user();
        $order = Order::where('orders.id', $id)
            ->join('customers', 'orders.customer_id', '=', 'customers.id')
            ->leftJoin('store', 'orders.store_id', '=', 'store.id') // plural
            ->select('orders.*', 'customers.name', 'store.title as storename') // column 'name'
            ->first();


        $orderDetails = OrderDetail::where('order_id', $order->id)
            ->get();
        $productID = $orderDetails[0]->product_id;
        $variantID = array();

        for ($j = 0; $j < count($orderDetails); $j++) {

            //$variantID[] = $orderDetails[$j]->variant_id;
            $variantID[] = ProductVariant::where('id', $orderDetails[$j]->variant_id)->get()->first();
            $variantID[$j]['order_price'] = $orderDetails[$j]->price;



            //
            //     // $product =  Product::where('status', 1)
            //     //     ->where('id', $orderDetails[$j]->product_id)
            //     //     ->get()->first();
            //     $productVariant =  ProductVariant::where('id', $orderDetails[$j]->product_id)
            //         ->get()->first();
            //     $item[] = $productVariant;
        }


        $product = Product::with(['translations', 'variants.translations', 'variants.attributeValues', 'images'])->findOrFail($productID);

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
        //for ($j = 0; $j < count($orderDetails); $j++) {
        //variant_id
        // echo '<pre>';
        // print_R($product->variants);
        // die("vf");
        foreach ($product->variants as $variant) {
            $size = $variant->attributeValues->firstWhere('attribute_id', $sizes->first()?->attribute_id);
            $color = $variant->attributeValues->firstWhere('attribute_id', $colors->first()?->attribute_id);
            $variant->size_id = $size?->id;
            $variant->color_id = $color?->id;
        }
        // echo '<pre>';
        // print_R($variantID);
        // die("vfv");
        return view('admin.orders.edit', compact('product', 'languages', 'categories', 'brands', 'attributes', 'sizes', 'colors', 'vendors', 'models', 'spares', 'variantID', 'order'));
    }

    public function update(Request $request, $id)
    {
        $order = Order::findOrFail($id);

        foreach ($request->variants as $variantData) {

            $productID = $request->product_id;
            $variantId = $variantData['id'] ?? null;
            $product = Product::findOrFail($productID);

            if (!$variantId) {
                $existingVariant = $product->variants()->where('variant_slug', $variantData['name'])->first();
                if ($existingVariant) {
                    $variantId = $existingVariant->id;
                } else {
                    $newVariant = $product->variants()->create(['variant_slug' => $variantData['name'], 'price' => $variantData['price'], 'sequence' => $variantData['sequence'], 'description' => $variantData['description'],  'image' => $variantData['image'] ?? null, 'is_primary' => 1, 'discount_price' => $variantData['discount'], 'regular_price' => $variantData['regular_price'], 'warranty' => $variantData['warranty'], 'warranty_discription' => $variantData['warranty_discription']]);

                    $newVariant->translations()->create(['language_code' => $variantData['language_code'] ?? 'en', 'name' => $variantData['name']]);
                    $variantId = $newVariant->id;
                }
            }
            OrderDetail::updateOrCreate(
                [
                    'order_id'   => $id,
                    'variant_id' => $variantId,
                    'product_id' => $productID,
                ],
                [
                    'quantity'   => 1,
                    'price'      => $variantData['price'],
                ]
            );
        }


        $order->update([
            'payment_status' => $request->payment_status,
            'status' => $request->orderStatus,
            'additional_charge' => $request->additional_charge ?? 0,
            'total_amount' => $request->total_amount
        ]);



        return redirect()->route('admin.orders.index')->with('success', 'Status Changed Successfully !');
    }



    public function updateStatus(Request $request)
    {
        $order = Order::findOrFail($request->id);
        $order->update(['status' => $request->status]);

        if ($order) {
            return response()->json([
                'success' => true,
                'message' => 'Order Status Changed Successfully ! ',
            ]);
        } else {
            return response()->json([
                'success' => false,
                'message' => 'Order status could not be updated.',
            ]);
        }
    }

    public function destroy($id)
    {
        $order = Order::findOrFail($id);
        $order->delete();

        return response()->json(['success' => true, 'message' => 'Order deleted successfully.']);
    }
    public function checkNewOrders(Request $request)
    {
        // Get the latest order ID from the database
        $latestOrder = \App\Models\Order::latest('id')->first();
        $lastIdFromBrowser = $request->query('last_id');

        //$latestOrder->id > $lastIdFromBrowser
        if ($latestOrder  && $latestOrder->status == 'New Order') {
            return response()->json([
                'new_order' => true,
                'latest_id' => $latestOrder->id
            ]);
        }

        return response()->json(['new_order' => false]);
    }
}
