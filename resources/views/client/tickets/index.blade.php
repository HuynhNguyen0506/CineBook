<!doctype html>
<html lang="vi">
<head><meta charset="utf-8"><title>Vé của tôi</title></head>
<body>
<x-alert />
<h2>Vé của tôi</h2>

@foreach (['Vé sắp chiếu' => $upcoming, 'Vé đã xem' => $past] as $heading => $list)
    <h3>{{ $heading }}</h3>
    @forelse ($list as $t)
        <p>
            <a href="{{ route('tickets.show', $t->id) }}">{{ $t->booking_code }}</a>
            · {{ $t->title }} · {{ $t->cinema }} · {{ $t->start_at->format('d/m/Y H:i') }}
            · {{ number_format($t->total_amount, 0, ',', '.') }} đ
        </p>
    @empty
        <p>Chưa có vé.</p>
    @endforelse
@endforeach
</body>
</html>