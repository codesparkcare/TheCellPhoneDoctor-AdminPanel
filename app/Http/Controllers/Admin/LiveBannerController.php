<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Language;
use App\Services\Admin\LiveBannerService;
use App\Models\LiveBanner;
use Illuminate\Http\Request;

class LiveBannerController extends Controller
{

    protected $LiveBannerService;

    public function __construct(LiveBannerService $liveBannerService)
    {
        $this->liveBannerService = $liveBannerService;
    }

    public function index()
    {
        return view('admin.livebanner.index');
    }

    public function getData(Request $request)
    {
        $livebanner = $this->liveBannerService->getAllLiveBanner();

        return datatables()->of($livebanner)
            ->addColumn('checkbox', function ($row) {
                return '<input type="checkbox" name="ids[]" value="' . $row->id . '">';
            })
            ->addColumn('action', function ($livebanner) {
                return view('admin.livebanner.index', compact('livebanner'));
            })
            ->rawColumns(['checkbox', 'action'])
            ->make(true);
    }

    public function create()
    {
        $languages = Language::where('active', 1)->get();

        return view('admin.livebanner.create', compact('languages'));
    }

    public function store(Request $request)
    {
        $result = $this->liveBannerService->store($request->all());

        if ($result instanceof \Illuminate\Support\MessageBag) {
            return redirect()->back()->withErrors($result)->withInput();
        }

        return redirect()->route('admin.livebanner.index')->with('success', __('Livebanner Created Successfully'));
    }

    public function edit($id)
    {
        $livebanner = LiveBanner::findOrFail($id);

        $languages = Language::active()->get();

        return view('admin.livebanner.edit', compact('languages', 'livebanner'));
    }

    public function update(Request $request, $id)
    {

        $result = $this->liveBannerService->updateLiveBanner($id, $request->all());

        if ($result instanceof \Illuminate\Support\MessageBag) {
            return redirect()->back()->withErrors($result)->withInput();
        }

        return redirect()->route('admin.livebanner.index')->with('success', __('Data Updated Successfully'));
    }

    public function destroy($id)
    {
        $result = $this->liveBannerService->deleteLiveBanner($id);

        if ($result) {
            return response()->json([
                'success' => true,
                'message' => __('LiveBanner Deleted Successfully'),
            ]);
        } else {
            return response()->json([
                'success' => false,
                'message' => 'Error deleting LiveBanner.',
            ]);
        }
    }

    public function updateStatus(Request $request)
    {
        $livebanner = LiveBanner::find($request->id);
        $livebanner->status = (int) $request->status;
        $livebanner->save();

        if ($livebanner) {
            return response()->json([
                'success' => true,
                'message' => 'Livebanner Status updated Successfully',
            ]);
        } else {
            return response()->json([
                'success' => false,
                'message' => 'Livebanner status could not be updated.',
            ]);
        }
    }

    public function destroyall(Request $request)
    {
        $ids = $request->ids;
        if (is_array($ids) && count($ids) > 0) {
            for ($i = 0; $i < count($ids); $i++) {
                $this->liveBannerService->deleteLiveBanner($ids[$i]);
            }
            return response()->json([
                'success' => true,
                'message' => __('LiveBanner Deleted successfully!'),
            ]);
        } else {
            return response()->json([
                'success' => false,
                'message' => __('No live banners selected.'),
            ]);
        }
    }
}
