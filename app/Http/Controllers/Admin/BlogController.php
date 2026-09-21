<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Blog;
use App\Models\Language;
use App\Services\Admin\BlogService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Yajra\DataTables\Facades\DataTables;

class BlogController extends Controller
{
    protected $blogService;

    public function __construct(BlogService $blogService)
    {
        $this->blogService = $blogService;
    }

    public function index(Request $request)
    {
        $blog = $this->blogService->getAllBlog();

        return view('admin.blog.index', compact('blog'));
    }

    public function toggleStatus($id, Request $request)
    {
        $blog = Blog::findOrFail($id);
        $blog->status = $request->status;
        $blog->save();

        return response()->json(['message' => 'Blog status updated successfully']);
    }

    public function getData(Request $request)
    {
        $blog = Blog::all();

        return DataTables::of($blog)
            ->addColumn('checkbox', function ($row) {
                return '<input type="checkbox" name="ids[]" value="' . $row->id . '">';
            })
            ->addColumn('image', function ($blog) {

                $imageUrl = $blog->image ?? null;
                return $imageUrl ? '<img src="' . $imageUrl . '" width="50" />' : 'No Image';
            })
            ->addColumn('action', function ($blog) {
                return '<a href="' . route('admin.blog.edit', $blog->id) . '" class="btn btn-primary">Edit</a>
                        <form action="' . route('admin.blog.destroy', $blog->id) . '" method="POST" style="display:inline;">
                            ' . csrf_field() . '
                            ' . method_field('DELETE') . '
                            <button type="submit" class="btn btn-danger">Delete</button>
                        </form>';
            })
            ->rawColumns(['checkbox', 'image', 'action'])
            ->make(true);
    }

    public function create()
    {
        $languages = Language::where('active', 1)->get();

        return view('admin.blog.create', compact('languages'));
    }

    public function store(Request $request)
    {
        $this->blogService->store($request);

        return redirect()->route('admin.blog.index')->with('success', 'Blog');
    }

    public function edit($id)
    {
        $blog = Blog::findOrFail($id);

        $languages = Language::where('active', 1)->get();
        return view('admin.blog.edit', compact('blog', 'languages'));
    }

    public function update(Request $request, $id)
    {
        $this->blogService->update($request, $id);

        return redirect()->route('admin.blog.index')->with('success', 'Blog Updated Successfully!');
    }

    public function destroy($id)
    {
        try {
            $this->blogService->delete($id);

            return response()->json([
                'success' => true,
                'message' => __('cms.banners.deleted'),
            ]);
        } catch (\Exception $e) {
            \Log::error("Error deleting banner with ID {$id}: " . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'An error occurred while deleting the banner.',
            ]);
        }
    }

    public function updateStatus(Request $request)
    {
        // $validated = $request->validate([
        //     'id' => 'required|exists:banners,id',
        //     'status' => 'required|in:0,1',
        // ]);

        try {
            // die($request->id);
            $blog = Blog::findOrFail($request->id);

            $blog->status = $request->status;
            $blog->save();

            return response()->json([
                'success' => true,
                'message' => __('cms.banners.status_updated'),
            ]);
        } catch (\Exception $e) {

            return response()->json([
                'success' => false,
                'message' => 'Error updating Blog status.',
            ]);
        }
    }

    public function destroyall(Request $request)
    {
        $ids = $request->ids;
        if (is_array($ids) && count($ids) > 0) {
            for ($i = 0; $i < count($ids); $i++) {
                $this->blogService->delete($ids[$i]);
            }
            return response()->json([
                'success' => true,
                'message' => __('Blogs Deleted successfully!'),
            ]);
        } else {
            return response()->json([
                'success' => false,
                'message' => __('No blogs selected.'),
            ]);
        }
    }
}
