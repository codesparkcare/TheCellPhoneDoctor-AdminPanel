<?php

namespace App\Services\Admin;

use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use App\Models\LiveBanner;
use Illuminate\Database\Eloquent\Model;

class LiveBannerService
{


    public function getAllLiveBanner()
    {
        return LiveBanner::all();
    }

    public function store($data)
    {

        $status = $data['status'] ?? '1';
        $liveBanner = LiveBanner::updateOrCreate(

            [
                'name' => $data['name'],
                'sequence' => $data['sequence'],
                'url' => $data['image'],
                'status' => $status,
            ]
        );
        return $liveBanner;
    }

    public function updateLiveBanner($id, $data)
    {
        $status = $data['status'] ?? 'active';
        $liveBanner = LiveBanner::updateOrCreate(
            ['id' => $id],

            [
                'name' => $data['name'],
                'sequence' => $data['sequence'],
                'url' => $data['image'],
                'status' => $status,
            ]
        );

        return $liveBanner;
    }

    public function deleteLiveBanner($id)
    {
        LiveBanner::where('id', $id)->delete();

        return $id;
    }
}
