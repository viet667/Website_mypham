<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use App\Models\BlogComment;
use Illuminate\Http\Request;

class BlogController extends Controller
{
    // Danh sách bài viết
    public function index()
    {
        $blogs = Blog::published()
            ->latest('published_at')
            ->paginate(9);

        return view('blogs.index', compact('blogs'));
    }

    // Chi tiết bài viết
    public function show($slug)
    {
        $blog = Blog::published()
            ->where('slug', $slug)
            ->with(['comments' => function ($q) {
                $q->where('is_approved', true)->with('user')->oldest();
            }])
            ->firstOrFail();

        // Tăng lượt xem
        $blog->increment('view_count');

        // Bài viết liên quan
        $relatedBlogs = Blog::published()
            ->where('id', '!=', $blog->id)
            ->latest('published_at')
            ->limit(3)
            ->get();

        return view('blogs.show', compact('blog', 'relatedBlogs'));
    }

    // Gửi bình luận (cần đăng nhập, duyệt trước khi hiển thị)
    public function comment(Request $request, $slug)
    {
        $request->validate([
            'content' => 'required|string|min:2|max:1000',
        ], [
            'content.required' => 'Vui lòng nhập nội dung bình luận',
            'content.min'      => 'Bình luận quá ngắn',
            'content.max'      => 'Bình luận tối đa 1000 ký tự',
        ]);

        $blog = Blog::published()->where('slug', $slug)->firstOrFail();

        BlogComment::create([
            'blog_id'     => $blog->id,
            'user_id'     => auth()->id(),
            'content'     => trim($request->content),
            'is_approved' => false,
        ]);

        return back()->with('success', 'Bình luận đã được gửi và đang chờ duyệt!');
    }
}
