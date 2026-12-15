<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReviewController extends Controller
{
    // Danh sách tất cả đánh giá
    public function index(Request $request)
    {
        $query = Review::with(['user', 'product', 'order']);

        // Lọc theo số sao
        if ($request->filled('rating')) {
            $query->where('rating', (int) $request->rating);
        }

        // Lọc theo sản phẩm (id)
        if ($request->filled('product_id')) {
            $query->where('product_id', (int) $request->product_id);
        }

        // Tìm theo tên khách, email, tên sản phẩm hoặc nội dung nhận xét
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('comment', 'like', '%' . $search . '%')
                    ->orWhereHas('user', fn($u) => $u->where('name', 'like', '%' . $search . '%')
                        ->orWhere('email', 'like', '%' . $search . '%'))
                    ->orWhereHas('product', fn($p) => $p->withTrashed()->where('name', 'like', '%' . $search . '%'));
            });
        }

        // Sắp xếp
        $sort = $request->input('sort', 'newest');
        match ($sort) {
            'oldest' => $query->oldest(),
            'rating_asc' => $query->orderBy('rating'),
            'rating_desc' => $query->orderByDesc('rating'),
            default  => $query->latest(),
        };

        $reviews = $query->paginate(20)->withQueryString();

        // Thống kê tổng quan (tính trên toàn bộ, không bị ảnh hưởng bộ lọc)
        $totalReviews = Review::count();
        $averageRating = round(Review::avg('rating') ?? 0, 1);
        $ratingCounts = Review::select('rating', DB::raw('count(*) as total'))
            ->groupBy('rating')
            ->pluck('total', 'rating')
            ->all();

        // Đếm số đánh giá trên mỗi thang 1..5
        $ratingStats = [];
        for ($i = 5; $i >= 1; $i--) {
            $count = $ratingCounts[$i] ?? 0;
            $ratingStats[$i] = [
                'count'   => $count,
                'percent' => $totalReviews > 0 ? round($count / $totalReviews * 100) : 0,
            ];
        }

        return view('admin.reviews.index', compact(
            'reviews',
            'totalReviews',
            'averageRating',
            'ratingStats'
        ));
    }

    // Xóa đánh giá
    public function destroy(Review $review)
    {
        $review->delete();
        return back()->with('success', 'Xóa đánh giá thành công!');
    }
}
