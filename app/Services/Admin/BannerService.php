<?php

namespace App\Services\Admin;

use App\Models\BannerTranslation;
use App\Models\Language;
use App\Models\Banner;
use App\Repositories\Admin\Banner\BannerRepositoryInterface;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BannerService
{
    protected $bannerRepository;

    public function __construct(BannerRepositoryInterface $bannerRepository)
    {
        $this->bannerRepository = $bannerRepository;
    }

    public function getAllBanners()
    {
        return $this->bannerRepository->getAllBanners();
    }

    public function store(Request $request)
    {

        $Banner = Banner::updateOrCreate(

            [
                'name' => $request->name,
                'url' => $request->url,
                'image' => $request->image,
                'sequence' => $request->sequence,


            ]
        );
        return true;
    }

    public function update(Request $request, int $id)
    {

        $Banner = Banner::updateOrCreate(
            ['id' => $id],

            [
                'name' => $request->name,
                'url' => $request->url,
                'image' => $request->image,
                'sequence' => $request->sequence,


            ]
        );
        return true;
    }

    public function delete(int $id)
    {
        $banner = $this->bannerRepository->getBannerById($id);
        $this->bannerRepository->deleteBanner($banner);
    }
}
