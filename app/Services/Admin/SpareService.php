<?php

namespace App\Services\Admin;

use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use App\Models\Spare;
use Illuminate\Database\Eloquent\Model;

class SpareService
{


    public function getAllSpare()
    {
        return Spare::all();
    }

    public function store($data)
    {

        $status = $data['status'] ?? 'active';
        $Spare = Spare::updateOrCreate(

            [
                'title' => $data['name'],
                'sequence' => $data['sequence'],
                'type' => $data['type'],
                'logo_url' => $data['home_image'],
                'image_url' => $data['image'],
                'status' => $status,
                'is_featured' => isset($data['is_featured']) ? 1 : 0,

            ]
        );
        return $Spare;
    }

    public function updateSpare($id, $data)
    {
        $status = $data['status'] ?? 'active';
        $spare = Spare::updateOrCreate(
            ['id' => $id],

            [
                'title' => $data['name'],
                'sequence' => $data['sequence'],
                'type' => $data['type'],
                'logo_url' => $data['home_image'],
                'image_url' => $data['image'],
                'status' => $status,
                'is_featured' => isset($data['is_featured']) ? 1 : 0,

            ]
        );

        return $spare;
    }

    public function deleteSpare($id)
    {
        Spare::where('id', $id)->delete();

        return $id;
    }
}
