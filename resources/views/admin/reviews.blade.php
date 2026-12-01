@extends('layouts.app') @section('title','Kiểm duyệt đánh giá') @section('content')<h1 class="h3 mb-4">Kiểm duyệt đánh giá</h1>
<div class="panel table-responsive">
    <table class="table">
        <thead>
            <tr>
                <th>Khách hàng</th>
                <th>Phim</th>
                <th>Điểm</th>
                <th>Nội dung</th>
                <th>Trạng thái</th>
                <th></th>
            </tr>
        </thead>
        <tbody>@foreach($reviews as $review)<tr>
                <td>{{ $review->user->name }}</td>
                <td>{{ $review->movie->title }}</td>
                <td>{{ $review->rating }}/5</td>
                <td>{{ $review->content }}</td>
                <td>{{ $review->status }}</td>
                <td>
                    <form method="POST" action="{{ route('admin.reviews.update',$review) }}">@csrf @method('PATCH')<button class="btn btn-sm btn-outline-primary">Đổi trạng thái</button></form>
                </td>
            </tr>@endforeach</tbody>
    </table>{{ $reviews->links() }}
</div>@endsection