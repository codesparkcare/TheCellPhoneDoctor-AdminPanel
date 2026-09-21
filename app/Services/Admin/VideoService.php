<?php

namespace App\Services\Admin;

use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use App\Models\Video;
use Illuminate\Database\Eloquent\Model;

class VideoService
{


    public function getAllVideo()
    {
        return Video::all();
    }

    public function store($data)
    {

        $status = $data['status'] ?? '1';
        $video = Video::updateOrCreate(

            [
                'url' => $data['url'],
                'type' => $data['type'],
                'status' => $status,
            ]
        );
        return $video;
    }

    public function updateVideo($id, $data)
    {
        $status = $data['status'] ?? 'active';
        $video = Video::updateOrCreate(
            ['id' => $id],

            [
                'url' => $data['url'],
                'type' => $data['type'],
                'status' => $status,
            ]
        );

        return $video;
    }

    public function deleteVideo($id)
    {
        Video::where('id', $id)->delete();

        return $id;
    }
}
