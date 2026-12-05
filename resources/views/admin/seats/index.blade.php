@extends('layouts.admin')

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
        <div class="col-md-4">
            <label for="seat-search" class="form-label">Tìm ghế, phòng hoặc rạp</label>
            <input id="seat-search" type="search" name="q" value="{{ request('q') }}"
                class="form-control" placeholder="Hàng, số ghế, phòng hoặc rạp">
        </div>
        <div class="col-md-4">
            <label class="form-label">Lọc theo phòng chiếu</label>
            <select id="seat-screen" name="screen_id" class="form-select">
                <option value="">Tất cả phòng</option>
                @foreach($screens as $screen)
                    <option value="{{ $screen->id }}" @selected(request('screen_id') == $screen->id)>
                        {{ $screen->cinema->name }} - {{ $screen->name }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2">
            <label for="seat-type" class="form-label">Loại ghế</label>
            <select id="seat-type" name="seat_type" class="form-select">
                <option value="">Tất cả loại</option>
                @php($seatTypeLabels = ['standard' => 'Ghế thường', 'vip' => 'Ghế VIP', 'couple' => 'Ghế đôi'])
                @foreach($seatTypes as $seatType)
                    <option value="{{ $seatType }}" @selected(request('seat_type') === $seatType)>
                        {{ $seatTypeLabels[$seatType] ?? $seatType }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2 d-flex gap-2">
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
                            <span
                                class="badge {{ $seat->type === 'vip' ? 'bg-warning text-dark' : ($seat->type === 'couple' ? 'bg-info text-dark' : 'bg-secondary') }}"
                            >
                                {{ $seatTypeLabels[$seat->type] ?? $seat->type }}
                            </span>
                        </td>
                        <td class="text-center text-nowrap">
                            <a
                                href="{{ route('admin.seats.edit', $seat) }}"
                                class="btn btn-sm admin-action admin-action-edit"
                            >Sửa</a>
                            <form
                                method="POST"
                                action="{{ route('admin.seats.destroy', $seat) }}"
                                class="d-inline"
                                onsubmit="return confirm('Bạn có chắc muốn xóa ghế này?')"
                            >
                                @csrf
                                @method('DELETE')
                                <button
                                    type="submit"
                                    class="btn btn-sm admin-action admin-action-delete"
                                >Xóa</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-secondary py-4">
                            Chưa có ghế nào trong danh sách.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-3">
        {{ $seats->links('pagination::bootstrap-5') }}
    </div>
</div>

<div class="mt-3 d-flex flex-wrap gap-2">
    <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary">Quản trị</a>
    <a href="{{ route('admin.screens.index') }}" class="btn btn-outline-primary">Quản lý phòng</a>
</div>
@endsection
