@extends('layouts.admin')

@section('title', 'Quản lý suất chiếu')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h1 class="h3 mb-1">Quản lý suất chiếu</h1>
            <p class="text-secondary mb-0">Lịch chiếu theo phim, phòng và giá cơ bản.</p>
        </div>
        <a href="{{ route('admin.showtimes.create') }}" class="btn btn-primary">+ Thêm suất chiếu</a>
    </div>

    <div class="card">
        <div class="table-responsive">
            <table class="table table-striped table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th>Phim</th>
                        <th>Rạp / Phòng</th>
                        <th>Thời gian</th>
                        <th>Giá cơ bản</th>
                        <th>Trạng thái</th>
                        <th class="text-end">Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($showtimes as $showtime)
                        <tr>
                            <td>{{ $showtime->movie->title }}</td>
                            <td>{{ $showtime->screen->cinema->name }} / {{ $showtime->screen->name }}</td>
                            <td>{{ $showtime->start_at->format('d/m/Y H:i') }}</td>
                            <td>{{ number_format($showtime->base_price) }}đ</td>
                            <td>{{ $showtime->status }}</td>
                            <td class="text-end text-nowrap">
                                <a href="{{ route('admin.showtimes.edit', $showtime) }}" class="btn btn-sm btn-outline-primary">Sửa</a>
                                <form method="POST" action="{{ route('admin.showtimes.destroy', $showtime) }}" class="d-inline"
                                    onsubmit="return confirm('Bạn có chắc muốn xóa suất chiếu này?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger">Xóa</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center text-secondary py-4">Chưa có suất chiếu nào.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-3">{{ $showtimes->links('pagination::bootstrap-5') }}</div>
@endsection
