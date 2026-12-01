@extends('layouts.admin')

@section('title', 'Quản lý phòng chiếu')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
        <h1 class="h3">Quản lý phòng chiếu</h1>
        <p class="text-secondary mb-0">Mỗi phòng thuộc một rạp và có danh sách ghế riêng.</p>
    </div>
    <a href="{{ route('admin.screens.create') }}" class="btn btn-primary">+ Thêm phòng chiếu</a>
</div>

<div class="panel p-3">
    <div class="table-responsive">
        <table class="table table-dark table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>Rạp</th>
                    <th>Tên phòng</th>
                    <th class="text-center">Số ghế</th>
                    <th class="text-center">Suất chiếu</th>
                    <th class="text-center">Thao tác</th>
                </tr>
            </thead>
            <tbody>
                @forelse($screens as $screen)
                    <tr>
                        <td>{{ $screen->cinema->name }}</td>
                        <td>{{ $screen->name }}</td>
                        <td class="text-center">{{ $screen->seats_count }}</td>
                        <td class="text-center">{{ $screen->showtimes_count }}</td>
                        <td class="text-center text-nowrap">
                            <a href="{{ route('admin.seats.index', ['screen_id' => $screen->id]) }}" class="btn btn-sm btn-info">Ghế</a>
                            <a href="{{ route('admin.screens.edit', $screen) }}" class="btn btn-sm btn-warning">Sửa</a>
                            <form method="POST" action="{{ route('admin.screens.destroy', $screen) }}" class="d-inline"
                                onsubmit="return confirm('Bạn có chắc muốn xóa phòng này?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger">Xóa</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center text-secondary py-4">Chưa có phòng chiếu nào.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-3">{{ $screens->links('pagination::bootstrap-5') }}</div>
</div>

<div class="mt-3 d-flex flex-wrap gap-2">
    <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary">Quản trị</a>
    <a href="{{ route('admin.cinemas.index') }}" class="btn btn-outline-primary">Quản lý rạp</a>
    <a href="{{ route('admin.seats.index') }}" class="btn btn-outline-primary">Quản lý ghế</a>
</div>
@endsection
