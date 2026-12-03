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

    <div class="card p-3 mb-3">
        <form method="GET" action="{{ route('admin.showtimes.index') }}" class="row g-2 align-items-end">
            <div class="col-md-6 col-xl-3">
                <label for="showtime-search" class="form-label">Tìm phim, rạp hoặc phòng</label>
                <input id="showtime-search" type="search" name="q" value="{{ request('q') }}"
                    class="form-control" placeholder="Từ khóa">
            </div>
            <div class="col-md-6 col-xl-3">
                <label for="showtime-movie" class="form-label">Phim</label>
                <select id="showtime-movie" name="movie_id" class="form-select">
                    <option value="">Tất cả phim</option>
                    @foreach($movies as $movie)
                        <option value="{{ $movie->id }}" @selected(request('movie_id') == $movie->id)>
                            {{ $movie->title }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-6 col-xl-3">
                <label for="showtime-cinema" class="form-label">Rạp</label>
                <select id="showtime-cinema" name="cinema_id" class="form-select">
                    <option value="">Tất cả rạp</option>
                    @foreach($cinemas as $cinema)
                        <option value="{{ $cinema->id }}" @selected(request('cinema_id') == $cinema->id)>
                            {{ $cinema->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-6 col-xl-3">
                <label for="showtime-status" class="form-label">Trạng thái</label>
                <select id="showtime-status" name="status" class="form-select">
                    <option value="">Tất cả trạng thái</option>
                    @php($showtimeStatusLabels = [
                        'scheduled' => 'Đã lên lịch',
                        'active' => 'Đang hoạt động',
                        'ongoing' => 'Đang diễn ra',
                        'completed' => 'Đã hoàn thành',
                        'cancelled' => 'Đã hủy',
                    ])
                    @foreach($showtimeStatuses as $status)
                        <option value="{{ $status }}" @selected(request('status') === $status)>
                            {{ $showtimeStatusLabels[$status] ?? $status }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-4">
                <label for="showtime-date-from" class="form-label">Chiếu từ ngày</label>
                <input
                    id="showtime-date-from"
                    type="date"
                    name="date_from"
                    value="{{ request('date_from') }}"
                    class="form-control">
            </div>
            <div class="col-md-4">
                <label for="showtime-date-to" class="form-label">Đến ngày</label>
                <input
                    id="showtime-date-to"
                    type="date"
                    name="date_to"
                    value="{{ request('date_to') }}"
                    class="form-control">
            </div>
            <div class="col-md-4 d-flex gap-2 align-items-end">
                <button type="submit" class="btn btn-outline-primary">Lọc</button>
                <a href="{{ route('admin.showtimes.index') }}" class="btn btn-outline-secondary">Xóa lọc</a>
            </div>
        </form>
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
                                <a
                                    href="{{ route('admin.showtimes.edit', $showtime) }}"
                                    class="btn btn-sm admin-action admin-action-edit"
                                >Sửa</a>
                                <form
                                    method="POST"
                                    action="{{ route('admin.showtimes.destroy', $showtime) }}"
                                    class="d-inline"
                                    onsubmit="return confirm('Bạn có chắc muốn xóa suất chiếu này?')"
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
                                Chưa có suất chiếu nào.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-3">
        {{ $showtimes->links('pagination::bootstrap-5') }}
    </div>
@endsection
