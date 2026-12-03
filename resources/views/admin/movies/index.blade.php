@extends('layouts.admin')

@section('title', 'Quản lý phim')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h1 class="h3 mb-1">Quản lý phim</h1>
            <p class="text-secondary mb-0">Danh mục phim đang chiếu và sắp chiếu.</p>
        </div>
        <a href="{{ route('admin.movies.create') }}" class="btn btn-primary">+ Thêm phim</a>
    </div>

    <div class="card">
        <div class="table-responsive">
            <table class="table table-striped table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th>Tên phim</th>
                        <th>Thể loại</th>
                        <th>Thời lượng</th>
                        <th>Khởi chiếu</th>
                        <th>Trạng thái</th>
                        <th class="text-end">Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($movies as $movie)
                        <tr>
                            <td>{{ $movie->title }}</td>
                            <td>{{ $movie->genre }}</td>
                            <td>{{ $movie->duration_minutes }} phút</td>
                            <td>{{ $movie->release_date?->format('d/m/Y') ?? '—' }}</td>
                            <td>{{ $movie->status }}</td>
                            <td class="text-end text-nowrap">
                                <a
                                    href="{{ route('admin.movies.edit', $movie) }}"
                                    class="btn btn-sm admin-action admin-action-edit"
                                >Sửa</a>
                                <form
                                    method="POST"
                                    action="{{ route('admin.movies.destroy', $movie) }}"
                                    class="d-inline"
                                    onsubmit="return confirm('Bạn có chắc muốn xóa phim này?')"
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
                                Chưa có phim nào.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-3">
        {{ $movies->links('pagination::bootstrap-5') }}
    </div>
@endsection
