<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Language;
use App\Services\Admin\ReviewService;
use App\Models\Review;
use Illuminate\Http\Request;

class ReviewController extends Controller
{

    protected $ReviewService;

    public function __construct(ReviewService $reviewService)
    {
        $this->reviewService = $reviewService;
    }

    public function index()
    {
        return view('admin.review.index');
    }

    public function getData(Request $request)
    {
        $review = $this->reviewService->getAllReview();

        return datatables()->of($review)
            ->addColumn('checkbox', function ($row) {
                return '<input type="checkbox" name="ids[]" value="' . $row->id . '">';
            })
            ->addColumn('action', function ($review) {
                return view('admin.review.index', compact('review'));
            })
            ->rawColumns(['checkbox', 'action'])
            ->make(true);
    }

    public function create()
    {
        $languages = Language::where('active', 1)->get();

        return view('admin.review.create', compact('languages'));
    }

    public function store(Request $request)
    {
        $result = $this->reviewService->store($request->all());

        if ($result instanceof \Illuminate\Support\MessageBag) {
            return redirect()->back()->withErrors($result)->withInput();
        }

        return redirect()->route('admin.review.index')->with('success', __('Review Created Successfully'));
    }

    public function edit($id)
    {
        $review = Review::findOrFail($id);

        $languages = Language::active()->get();

        return view('admin.review.edit', compact('languages', 'review'));
    }

    public function update(Request $request, $id)
    {

        $result = $this->reviewService->updateReview($id, $request->all());

        if ($result instanceof \Illuminate\Support\MessageBag) {
            return redirect()->back()->withErrors($result)->withInput();
        }

        return redirect()->route('admin.review.index')->with('success', __('Data Updated Successfully'));
    }

    public function destroy($id)
    {
        $result = $this->reviewService->deleteReview($id);

        if ($result) {
            return response()->json([
                'success' => true,
                'message' => __('Review Deleted Successfully'),
            ]);
        } else {
            return response()->json([
                'success' => false,
                'message' => 'Error deleting Review.',
            ]);
        }
    }

    public function updateStatus(Request $request)
    {
        $review = Review::find($request->id);
        $review->status = (int) $request->status;
        $review->save();

        if ($review) {
            return response()->json([
                'success' => true,
                'message' => 'Review Status updated Successfully',
            ]);
        } else {
            return response()->json([
                'success' => false,
                'message' => 'Review status could not be updated.',
            ]);
        }
    }

    public function destroyall(Request $request)
    {
        $ids = $request->ids;
        if (is_array($ids) && count($ids) > 0) {
            for ($i = 0; $i < count($ids); $i++) {
                $this->reviewService->deleteReview($ids[$i]);
            }
            return response()->json([
                'success' => true,
                'message' => __('Review Deleted successfully!'),
            ]);
        } else {
            return response()->json([
                'success' => false,
                'message' => __('No reviews selected.'),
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
            \Maatwebsite\Excel\Facades\Excel::import(new \App\Imports\ReviewImport, $request->file('file'));

            return redirect()->route('admin.review.index')
                ->with('success', __('Data imported successfully!'));
        } catch (\Exception $e) {
            \Log::error('Review import error: ' . $e->getMessage());
            return redirect()->route('admin.review.index')->with('error', __('Error importing data.'));
        }
    }
}
