<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Language;
use App\Services\Admin\CourseService;
use App\Models\Course;
use Illuminate\Http\Request;

class CourseController extends Controller
{

    protected $CourseService;

    public function __construct(CourseService $courseService)
    {
        $this->courseService = $courseService;
    }

    public function index()
    {
        return view('admin.course.index');
    }

    public function getData(Request $request)
    {

        $course = $this->courseService->getAllStore();
        return datatables()->of($course)
            ->addColumn('action', function ($course) {
                return view('admin.course.index', compact('course'));
            })
            ->make(true);
    }

    public function create()
    {

        $languages = Language::where('active', 1)->get();

        return view('admin.course.create', compact('languages'));
    }

    public function store(Request $request)
    {
        $result = $this->courseService->store($request->all());

        if ($result instanceof \Illuminate\Support\MessageBag) {
            return redirect()->back()->withErrors($result)->withInput();
        }

        return redirect()->route('admin.course.index')->with('success', __('Course Created Successfully'));
    }

    public function edit($id)
    {
        $course = Course::findOrFail($id);
        $languages = Language::active()->get();

        return view('admin.course.edit', compact('languages', 'course'));
    }

    public function update(Request $request, $id)
    {

        $result = $this->courseService->updateStore($id, $request->all());

        if ($result instanceof \Illuminate\Support\MessageBag) {
            return redirect()->back()->withErrors($result)->withInput();
        }

        return redirect()->route('admin.course.index')->with('success', __('Data Updated Successfully'));
    }

    public function destroy($id)
    {
        $result = $this->courseService->deleteCourse($id);

        if ($result) {
            return response()->json([
                'success' => true,
                'message' => __('Course Deleted Successfully'),
            ]);
        } else {
            return response()->json([
                'success' => false,
                'message' => 'Error deleting Course.',
            ]);
        }
    }

    public function updateStatus(Request $request)
    {
        $store = Course::find($request->id);
        $store->status = (int) $request->status;
        $store->save();

        if ($store) {
            return response()->json([
                'success' => true,
                'message' => 'Course Status updated Successfully',
            ]);
        } else {
            return response()->json([
                'success' => false,
                'message' => 'Course status could not be updated.',
            ]);
        }
    }
}
