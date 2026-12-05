@extends('layouts.admin')

@section('title', 'Quản lý rạp chiếu')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h2 class="h3 mb-1">Quản lý rạp chiếu</h2>
            <p class="text-secondary mb-0">Danh sách rạp, địa chỉ và số phòng chiếu.</p>
        </div>
        <a href="{{ route('admin.cinemas.create') }}" class="btn btn-primary">+ Thêm rạp</a>
    </div>

    <div class="card">
        <div class="table-responsive">
            <table class="table table-striped table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th>Tên rạp</th>
                        <th>Thành phố</th>
                        <th>Địa chỉ</th>
                        <th class="text-center">Phòng chiếu</th>
                        <th class="text-end">Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($cinemas as $cinema)
                        <tr>
                            <td>{{ $cinema->name }}</td>
                            <td>{{ $cinema->city }}</td>
                            <td>{{ $cinema->address }}</td>
                            <td class="text-center">{{ $cinema->screens_count }}</td>
                            <td class="text-end text-nowrap">
                                <a
                                    href="{{ route('admin.cinemas.edit', $cinema) }}"
                                    class="btn btn-sm admin-action admin-action-edit"
                                >Sửa</a>
                                <form
                                    method="POST"
                                    action="{{ route('admin.cinemas.destroy', $cinema) }}"
                                    class="d-inline"
                                    onsubmit="return confirm('Bạn có chắc muốn xóa rạp này?')"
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
                            <td colspan="5" class="text-center text-secondary py-4">
                                Chưa có rạp chiếu. Hãy thêm rạp đầu tiên.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-3">
        {{ $cinemas->links('pagination::bootstrap-5') }}
    </div>
@endsection
