<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\URL;
use Tests\TestCase;

class AdminOrderListColumnsTest extends TestCase
{
    private array $columns = [
        ['data' => 'id', 'name' => 'id', 'searchable' => 'true', 'orderable' => 'true'],
        ['data' => 'name', 'name' => 'name', 'searchable' => 'true', 'orderable' => 'true'],
        ['data' => 'phone', 'name' => 'phone', 'searchable' => 'true', 'orderable' => 'true'],
        ['data' => 'order_date', 'name' => 'order_date', 'searchable' => 'false', 'orderable' => 'false'],
        ['data' => 'service_type', 'name' => 'service_type', 'searchable' => 'true', 'orderable' => 'true'],
        ['data' => 'store_name', 'name' => 'store_name', 'searchable' => 'true', 'orderable' => 'true'],
        ['data' => 'pickup_date', 'name' => 'pickup_date', 'searchable' => 'true', 'orderable' => 'false'],
        ['data' => 'pickup_time', 'name' => 'pickup_time', 'searchable' => 'true', 'orderable' => 'true'],
        ['data' => 'brand', 'name' => 'brand', 'searchable' => 'true', 'orderable' => 'true'],
        ['data' => 'status', 'name' => 'status', 'searchable' => 'false', 'orderable' => 'false'],
        ['data' => 'total_price', 'name' => 'total_price', 'searchable' => 'false', 'orderable' => 'false'],
        ['data' => 'action', 'name' => 'action', 'searchable' => 'false', 'orderable' => 'false'],
    ];

