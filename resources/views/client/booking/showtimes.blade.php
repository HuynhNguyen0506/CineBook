<!doctype html>
<html lang="vi">
<head><meta charset="utf-8"><title>Chọn suất chiếu – {{ $movie->title }}</title></head>
<body>
<x-alert />
<h2>{{ $movie->title }}: chọn suất chiếu</h2>

@forelse ($groups as $cinema => $days)
    <h3>{{ $cinema }}</h3>
    @foreach ($days as $date => $items)
        <p>
            <b>{{ $date }}:</b>
            @foreach ($items as $s)
                <a href="{{ route('booking.seats', $s->id) }}">{{ $s->start_at->format('H:i') }}</a> ({{ $s->screen }})@if (! $loop->last) · @endif
            @endforeach
        </p>
    @endforeach
@empty
    <p>Phim này hiện chưa có suất chiếu nào sắp tới.</p>
@endforelse
</body>
</html>