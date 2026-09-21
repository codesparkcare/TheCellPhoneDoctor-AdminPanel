<?php

namespace App\Services\Admin;

use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use App\Models\Course;
use Illuminate\Database\Eloquent\Model;

class CourseService
{


    public function getAllStore()
    {
        return Course::all();
    }

    public function store($data)
    {

        $status = $data['status'] ?? '1';
        $store = Course::updateOrCreate(

            [
                'title' => $data['name'],
                'image' => $data['image'],
                // 'sequence' => $data['sequence'],
                'description' => $data['description'],
                'status' => $status,
            ]
        );
        return $store;
    }

    public function updateStore($id, $data)
    {
        $status = $data['status'] ?? '1';


        $store = Course::updateOrCreate(
            ['id' => $id],

            [
                'title' => $data['name'],
                'image' => $data['image'],
                // 'sequence' => $data['sequence'],
                'description' => $data['description'],
                'status' => $status,
            ]
        );

        return $store;
    }

    public function deleteCourse($id)
    {
        Course::where('id', $id)->delete();

        return $id;
    }
}
