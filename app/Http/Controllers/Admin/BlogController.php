<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Blog;
use App\Models\BlogComment;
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
        $data['slug']         = $this->uniqueSlug($request->title);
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
        $data['slug']         = $this->uniqueSlug($request->title, $blog->id);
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

    // Danh sách bình luận chờ duyệt / đã duyệt
    public function comments()
    {
        $comments = BlogComment::with(['blog', 'user'])->latest()->paginate(20);
        return view('admin.blogs.comments', compact('comments'));
    }

    // Duyệt / bỏ duyệt bình luận
    public function toggleComment(BlogComment $comment)
    {
        $comment->update(['is_approved' => !$comment->is_approved]);
        return back()->with('success', $comment->is_approved ? 'Đã duyệt bình luận!' : 'Đã ẩn bình luận!');
    }

    // Xóa bình luận
    public function destroyComment(BlogComment $comment)
    {
        $comment->delete();
        return back()->with('success', 'Xóa bình luận thành công!');
    }

    // Tạo slug không trùng (tự thêm hậu tố -2, -3... nếu đã tồn tại)
    private function uniqueSlug(string $title, ?int $ignoreId = null): string
    {
        $base = Str::slug($title) ?: 'bai-viet';
        $slug = $base;
        $i    = 2;

        while (
            Blog::withTrashed()
                ->where('slug', $slug)
                ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = $base . '-' . $i++;
        }

        return $slug;
    }
}
