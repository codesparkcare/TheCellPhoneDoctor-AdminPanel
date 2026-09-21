<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Banner;
use App\Models\Category;
use App\Models\Models;
use App\Models\Product;
use App\Models\SiteSetting;
use App\Models\Spare;
use App\Models\Brand;
use App\Models\Store;
use App\Services\Admin\BannerService;
use App\Repositories\Admin\Category\CategoryRepositoryInterface;
use App\Services\Admin\BlogService;
use App\Models\Course;
use App\Models\Faq;
use App\Models\Review;
use App\Models\Video;
use App\Models\Student;
use App\Models\LiveBanner;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    protected $bannerService;

    public function __construct(BannerService $bannerService, BlogService $blogService, CategoryRepositoryInterface $categoryRepository)
    {
        $this->bannerService = $bannerService;
        $this->blogService = $blogService;
        $this->categoryRepository = $categoryRepository;
    }


    public function index(Request $request)
    {

        $banners = Banner::with('translations')->orderBy('sequence', 'asc')->where('status', '1')->get();
        $blog = $this->blogService->getAllBlog();
        $categories = self::categories();
        $brands = self::brands();
        $mobileSpares = Spare::orderBy('sequence', 'asc')->where('status', 'active')->where('is_featured', 1)->where('type', '1')->take(9)->get();
        $laptopSpares = Spare::orderBy('sequence', 'asc')->where('status', 'active')->where('is_featured', 1)->where('type', '2')->take(9)->get();
        $spare = $mobileSpares->merge($laptopSpares);
        $store = Store::where('status', '1')->orwhere('status', 'active')->orderBy('sequence', 'asc')
            ->get();

        $review = Review::where('status', 'active')->orwhere('status', '1')->orderBy('id', 'asc')
            ->take(30)->get();

        $faq = Faq::where('status', '1')->orwhere('status', 'active')->orderBy('id', 'asc')
            ->get();

        $video = Video::where('status', 'active')->orwhere('status', '1')->orderBy('id', 'asc')
            ->take(5)->get();
        $livebanner = LiveBanner::where('status', '1')->orwhere('status', 'active')->orderBy('id', 'asc')
            ->get();

        $siteSettings = SiteSetting::first();
        $deliveryCharge = $siteSettings && $siteSettings->delivery_charge !== null ? (float) $siteSettings->delivery_charge : 99.00;

        return response()->json([
            'status' => true,
            'delivery_charge' => $deliveryCharge,
            'banner' => $banners,
            'blog' => $blog,
            'categories' => $categories,
            'brands' => $brands,
            'spare' => $spare,
            'store' =>  $store,
            'review' =>  $review,
            'faq' =>  $faq,
            'video' =>  $video,
            'livebanner' => $livebanner,
        ]);
    }

    public function brands()
    {
        $language = 'en';

        $brands = Brand::with(['translations'])
            ->where('status', 'active')->orderBy('sequence', 'asc')
            ->get()
            ->map(function ($brand) {
                $translation = $brand->translations->first();

                return [
                    'id' => $brand->id,
                    'slug' => $brand->slug,
                    'logo_url' => $brand->logo_url,
                    'category' => $brand->category,
                    'status' => $brand->status,
                    'sequence' => $brand->sequence,
                    'name' => $translation->name ?? null,
                    'description' => $translation->description ?? null,
                ];
            });

        return $brands;
    }


    public function categories()
    {
        $language = 'en';

        $categories = Category::with([
            'translations' => function ($query) use ($language) {
                $query->where('language_code', $language)->orderBy('sequence', 'asc');
            },
            'children.translations',
        ])
            ->where('status', true)
            ->whereNull('parent_category_id')
            ->get()
            ->map(function ($category) {
                $translation = $category->translations->first();

                return [
                    'id' => $category->id,
                    'slug' => $category->slug,
                    'sequence' => $translation->sequence ?? null,
                    'name' => $translation->name ?? 'N/A',
                    'description' => $translation->description ?? null,
                    'image_url' => $translation->image_url ?? null,
                ];
            })->sortBy('sequence')
            ->values();;

        return $categories;
    }

    public function store()
    {
        $store = Store::where('status', '1')->orwhere('status', 'active')->orderBy('sequence', 'asc')
            ->get();

        return response()->json([
            'status' => true,
            'data' => $store,
        ]);
    }
    public function orderstatus()
    {
        $data = array('New Order , Accept , Pick Up , In Processing ,Completed , Dispatch , Cancel ');
        return response()->json([
            'status' => true,
            'data' => $data,
        ]);
    }
    public function video()
    {
        $video = Video::where('status', 'active')->orderBy('id', 'asc')->orwhere('status', '1')
            ->get();
        return response()->json([
            'status' => true,
            'data' => $video,
        ]);
    }

    public function course()
    {
        $video = Video::where('status', 'active')->orderBy('id', 'asc')->orwhere('status', '1')->where('type', 'Course Video')
            ->get();

        $course = Course::where('status', '1')->orderBy('id', 'asc')->orwhere('status', 'active')
            ->get();
        return response()->json([
            'status' => true,
            'video' => $video,
            'data' => $course,
        ]);
    }
    public function courseName()
    {

        $course = Course::where('status', '1')->orderBy('id', 'asc')->orwhere('status', 'active')
            ->select('title', 'id')
            ->get();
        return response()->json([
            'status' => true,
            'data' => $course,
        ]);
    }


    public function review()
    {
        $video = Video::where('status', 'active')->orderBy('id', 'asc')->orwhere('status', '1')->where('type', 'Review Video')
            ->get();
        $review = Review::where('status', 'active')->orwhere('status', '1')->orderBy('id', 'asc')
            ->get();

        return response()->json([
            'status' => true,
            'video' => $video,
            'data' => $review,
        ]);
    }

    public function livebanner()
    {
        $livebanner = LiveBanner::where('status', '1')->orwhere('status', 'active')->orderBy('id', 'asc')
            ->get();

        return response()->json([
            'status' => true,
            'data' => $livebanner,
        ]);
    }

    public function addStudent(Request $request)
    {
        $customer = Student::create(
            [
                'mobile' => $request->mobile,
                'name' => $request->name,
                'place' => $request->place,
                'course_id' => $request->course_id,
                'status' => '1',
            ]
        );

        return response()->json([
            'status' => true,
            'message' => 'User Added successful',
            'customer' => $customer,
        ], 200);
    }
}
