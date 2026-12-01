<!doctype html>
<html lang="vi">
<head>
<meta charset="utf-8">
<title>Chọn ghế – {{ $info->title }}</title>
<style>
    .r{display:flex;gap:6px;margin:4px 0;align-items:center}
    .seat input{position:absolute;opacity:0}
    .seat span{display:inline-block;width:36px;padding:6px 0;text-align:center;border-radius:4px;cursor:pointer;font-size:12px;color:#fff}
    .gold span{background:#b8860b} .platinum span{background:#5a6268} .box span{background:#6f42c1}
    .seat input:checked + span{background:#198754}
    .seat input:disabled + span{background:#ccc;color:#555;cursor:not-allowed}
    .seat input:focus-visible + span{outline:3px solid #000}
</style>
</head>
<body>
<x-alert />
<h2>{{ $info->title }}</h2>
<p>{{ $info->cinema }} · {{ $info->screen }} · {{ $info->start_at->format('d/m/Y H:i') }}</p>
<p>
    Giá vé:
    @foreach ($prices as $type => $price)
        {{ $type }} {{ number_format($price, 0, ',', '.') }} đ@if (! $loop->last) · @endif
    @endforeach
</p>
<p>Màu ghế: vàng = Gold, xám đậm = Platinum, tím = Box, xanh = đang chọn, xám nhạt = đã có người đặt.</p>

<form method="post" action="{{ route('booking.hold', $showtime) }}">
    @csrf
    <p style="margin-left:40px">———— MÀN HÌNH ————</p>
    @foreach ($rows as $row => $seats)
        <div class="r"><b>{{ $row }}</b>
            @foreach ($seats as $seat)
                <label class="seat {{ strtolower($seat->seat_type) }}" title="{{ $row }}{{ $seat->seat_number }} – {{ $seat->seat_type }}">
                    <input type="checkbox" name="seats[]" value="{{ $seat->id }}"
                           data-label="{{ $row }}{{ $seat->seat_number }}"
                           data-price="{{ $prices[$seat->seat_type] ?? 0 }}"
                           @disabled($seat->taken)
                           @checked(! $seat->taken && in_array($seat->id, old('seats', [])))>
                    <span>{{ $row }}{{ $seat->seat_number }}</span>
                </label>
            @endforeach
        </div>
    @endforeach

    <p>Đang chọn: <b id="list">chưa có</b> · Tạm tính: <b id="total">0</b> đ</p>
    <button>Giữ ghế &amp; thanh toán</button>
</form>

<script>
    // chỉ để hiển thị, tổng tiền thật luôn tính lại ở server
    const boxes = document.querySelectorAll('input[name="seats[]"]');
    function update() {
        const picked = [...boxes].filter(b => b.checked);
        document.getElementById('list').textContent = picked.map(b => b.dataset.label).join(', ') || 'chưa có';
        document.getElementById('total').textContent = picked.reduce((t, b) => t + +b.dataset.price, 0).toLocaleString('vi-VN');
    }
    boxes.forEach(b => b.addEventListener('change', update));
    update();
</script>
</body>
</html>