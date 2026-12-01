@extends('layouts.app') @section('title','Lịch sử đặt vé') @section('content')<h1 class="h3 mb-4">Lịch sử đặt vé</h1>
<div class="table-responsive panel">
    <table class="table align-middle">
        <thead>
            <tr>
                <th>Mã vé</th>
                <th>Phim</th>
                <th>Suất chiếu</th>
                <th>Ghế</th>
                <th>Tổng tiền</th>
                <th>Trạng thái</th>
                <th></th>
            </tr>
        </thead>
        <tbody>@forelse($bookings as $b)<tr>
                <td>{{ $b->booking_code }}</td>
                <td>{{ $b->showtime->movie->title }}</td>
                <td>{{ $b->showtime->starts_at->format('d/m/Y H:i') }}</td>
                <td>{{ $b->seats->map(fn($s)=>$s->row_label.$s->seat_number)->join(', ') }}</td>
                <td>{{ number_format($b->total_amount) }}đ</td>
                <td>{{ $b->status }}</td>
                <td><a class="btn btn-sm btn-outline-primary" href="{{ route($b->status==='paid'?'booking.ticket':'booking.payment',$b) }}">Chi tiết</a></td>
            </tr>@empty<tr>
                <td colspan="7" class="text-center">Bạn chưa có đơn đặt vé.</td>
            </tr>@endforelse</tbody>
    </table>{{ $bookings->links() }}
</div>@endsection