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
use Carbon\Carbon;

class OrderController extends Controller
{
    public function index()
    {
        return view('admin.orders.index');
    }

    public function getData(Request $request)
    {
        $user = $request->user();

        $query = Order::query()
            ->join('customers', 'orders.customer_id', '=', 'customers.id')
            ->leftJoin('store', 'orders.store_id', '=', 'store.id')
            ->select(
                'orders.*',
                'customers.name',
                'customers.phone',
                'store.title as store_name'
            )
            ->latest('orders.id');

        if ($user && $user->role == 'staff') {
            $storeId = Vendor::where('email', $user->email)->value('store');
            if ($storeId !== null) {
                $query->where('orders.store_id', $storeId);
            } else {
                $query->whereRaw('1 = 0');
            }
        } elseif ($user && $user->role == 'delivery_person') {
            $query->where('orders.delivery_person_id', $user->id);
        }

        if ($request->filled('date')) {
            $query->whereDate('orders.created_at', $request->date);
        }

        if ($request->filled('status')) {
            $query->where('orders.status', $request->status);
        }

        $orders = $query->get();

        $brandsByOrder = collect();
        if ($orders->isNotEmpty()) {
            $brandsByOrder = OrderDetail::query()
                ->whereIn('order_details.order_id', $orders->pluck('id'))
                ->join('products', 'order_details.product_id', '=', 'products.id')
                ->join('brands', 'products.brand_id', '=', 'brands.id')
                ->select('order_details.order_id', 'brands.slug as brand_name')
                ->get()
                ->groupBy('order_id')
                ->map(fn ($items) => $items->pluck('brand_name')->filter()->unique()->implode(', '));
        }

        return DataTables::of($orders)
            ->addIndexColumn()
            ->addColumn('name', function (Order $order) {
                return $order->name;
            })
            ->addColumn('order_date', function (Order $order) {
                return $order->created_at?->format('d-m-y') ?? '-';
            })
            ->editColumn('service_type', function (Order $order) {
                return filled($order->service_type) ? $order->service_type : '-';
            })
            ->editColumn('store_name', function (Order $order) {
                return filled($order->store_name) ? $order->store_name : '-';
            })
            ->editColumn('pickup_date', function (Order $order) {
                return $this->formatOrderDate($order->pickup_date);
            })
            ->editColumn('pickup_time', function (Order $order) {
                return filled($order->pickup_time) ? $order->pickup_time : '-';
            })
            ->addColumn('brand', function (Order $order) use ($brandsByOrder) {
                $brand = $brandsByOrder->get($order->id);

                return filled($brand) ? $brand : '-';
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

    private function formatOrderDate($date): string
    {
        if (empty($date)) {
            return '-';
        }

        try {
            return Carbon::parse($date)->format('d-m-y');
        } catch (\Throwable $e) {
            return (string) $date;
        }
    }

    public function edit($id)
    {
        $item = $data = array();
        $productID = '';
        // $customer = Auth::user();
        $order = Order::where('orders.id', $id)
            ->join('customers', 'orders.customer_id', '=', 'customers.id')
            ->leftJoin('store', 'orders.store_id', '=', 'store.id') // plural
            ->select('orders.*', 'customers.name', 'customers.phone', 'customers.email', 'store.title as storename') // column 'name'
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
        $deliveryPersons = \App\Models\User::where('role', 'delivery_person')->get();
        // echo '<pre>';
        // print_R($variantID);
        // die("vfv");
        return view('admin.orders.edit', compact('product', 'languages', 'categories', 'brands', 'attributes', 'sizes', 'colors', 'vendors', 'models', 'spares', 'variantID', 'order', 'deliveryPersons'));
    }

    public function update(Request $request, $id)
    {
        $order = Order::findOrFail($id);

        if (!empty($request->variants)) {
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

                // Always update the variant with the new data from the form
                $variantToUpdate = \App\Models\ProductVariant::find($variantId);
                if ($variantToUpdate) {
                    $variantToUpdate->update([
                        'price' => $variantData['productprice'] ?? $variantData['price'] ?? $variantToUpdate->price,
                        'regular_price' => $variantData['regular_price'] ?? $variantToUpdate->regular_price,
                        'discount_price' => $variantData['discount_price'] ?? $variantData['discount'] ?? $variantToUpdate->discount_price,
                        'sequence' => $variantData['sequence'] ?? $variantToUpdate->sequence,
                        'warranty' => $variantData['warranty'] ?? $variantToUpdate->warranty,
                        'warranty_discription' => $variantData['warranty_discription'] ?? $variantToUpdate->warranty_discription,
                        'description' => $variantData['description'] ?? $variantToUpdate->description,
                        'image' => $variantData['image'] ?? $variantToUpdate->image,
                    ]);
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
        }


        $order->update([
            'payment_status' => $request->payment_status,
            'status' => $request->orderStatus,
            'delivery_person_id' => $request->delivery_person_id,
            'additional_charge' => $request->additional_charge ?? 0,
            'total_amount' => $request->total_amount,
            'apply_gst' => $request->apply_gst ?? 0,
            'apply_delivery' => $request->apply_delivery ?? 0,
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
        $lastId = (int) $request->query('last_id', 0);

        $query = Order::query()
            ->leftJoin('customers', 'orders.customer_id', '=', 'customers.id')
            ->select('orders.id', 'orders.status', 'orders.total_amount', 'customers.name as customer_name');

        if ($request->user() && $request->user()->role == 'staff') {
            $store = \App\Models\Vendor::where('email', $request->user()->email)->value('store');
            if ($store) {
                $query->where('orders.store_id', $store);
            }
        } elseif ($request->user() && $request->user()->role == 'delivery_person') {
            $query->where('orders.delivery_person_id', $request->user()->id);
        }

        $latestOrder = $query->where('orders.id', '>', $lastId)
            ->latest('orders.id')
            ->first();

        if ($latestOrder) {
            return response()->json([
                'new_order'     => true,
                'latest_id'     => $latestOrder->id,
                'customer_name' => $latestOrder->customer_name ?? 'Customer',
                'amount'        => $latestOrder->total_amount ?? 0,
                'status'        => $latestOrder->status,
            ]);
        }

        return response()->json(['new_order' => false]);
    }

    public function getVariants(Request $request)
    {
        $model_id = $request->model_id;
        $spare_id = $request->spare_id;

        $product = Product::where('model_id', $model_id)->where('spare_id', $spare_id)->first();
        if ($product) {
            $variants = ProductVariant::with('translations')->where('product_id', $product->id)->get();
            return response()->json(['success' => true, 'variants' => $variants]);
        }

        return response()->json(['success' => false, 'variants' => []]);
    }
}
