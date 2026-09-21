<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Language;
use App\Services\Admin\FaqService;
use App\Models\Faq;
use Illuminate\Http\Request;

class FaqController extends Controller
{

    protected $FaqService;

    public function __construct(FaqService $faqService)
    {
        $this->faqService = $faqService;
    }

    public function index()
    {
        return view('admin.faq.index');
    }

    public function getData(Request $request)
    {
        $faq = $this->faqService->getAllFaq();

        return datatables()->of($faq)
            ->addColumn('checkbox', function ($row) {
                return '<input type="checkbox" name="ids[]" value="' . $row->id . '">';
            })
            ->addColumn('action', function ($faq) {
                return view('admin.faq.index', compact('faq'));
            })
            ->rawColumns(['action', 'checkbox'])
            ->make(true);
    }

    public function create()
    {
        $languages = Language::where('active', 1)->get();

        return view('admin.faq.create', compact('languages'));
    }

    public function store(Request $request)
    {
        $result = $this->faqService->store($request->all());

        if ($result instanceof \Illuminate\Support\MessageBag) {
            return redirect()->back()->withErrors($result)->withInput();
        }

        return redirect()->route('admin.faq.index')->with('success', __('FAQ Created Successfully'));
    }

    public function edit($id)
    {
        $faq = Faq::findOrFail($id);

        $languages = Language::active()->get();

        return view('admin.faq.edit', compact('languages', 'faq'));
    }

    public function update(Request $request, $id)
    {

        $result = $this->faqService->updateFaq($id, $request->all());

        if ($result instanceof \Illuminate\Support\MessageBag) {
            return redirect()->back()->withErrors($result)->withInput();
        }

        return redirect()->route('admin.faq.index')->with('success', __('Data Updated Successfully'));
    }

    public function destroy($id)
    {
        $result = $this->faqService->deleteFaq($id);

        if ($result) {
            return response()->json([
                'success' => true,
                'message' => __('Faq Deleted Successfully'),
            ]);
        } else {
            return response()->json([
                'success' => false,
                'message' => 'Error deleting Faq.',
            ]);
        }
    }
    public function destroyall(Request $request)
    {
        $ids = $request->ids;
        if (count($ids) > 0) {
            for ($i = 0; $i < count($ids); $i++) {
                $this->faqService->deleteFaq($ids[$i]);
            }
            return response()->json([
                'success' => true,
                'message' => __('FAQ Deleted successfully!'),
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
        $faq = Faq::find($request->id);
        $faq->status = (int) $request->status;
        $faq->save();

        if ($faq) {
            return response()->json([
                'success' => true,
                'message' => 'faq Status updated Successfully',
            ]);
        } else {
            return response()->json([
                'success' => false,
                'message' => 'faq status could not be updated.',
            ]);
        }
    }
}
