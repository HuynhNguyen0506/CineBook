@extends('layouts.admin')

@section('title', 'Kiểm duyệt đánh giá')

@section('content')
    <h1 class="h3 mb-4">Kiểm duyệt đánh giá</h1>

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
                                    <input type="hidden" name="status" value="{{ $review->status === 'approved' ? 'rejected' : 'approved' }}">
                                    <button class="btn btn-sm btn-outline-primary" type="submit">
                                        {{ $review->status === 'approved' ? 'Ẩn' : 'Duyệt' }}
                                    </button>
                                </form>
                                <form method="POST" action="{{ route('admin.reviews.destroy', $review) }}" class="d-inline"
                                    onsubmit="return confirm('Xóa đánh giá này?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger" type="submit">Xóa</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center text-secondary py-4">Chưa có đánh giá nào.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-3">{{ $reviews->links('pagination::bootstrap-5') }}</div>
@endsection
