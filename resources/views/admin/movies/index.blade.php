@extends('layouts.app') @section('title','Quản lý phim') @section('content')<div class="d-flex justify-content-between mb-4">
    <h1 class="h3">Quản lý phim</h1><a class="btn btn-primary" href="{{ route('admin.movies.create') }}">+ Thêm phim</a>
</div>
<div class="panel table-responsive">
    <table class="table align-middle">
        <thead>
            <tr>
                <th>Tên phim</th>
                <th>Thể loại</th>
                <th>Thời lượng</th>
                <th>Trạng thái</th>
                <th>Thao tác</th>
            </tr>
        </thead>
        <tbody>@foreach($movies as $movie)<tr>
                <td>{{ $movie->title }}</td>
                <td>{{ $movie->genre }}</td>
                <td>{{ $movie->duration }} phút</td>
                <td>{{ $movie->status }}</td>
                <td><a class="btn btn-sm btn-outline-primary" href="{{ route('admin.movies.edit',$movie) }}">Sửa</a>
                    <form class="d-inline" method="POST" action="{{ route('admin.movies.destroy',$movie) }}" onsubmit="return confirm('Xóa phim này?')">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger">Xóa</button></form>
                </td>
            </tr>@endforeach</tbody>
    </table>{{ $movies->links() }}
</div>@endsection