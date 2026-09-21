<?php

namespace App\Services\Admin;

use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use App\Models\CustomerStory;
use App\Models\Customer;
use Illuminate\Database\Eloquent\Model;

class CustomerStoryService
{


    public function getAllStore()
    {
        return CustomerStory::all();
    }

    public function store($data)
    {
        $status = $data['status'] ?? '1';
        $customer_name = Customer::where('id', $data['name'])->get()->first();

        $store = CustomerStory::updateOrCreate(

            [
                'name' => $customer_name->name,
                'c_id' => $data['name'],
                // 'sequence' => $data['sequence'],
                'url' => $data['image'],
                'status' => $status,
            ]
        );
        return $store;
    }

    public function updateStore($id, $data)
    {
        $status = $data['status'] ?? '1';
        $customer_name = Customer::where('id', $data['name'])->get()->first();

        $store = CustomerStory::updateOrCreate(
            ['id' => $id],
            [
                'c_id' => $data['name'],
                'name' => $customer_name->name,
                'url' => $data['image'],
                'status' => $status,
            ]
        );
        return $store;
    }

    public function deleteStore($id)
    {
        CustomerStory::where('id', $id)->delete();

        return $id;
    }
}
