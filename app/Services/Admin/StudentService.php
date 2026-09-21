<?php

namespace App\Services\Admin;

use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use App\Models\Student;
use Illuminate\Database\Eloquent\Model;

class StudentService
{


    public function getAllStudent()
    {
        return Student::all();
    }

    public function store($data)
    {

        $status = $data['status'] ?? '1';
        $student = Student::updateOrCreate(

            [
                'name' => $data['name'],
                // 'sequence' => $data['sequence'],
                'phone' => $data['phone'],
                'place' => $data['place'],
                'status' => $status,
            ]
        );
        return $student;
    }

    public function updateStudent($id, $data)
    {
        $status = $data['status'] ?? 'active';
        $store = Student::updateOrCreate(
            ['id' => $id],

            [

                'name' => $data['name'],
                // 'sequence' => $data['sequence'],
                'phone' => $data['phone'],
                'place' => $data['place'],
                'status' => $status,
            ]
        );

        return $store;
    }

    public function deleteStudent($id)
    {
        Student::where('id', $id)->delete();

        return $id;
    }
}
