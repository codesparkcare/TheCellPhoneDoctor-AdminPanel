<?php

namespace App\Services\Admin;

use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use App\Models\Store;
use Illuminate\Database\Eloquent\Model;

class StoreService
{


    public function getAllStore()
    {
        return Store::all();
    }

    public function store($data)
    {

        $status = $data['status'] ?? '1';
        $store = Store::updateOrCreate(

            [
                'title' => $data['name'],
                'sequence' => $data['sequence'],
                'phone' => $data['phone'],
                'city' => $data['city'],
                'timing' => $data['timing'],
                'map' => $data['map'],
                'address' => $data['address'],
                'landmark' => $data['landmark'] ?? null,
                'description' => $data['description'],
                'image' => $data['image'],
                'status' => $status,
                'store_url' => $data['store_url']
            ]
        );
        return $store;
    }

    public function updateStore($id, $data)
    {
        $status = $data['status'] ?? 'active';
        $store = Store::updateOrCreate(
            ['id' => $id],

            [
                'title' => $data['name'],
                'sequence' => $data['sequence'],
                'phone' => $data['phone'],
                'city' => $data['city'],
                'timing' => $data['timing'],
                'map' => $data['map'],
                'address' => $data['address'],
                'landmark' => $data['landmark'] ?? null,
                'description' => $data['description'],
                'image' => $data['image'],
                'status' => $status,
                'store_url' => $data['store_url']
            ]
        );

        return $store;
    }

    public function deleteStore($id)
    {
        Store::where('id', $id)->delete();

        return $id;
    }
}
