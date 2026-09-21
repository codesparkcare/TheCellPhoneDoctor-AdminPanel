<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Language;
use App\Services\Admin\StudentService;
use App\Models\Student;
use App\Models\Course;
use Illuminate\Http\Request;

class StudentController extends Controller
{

    protected $StudentService;

    public function __construct(StudentService $studentService)
    {
        $this->studentService = $studentService;
    }

    public function index()
    {
        return view('admin.student.index');
    }

    public function getData(Request $request)
    {
        // $student = $this->studentService->getAllStudent();

        $student = Student::query()
            ->join('course', 'course.id', '=', 'student.course_id')
            ->select('student.*', 'course.title')
            ->latest('student.id')
            ->get();


        return datatables()->of($student)
            ->addColumn('action', function ($student) {
                return view('admin.student.index', compact('student'));
            })
            ->make(true);
    }

    public function create()
    {
        $languages = Language::where('active', 1)->get();

        return view('admin.student.create', compact('languages'));
    }

    public function store(Request $request)
    {
        $result = $this->studentService->store($request->all());

        if ($result instanceof \Illuminate\Support\MessageBag) {
            return redirect()->back()->withErrors($result)->withInput();
        }

        return redirect()->route('admin.student.index')->with('success', __('Student Created Successfully'));
    }

    public function edit($id)
    {
        $student = Student::findOrFail($id);

        $languages = Language::active()->get();

        return view('admin.student.edit', compact('languages', 'student'));
    }

    public function update(Request $request, $id)
    {

        $result = $this->studentService->updateStudent($id, $request->all());

        if ($result instanceof \Illuminate\Support\MessageBag) {
            return redirect()->back()->withErrors($result)->withInput();
        }

        return redirect()->route('admin.student.index')->with('success', __('Data Updated Successfully'));
    }

    public function destroy($id)
    {
        $result = $this->studentService->deleteStudent($id);

        if ($result) {
            return response()->json([
                'success' => true,
                'message' => __('Student Deleted Successfully'),
            ]);
        } else {
            return response()->json([
                'success' => false,
                'message' => 'Error deleting Student.',
            ]);
        }
    }

    public function updateStatus(Request $request)
    {
        $student = Student::find($request->id);
        $student->status = (int) $request->status;
        $student->save();

        if ($student) {
            return response()->json([
                'success' => true,
                'message' => 'student Status updated Successfully',
            ]);
        } else {
            return response()->json([
                'success' => false,
                'message' => 'student status could not be updated.',
            ]);
        }
    }
}