    protected function setUp(): void
    {
        parent::setUp();

        $compiledPath = sys_get_temp_dir() . '/mobileapp_test_views';
        if (! is_dir($compiledPath)) {
            mkdir($compiledPath, 0777, true);
        }

        Config::set('view.compiled', $compiledPath);
        Config::set('app.url', 'http://localhost');
        URL::forceRootUrl('http://localhost');
        Config::set('database.default', 'sqlite');
        Config::set('database.connections.sqlite.database', ':memory:');
        DB::purge('sqlite');
        DB::reconnect('sqlite');

        $schema = Schema::connection('sqlite');

        $schema->create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->string('password');
            $table->string('role')->default('admin');
            $table->timestamps();
        });

        $schema->create('site_settings', function (Blueprint $table) {
            $table->id();
            $table->boolean('cron')->default(0);
            $table->timestamps();
        });

        $schema->create('customers', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('phone')->nullable();
            $table->timestamps();
        });

        $schema->create('store', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->timestamps();
        });

        $schema->create('brands', function (Blueprint $table) {
            $table->id();
            $table->string('slug');
            $table->timestamps();
        });

        $schema->create('products', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('brand_id')->nullable();
            $table->timestamps();
        });

        $schema->create('orders', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('customer_id')->nullable();
            $table->unsignedBigInteger('store_id')->nullable();
            $table->unsignedBigInteger('delivery_person_id')->nullable();
            $table->string('service_type')->nullable();
            $table->date('pickup_date')->nullable();
            $table->string('pickup_time')->nullable();
            $table->string('status')->default('New Order');
            $table->decimal('total_amount', 10, 2)->default(0);
            $table->timestamps();
        });

        $schema->create('order_details', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('order_id');
            $table->unsignedBigInteger('product_id');
            $table->unsignedBigInteger('variant_id')->nullable();
            $table->integer('quantity')->default(1);
            $table->decimal('price', 10, 2)->default(0);
            $table->timestamps();
        });

        $schema->create('vendors', function (Blueprint $table) {
            $table->id();
            $table->string('email');
            $table->unsignedBigInteger('store')->nullable();
            $table->timestamps();
        });

        DB::table('site_settings')->insert(['id' => 1, 'cron' => 0]);
    }

    private function seedOrders(): array
    {
        $customerId = DB::table('customers')->insertGetId([
            'name' => 'ebbs',
            'phone' => '9585503380',
        ]);

        $storeId = DB::table('store')->insertGetId([
            'title' => 'Chennai Main',
        ]);

        DB::table('vendors')->insert([
            'email' => 'staff@example.com',
            'store' => $storeId,
        ]);

        $appleBrandId = DB::table('brands')->insertGetId(['slug' => 'apple']);
        $samsungBrandId = DB::table('brands')->insertGetId(['slug' => 'samsung']);

        $appleProductId = DB::table('products')->insertGetId(['brand_id' => $appleBrandId]);
        $samsungProductId = DB::table('products')->insertGetId(['brand_id' => $samsungBrandId]);

        $doorStepOrderId = DB::table('orders')->insertGetId([
            'customer_id' => $customerId,
            'store_id' => null,
            'service_type' => 'Door Step',
            'pickup_date' => '2026-11-25',
            'pickup_time' => '3 PM - 6 PM',
            'status' => 'Accept',
            'total_amount' => 14500,
            'created_at' => '2026-11-24 10:00:00',
            'updated_at' => '2026-11-24 10:00:00',
        ]);

        DB::table('order_details')->insert([
            'order_id' => $doorStepOrderId,
            'product_id' => $appleProductId,
            'quantity' => 1,
            'price' => 14500,
        ]);

        $storeOrderId = DB::table('orders')->insertGetId([
            'customer_id' => $customerId,
            'store_id' => $storeId,
            'service_type' => 'Store Visit',
            'pickup_date' => null,
            'pickup_time' => null,
            'status' => 'New Order',
            'total_amount' => 3200,
            'created_at' => '2026-11-23 09:00:00',
            'updated_at' => '2026-11-23 09:00:00',
        ]);

        DB::table('order_details')->insert([
            ['order_id' => $storeOrderId, 'product_id' => $appleProductId, 'quantity' => 1, 'price' => 1200],
            ['order_id' => $storeOrderId, 'product_id' => $samsungProductId, 'quantity' => 1, 'price' => 2000],
            ['order_id' => $storeOrderId, 'product_id' => $appleProductId, 'quantity' => 1, 'price' => 0],
        ]);

        $emptyOrderId = DB::table('orders')->insertGetId([
            'customer_id' => $customerId,
            'store_id' => null,
            'service_type' => null,
            'pickup_date' => null,
            'pickup_time' => null,
            'status' => 'Completed',
            'total_amount' => 999,
            'created_at' => '2026-11-22 08:00:00',
            'updated_at' => '2026-11-22 08:00:00',
        ]);

        return compact('doorStepOrderId', 'storeOrderId', 'emptyOrderId');
    }

    public function test_orders_list_view_displays_requested_columns_after_order_date(): void
    {
        $admin = User::create([
            'name' => 'Admin',
            'email' => 'admin@example.com',
            'password' => bcrypt('password'),
            'role' => 'admin',
        ]);

        $response = $this->actingAs($admin)->get(route('admin.orders.index'));

        $response->assertStatus(200);
        $response->assertSeeInOrder([
            'Order ID',
            'Customer Name',
            'Customer Phone',
            'Order Date',
            'Service Type',
            'Store Name',
            'Preferred Pickup Date',
            'Preferred Time Slot',
            'Brand',
            'Status',
            'Total Price',
            'Actions',
        ]);
        $response->assertSee('scrollX: true', false);
        $response->assertSee("{ data: 'service_type', name: 'service_type' }", false);
        $response->assertSee("{ data: 'store_name', name: 'store_name' }", false);
        $response->assertSee("{ data: 'pickup_date', name: 'pickup_date', orderable: false }", false);
        $response->assertSee("{ data: 'pickup_time', name: 'pickup_time' }", false);
        $response->assertSee("{ data: 'brand', name: 'brand' }", false);
    }

    public function test_orders_data_endpoint_returns_new_columns(): void
    {
        $admin = User::create([
            'name' => 'Admin',
            'email' => 'admin@example.com',
            'password' => bcrypt('password'),
            'role' => 'admin',
        ]);

        $ids = $this->seedOrders();

        $response = $this->actingAs($admin)->postJson(route('admin.orders.data'), [
            'draw' => 1,
            'start' => 0,
            'length' => 10,
            'columns' => $this->columns,
            'order' => [['column' => 0, 'dir' => 'desc']],
            'search' => ['value' => '', 'regex' => 'false'],
        ]);

        $response->assertStatus(200);
        $rows = collect($response->json('data'))->keyBy('id');

        $this->assertSame([
            'order_date' => '24-11-26',
            'service_type' => 'Door Step',
            'store_name' => '-',
            'pickup_date' => '25-11-26',
            'pickup_time' => '3 PM - 6 PM',
            'brand' => 'apple',
        ], [
            'order_date' => $rows[$ids['doorStepOrderId']]['order_date'],
            'service_type' => $rows[$ids['doorStepOrderId']]['service_type'],
            'store_name' => $rows[$ids['doorStepOrderId']]['store_name'],
            'pickup_date' => $rows[$ids['doorStepOrderId']]['pickup_date'],
            'pickup_time' => $rows[$ids['doorStepOrderId']]['pickup_time'],
            'brand' => $rows[$ids['doorStepOrderId']]['brand'],
        ]);

        $this->assertSame([
            'service_type' => 'Store Visit',
            'store_name' => 'Chennai Main',
            'pickup_date' => '-',
            'pickup_time' => '-',
            'brand' => 'apple, samsung',
        ], [
            'service_type' => $rows[$ids['storeOrderId']]['service_type'],
            'store_name' => $rows[$ids['storeOrderId']]['store_name'],
            'pickup_date' => $rows[$ids['storeOrderId']]['pickup_date'],
            'pickup_time' => $rows[$ids['storeOrderId']]['pickup_time'],
            'brand' => $rows[$ids['storeOrderId']]['brand'],
        ]);

        $this->assertSame('-', $rows[$ids['emptyOrderId']]['brand']);
        $this->assertSame('-', $rows[$ids['emptyOrderId']]['service_type']);
    }

    public function test_orders_data_endpoint_supports_global_search_on_new_columns(): void
    {
        $admin = User::create([
            'name' => 'Admin',
            'email' => 'admin@example.com',
            'password' => bcrypt('password'),
            'role' => 'admin',
        ]);

        $ids = $this->seedOrders();

        $searchStore = $this->actingAs($admin)->postJson(route('admin.orders.data'), [
            'draw' => 1,
            'start' => 0,
            'length' => 10,
            'columns' => $this->columns,
            'order' => [['column' => 0, 'dir' => 'desc']],
            'search' => ['value' => 'Chennai Main', 'regex' => 'false'],
        ]);

        $searchStore->assertStatus(200);
        $this->assertCount(1, $searchStore->json('data'));
        $this->assertSame($ids['storeOrderId'], $searchStore->json('data.0.id'));
    }

    public function test_orders_data_endpoint_scopes_orders_for_staff_user(): void
    {
        $staff = User::create([
            'name' => 'Staff',
            'email' => 'staff@example.com',
            'password' => bcrypt('password'),
            'role' => 'staff',
        ]);

        $ids = $this->seedOrders();

        $staffResponse = $this->actingAs($staff)->postJson(route('admin.orders.data'), [
            'draw' => 1,
            'start' => 0,
            'length' => 10,
            'columns' => $this->columns,
            'order' => [['column' => 0, 'dir' => 'desc']],
            'search' => ['value' => '', 'regex' => 'false'],
        ]);

        $staffResponse->assertStatus(200);
        $this->assertCount(1, $staffResponse->json('data'));
        $this->assertSame($ids['storeOrderId'], $staffResponse->json('data.0.id'));
    }
}
