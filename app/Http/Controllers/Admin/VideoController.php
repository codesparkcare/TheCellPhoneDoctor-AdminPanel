<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Language;
use App\Services\Admin\VideoService;
use App\Models\Video;
use Illuminate\Http\Request;

class VideoController extends Controller
{

    protected $VideoService;

    public function __construct(VideoService $videoService)
    {
        $this->videoService = $videoService;
    }

    public function index()
    {
        return view('admin.video.index');
    }

    public function getData(Request $request)
    {
        $video = $this->videoService->getAllVideo();

        return datatables()->of($video)
            ->addColumn('checkbox', function ($row) {
                return '<input type="checkbox" name="ids[]" value="' . $row->id . '">';
            })
            ->addColumn('action', function ($video) {
                return view('admin.video.index', compact('video'));
            })
            ->rawColumns(['checkbox', 'action'])
            ->make(true);
    }

    public function create()
    {
        $languages = Language::where('active', 1)->get();

        return view('admin.video.create', compact('languages'));
    }

    public function store(Request $request)
    {
        $result = $this->videoService->store($request->all());

        if ($result instanceof \Illuminate\Support\MessageBag) {
            return redirect()->back()->withErrors($result)->withInput();
        }

        return redirect()->route('admin.video.index')->with('success', __('Video Created Successfully'));
    }

    public function edit($id)
    {
        $video = Video::findOrFail($id);

        $languages = Language::active()->get();

        return view('admin.video.edit', compact('languages', 'video'));
    }

    public function update(Request $request, $id)
    {

        $result = $this->videoService->updateVideo($id, $request->all());

        if ($result instanceof \Illuminate\Support\MessageBag) {
            return redirect()->back()->withErrors($result)->withInput();
        }

        return redirect()->route('admin.video.index')->with('success', __('Data Updated Successfully'));
    }

    public function destroy($id)
    {
        $result = $this->videoService->deleteVideo($id);

        if ($result) {
            return response()->json([
                'success' => true,
                'message' => __('Video Deleted Successfully'),
            ]);
        } else {
            return response()->json([
                'success' => false,
                'message' => 'Error deleting Video.',
            ]);
        }
    }

    public function destroyall(Request $request)
    {
        $ids = $request->ids;
        if (count($ids) > 0) {
            for ($i = 0; $i < count($ids); $i++) {
                $result = $this->videoService->deleteVideo($ids[$i]);
            }
            return response()->json([
                'success' => true,
                'message' => __('Video Deleted successfully!'),
            ]);
        } else {
            return response()->json([
                'success' => false,
                'message' => __('No Record Found!'),
            ]);
        }
    }

    public function updateStatus(Request $request)
    {
        $video = Video::find($request->id);
        $video->status = (int) $request->status;
        $video->save();

        if ($video) {
            return response()->json([
                'success' => true,
                'message' => 'video Status updated Successfully',
            ]);
        } else {
            return response()->json([
                'success' => false,
                'message' => 'video status could not be updated.',
            ]);
        }
    }

    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,csv,xls'
        ]);
        try {
            set_time_limit(600);
            \Maatwebsite\Excel\Facades\Excel::import(new \App\Imports\VideoImport, $request->file('file'));

            return redirect()->route('admin.video.index')
                ->with('success', __('Data imported successfully!'));
        } catch (\Exception $e) {
            \Log::error('Video import error: ' . $e->getMessage());
            return redirect()->route('admin.video.index')->with('error', __('Error importing data.'));
        }
    }
}
