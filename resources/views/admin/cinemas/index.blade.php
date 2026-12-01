@extends('layouts.app')

@section('title', 'Quản lý rạp')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
        <h1 class="h3">Quản lý rạp chiếu phim</h1>
        <p class="text-secondary mb-0">Thêm, sửa và theo dõi các rạp trong hệ thống.</p>
    </div>
    <a href="{{ route('admin.cinemas.create') }}" class="btn btn-primary">+ Thêm rạp</a>
</div>

<div class="panel p-3">
    <div class="table-responsive">
        <table class="table table-dark table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>Tên rạp</th>
                    <th>Địa chỉ</th>
                    <th>Thành phố</th>
                    <th class="text-center">Số phòng</th>
                    <th class="text-center">Thao tác</th>
                </tr>
            </thead>
            <tbody>
                @forelse($cinemas as $cinema)
                    <tr>
                        <td>{{ $cinema->name }}</td>
                        <td>{{ $cinema->address }}</td>
                        <td>{{ $cinema->city }}</td>
                        <td class="text-center">{{ $cinema->screens_count }}</td>
                        <td class="text-center text-nowrap">
                            <a href="{{ route('admin.cinemas.edit', $cinema) }}" class="btn btn-sm btn-warning">Sửa</a>
                            <form method="POST" action="{{ route('admin.cinemas.destroy', $cinema) }}" class="d-inline"
                                onsubmit="return confirm('Bạn có chắc muốn xóa rạp này?')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-danger" type="submit">Xóa</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center text-secondary py-4">Chưa có rạp nào.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-3">{{ $cinemas->links() }}</div>
</div>

<div class="mt-3 d-flex flex-wrap gap-2">
    <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary">Quản trị</a>
    <a href="{{ route('admin.screens.index') }}" class="btn btn-outline-primary">Quản lý phòng chiếu</a>
</div>
@endsection
