<?php

namespace App\Services\Admin;

use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use App\Models\Review;
use Illuminate\Database\Eloquent\Model;

class ReviewService
{


    public function getAllReview()
    {
        return Review::all();
    }

    public function store($data)
    {

        $status = $data['status'] ?? '1';
        $review = Review::updateOrCreate(

            [
                'name' => $data['name'],
                'rating' => $data['rating'],
                'image' => $data['image'],
                'description' => $data['description'],
                'status' => $status,
            ]
        );
        return $review;
    }

    public function updateReview($id, $data)
    {
        $status = $data['status'] ?? 'active';
        $review = Review::updateOrCreate(
            ['id' => $id],

            [
                'name' => $data['name'],
                'rating' => $data['rating'],
                'image' => $data['image'],
                'description' => $data['description'],
                'status' => $status,
            ]
        );

        return $review;
    }

    public function deleteReview($id)
    {
        Review::where('id', $id)->delete();

        return $id;
    }
}
