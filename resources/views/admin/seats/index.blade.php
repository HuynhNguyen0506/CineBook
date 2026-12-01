@extends('layouts.app')

@section('title', 'Quản lý ghế')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
        <h1 class="h3">Quản lý ghế</h1>
        <p class="text-secondary mb-0">Quản lý vị trí và loại ghế trong từng phòng chiếu.</p>
    </div>
    <a href="{{ route('admin.seats.create') }}" class="btn btn-primary">+ Thêm ghế</a>
</div>

<div class="panel p-3 mb-3">
    <form method="GET" action="{{ route('admin.seats.index') }}" class="row g-2 align-items-end">
        <div class="col-md-8">
            <label class="form-label">Lọc theo phòng chiếu</label>
            <select name="screen_id" class="form-select">
                <option value="">Tất cả phòng</option>
                @foreach($screens as $screen)
                    <option value="{{ $screen->id }}" @selected(request('screen_id') == $screen->id)>
                        {{ $screen->cinema->name }} - {{ $screen->name }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="col-md-4 d-flex gap-2">
            <button class="btn btn-outline-primary" type="submit">Lọc</button>
            <a href="{{ route('admin.seats.index') }}" class="btn btn-outline-secondary">Bỏ lọc</a>
        </div>
    </form>
</div>

<div class="panel p-3">
    <div class="table-responsive">
        <table class="table table-dark table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>Rạp</th>
                    <th>Phòng</th>
                    <th>Hàng</th>
                    <th>Số ghế</th>
                    <th>Loại ghế</th>
                    <th class="text-center">Thao tác</th>
                </tr>
            </thead>
            <tbody>
                @forelse($seats as $seat)
                    <tr>
                        <td>{{ $seat->screen->cinema->name }}</td>
                        <td>{{ $seat->screen->name }}</td>
                        <td>{{ $seat->row_label }}</td>
                        <td>{{ $seat->seat_number }}</td>
                        <td>
                            @if($seat->type === 'vip')
                                <span class="badge bg-warning text-dark">VIP</span>
                            @else
                                <span class="badge bg-secondary">Thường</span>
                            @endif
                        </td>
                        <td class="text-center text-nowrap">
                            <a href="{{ route('admin.seats.edit', $seat) }}" class="btn btn-sm btn-warning">Sửa</a>
                            <form method="POST" action="{{ route('admin.seats.destroy', $seat) }}" class="d-inline"
                                onsubmit="return confirm('Bạn có chắc muốn xóa ghế này?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger">Xóa</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center text-secondary py-4">Chưa có ghế nào trong danh sách.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-3">{{ $seats->links() }}</div>
</div>

<div class="mt-3 d-flex flex-wrap gap-2">
    <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary">Quản trị</a>
    <a href="{{ route('admin.screens.index') }}" class="btn btn-outline-primary">Quản lý phòng</a>
</div>
@endsection
