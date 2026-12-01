@extends('layouts.app')

@section('title', 'Quản lý suất chiếu')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h3">Quản lý suất chiếu</h1>
        <p class="text-secondary mb-0">
            Danh sách các suất chiếu trong hệ thống
        </p>
    </div>

    <a href="{{ route('admin.showtimes.create') }}" class="btn btn-primary">
        + Thêm suất chiếu
    </a>
</div>

<div class="panel p-3">

    <div class="table-responsive">
        <table class="table table-dark table-hover align-middle mb-0">

            <thead>
                <tr>
                    <th>Phim</th>
                    <th>Rạp</th>
                    <th>Phòng</th>
                    <th>Thời gian</th>
                    <th>Giá vé</th>
                    <th>Trạng thái</th>
                    <th class="text-center">Thao tác</th>
                </tr>
            </thead>

            <tbody>
                @forelse($showtimes as $showtime)
                <tr>
                    <td>
                        {{ $showtime->movie->title }}
                    </td>

                    <td>
                        {{ $showtime->screen->cinema->name }}
                    </td>

                    <td>
                        {{ $showtime->screen->name }}
                    </td>

                    <td>
                        {{ $showtime->starts_at->format('d/m/Y H:i') }}
                    </td>

                    <td>
                        {{ number_format($showtime->base_price) }}đ
                    </td>

                    <td>
                        @if($showtime->status === 'active')
                        <span class="badge bg-success">Đang hoạt động</span>
                        @else
                        <span class="badge bg-danger">Đã hủy</span>
                        @endif
                    </td>

                    <td class="text-center">
                        <a href="{{ route('admin.showtimes.edit', $showtime) }}"
                            class="btn btn-sm btn-warning">
                            Sửa
                        </a>

                        <form method="POST"
                            action="{{ route('admin.showtimes.destroy', $showtime) }}"
                            class="d-inline"
                            onsubmit="return confirm('Bạn có chắc muốn xóa suất chiếu này?')">

                            @csrf
                            @method('DELETE')

                            <button type="submit" class="btn btn-sm btn-danger">
                                Xóa
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center text-secondary py-4">
                        Chưa có suất chiếu nào.
                    </td>
                </tr>
                @endforelse
            </tbody>

        </table>
    </div>

    <div class="mt-3">
        {{ $showtimes->links() }}
    </div>

</div>

<div class="mt-3">
    <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary">
        Quay lại quản trị
    </a>
</div>

@endsection