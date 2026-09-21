<?php

namespace App\Services\Admin;


use App\Models\Language;
use App\Models\Blog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BlogService
{


    public function getAllBlog()
    {
        return Blog::all();
    }

    public function store(Request $request)
    {

        $Blog = Blog::updateOrCreate(

            [
                'name' => $request->name,
                'url' => $request->url,
                'image' => $request->image,
                'sequence' => $request->sequence,
                'description' => $request->description,


            ]
        );
        return true;
    }

    public function update(Request $request, int $id)
    {

        $Blog = Blog::updateOrCreate(
            ['id' => $id],

            [
                'name' => $request->name,
                'url' => $request->url,
                'image' => $request->image,
                'sequence' => $request->sequence,
                'description' => $request->description,


            ]
        );
        return true;
    }

    public function delete(int $id)
    {
        // Delete translations
        Blog::where('id', $id)->delete();

        // Delete the banner
        return $id;
    }
}
