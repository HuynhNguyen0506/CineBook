@extends('layouts.app') @section('title','Chọn ghế') @section('content')<h1 class="h3">Chọn ghế</h1>
<p class="text-secondary">{{ $showtime->movie->title }} · {{ $showtime->screen->cinema->name }} · {{ $showtime->starts_at->format('d/m/Y H:i') }}</p>
<div class="screen-label">MÀN HÌNH</div>
<form method="POST" action="{{ route('booking.store',$showtime) }}">@csrf<div class="seat-map">@foreach($showtime->screen->seats->groupBy('row_label') as $row=>$seats)<div class="seat-row"><span class="row-label">{{ $row }}</span>@foreach($seats as $seat)<label class="seat {{ in_array($seat->id,$taken)?'taken':'' }} {{ $seat->type==='vip'?'vip':'' }}"><input type="checkbox" name="seats[]" value="{{ $seat->id }}" {{ in_array($seat->id,$taken)?'disabled':'' }}><span>{{ $seat->seat_number }}</span></label>@endforeach</div>@endforeach</div>
    <div class="d-flex flex-wrap gap-3 justify-content-center my-4 small"><span>🟩 Có thể chọn</span><span>🟥 Đã đặt</span><span>🟨 VIP</span></div>
    <div class="panel d-flex justify-content-between align-items-center">
        <div>Giá cơ bản: <strong>{{ number_format($showtime->base_price) }}đ</strong>
            <div class="small text-secondary">Ghế VIP phụ thu 30.000đ</div>
        </div><button class="btn btn-primary">Tiếp tục thanh toán</button>
    </div>
</form>@endsection