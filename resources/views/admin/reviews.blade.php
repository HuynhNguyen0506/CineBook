@extends('layouts.admin')

@section('title', 'Kiểm duyệt đánh giá')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <h1 class="h3 mb-0">Kiểm duyệt đánh giá</h1>
    </div>

    <div class="card p-3 mb-3">
        <form method="GET" action="{{ route('admin.reviews.index') }}" class="row g-2 align-items-end">
            <div class="col-md-6 col-xl-4">
                <label for="review-search" class="form-label">Tìm đánh giá</label>
                <input id="review-search" type="search" name="q" value="{{ request('q') }}"
                    class="form-control" placeholder="Nội dung, khách hàng hoặc phim">
            </div>
            <div class="col-md-6 col-xl-3">
                <label for="review-movie" class="form-label">Phim</label>
                <select id="review-movie" name="movie_id" class="form-select">
                    <option value="">Tất cả phim</option>
                    @foreach($movies as $movie)
                        <option value="{{ $movie->id }}" @selected(request('movie_id') == $movie->id)>
                            {{ $movie->title }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-4 col-xl-2">
                <label for="review-status" class="form-label">Trạng thái</label>
                <select id="review-status" name="status" class="form-select">
                    <option value="">Tất cả</option>
                    @php($reviewStatusLabels = ['pending' => 'Chờ duyệt', 'approved' => 'Đã duyệt', 'rejected' => 'Đã từ chối'])
                    @foreach($reviewStatuses as $status)
                        <option value="{{ $status }}" @selected(request('status') === $status)>
                            {{ $reviewStatusLabels[$status] ?? $status }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-4 col-xl-1">
                <label for="review-rating" class="form-label">Điểm</label>
                <select id="review-rating" name="rating" class="form-select">
                    <option value="">Tất cả</option>
                    @foreach(range(1, 5) as $rating)
                        <option value="{{ $rating }}" @selected(request('rating') == $rating)>{{ $rating }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-4 col-xl-2 d-flex gap-2">
                <button type="submit" class="btn btn-outline-primary">Lọc</button>
                <a href="{{ route('admin.reviews.index') }}" class="btn btn-outline-secondary">Xóa lọc</a>
            </div>
        </form>
    </div>

    <div class="card">
        <div class="table-responsive">
            <table class="table table-striped align-middle mb-0">
                <thead>
                    <tr>
                        <th>Phim</th>
                        <th>Khách hàng</th>
                        <th>Điểm</th>
                        <th>Nội dung</th>
                        <th>Trạng thái</th>
                        <th class="text-end">Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($reviews as $review)
                        <tr>
                            <td>{{ $review->movie->title }}</td>
                            <td>{{ $review->user->name }}</td>
                            <td>{{ $review->rating }}/5</td>
                            <td>{{ $review->content }}</td>
                            <td>{{ $review->status }}</td>
                            <td class="text-end text-nowrap">
                                <form method="POST" action="{{ route('admin.reviews.update', $review) }}" class="d-inline">
                                    @csrf
                                    @method('PATCH')
                                    <input
                                        type="hidden"
                                        name="status"
                                        value="{{ $review->status === 'approved' ? 'rejected' : 'approved' }}"
                                    >
                                    <button class="btn btn-sm admin-action admin-action-edit" type="submit">
                                        {{ $review->status === 'approved' ? 'Ẩn' : 'Duyệt' }}
                                    </button>
                                </form>
                                <form method="POST" action="{{ route('admin.reviews.destroy', $review) }}" class="d-inline"
                                    onsubmit="return confirm('Xóa đánh giá này?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm admin-action admin-action-delete" type="submit">Xóa</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-secondary py-4">
                                Chưa có đánh giá nào.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-3">
        {{ $reviews->links('pagination::bootstrap-5') }}
    </div>
@endsection
