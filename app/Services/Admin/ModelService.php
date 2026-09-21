<?php

namespace App\Services\Admin;

use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use App\Models\Models;
use App\Models\Brand;
use App\Models\Category;
use Illuminate\Database\Eloquent\Model;

class ModelService
{


    public function getAllModels($request)
    {


        $models = Models::select('*')
            ->when($request->filled('category_id'), function ($query) use ($request) {
                $query->where('category', $request->category_id);
            })
            ->when($request->filled('brand_id'), function ($query) use ($request) {
                $query->where('brand', $request->brand_id);
            })
            ->orderBy('id', 'asc'); // good practice
        // ->paginate(20);


        $categories = Category::with('translations')->get();
        return datatables()->of($models)
            ->addColumn('checkbox', function ($row) {
                return '<input type="checkbox" name="ids[]" value="' . $row->id . '">';
            })
            ->addColumn('action', function ($models) use ($categories) {
                return view('admin.models.index', compact('categories', 'models'));
            })
            ->rawColumns(['checkbox'], ['action'])
            ->make(true);
    }

    public function store($data)
    {

        $status = $data['status'] ?? 'active';
        $model = Models::updateOrCreate(

            [
                'slug' => $data['name'],
                'sequence' => $data['sequence'],
                'category' => $data['category_id'],
                'brand' => $data['brand_id'],
                'series' => $data['series'] ?? null,
                'logo_url' => $data['image'],
                'status' => $status,


            ]
        );
        return $model;
    }

    public function updateModel($id, $data)
    {
        $status = $data['status'] ?? 'active';
        $model = Models::updateOrCreate(
            ['id' => $id],

            [
                'slug' => $data['name'],
                'sequence' => $data['sequence'],
                'category' => $data['category_id'],
                'brand' => $data['brand_id'],
                'series' => $data['series'] ?? null,
                'logo_url' => $data['image'],
                'status' => $status,


            ]
        );

        return $model;
    }

    public function deleteModel($id)
    {
        Models::where('id', $id)->delete();

        return $id;
    }

    // public function getBrandById($id)
    // {
    //     return $this->brandRepository->find($id);
    // }

    // public function createBrand(array $data)
    // {
    //     return $this->brandRepository->create($data);
    // }
}
