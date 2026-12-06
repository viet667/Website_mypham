<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Blog;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Carbon;

class BlogController extends Controller
{
    public function index()
    {
        $blogs = Blog::withTrashed()->latest()->paginate(15);
        return view('admin.blogs.index', compact('blogs'));
    }

    public function create()
    {
        return view('admin.blogs.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title'     => 'required|string|max:255',
            'content'   => 'required',
            'thumbnail' => 'nullable|image|max:2048',
        ]);

        $data = $request->only(['title', 'excerpt', 'content']);
        $data['user_id']      = auth()->id();
        $data['slug']         = Str::slug($request->title);
        $data['is_published'] = $request->boolean('is_published');
        $data['published_at'] = $request->boolean('is_published') ? Carbon::now() : null;

        if ($request->hasFile('thumbnail')) {
            $data['thumbnail'] = $request->file('thumbnail')->store('blogs', 'public');
        }

        Blog::create($data);

        return redirect()->route('admin.blogs.index')
                         ->with('success', 'Thêm bài viết thành công!');
    }

    public function edit(Blog $blog)
    {
        return view('admin.blogs.edit', compact('blog'));
    }

    public function update(Request $request, Blog $blog)
    {
        $request->validate([
            'title'     => 'required|string|max:255',
            'content'   => 'required',
            'thumbnail' => 'nullable|image|max:2048',
        ]);

        $data = $request->only(['title', 'excerpt', 'content']);
        $data['slug']         = Str::slug($request->title);
        $data['is_published'] = $request->boolean('is_published');

        if ($request->boolean('is_published') && !$blog->published_at) {
            $data['published_at'] = Carbon::now();
        }

        if ($request->hasFile('thumbnail')) {
            $data['thumbnail'] = $request->file('thumbnail')->store('blogs', 'public');
        }

        $blog->update($data);

        return redirect()->route('admin.blogs.index')
                         ->with('success', 'Cập nhật bài viết thành công!');
    }

    public function destroy(Blog $blog)
    {
        $blog->delete();
        return back()->with('success', 'Xóa bài viết thành công!');
    }
}
