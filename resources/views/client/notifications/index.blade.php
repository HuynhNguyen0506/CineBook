@extends('layouts.client')

@section('title', 'Thông báo')

@section('content')
    <h1 class="h3 mb-4">Thông báo</h1>

    <div class="list-group">
        @forelse ($notifications as $notification)
            <article class="list-group-item">
                <h2 class="h6 mb-1">{{ $notification->title }}</h2>
                <p class="mb-1">{{ $notification->message }}</p>
                <small class="text-secondary">{{ $notification->created_at->format('d/m/Y H:i') }}</small>
            </article>
        @empty
            <div class="list-group-item text-secondary">Bạn chưa có thông báo.</div>
        @endforelse
    </div>

    <div class="mt-3">{{ $notifications->links() }}</div>
@endsection
