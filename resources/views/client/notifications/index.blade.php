@extends('layouts.client')

@section('title', 'Thông báo')

@section('content')
    <div class="site-container py-4">
        <header class="notifications-heading">
            <div class="notifications-heading-icon" aria-hidden="true">♢</div>
            <div>
                <div class="section-eyebrow">Cập nhật từ CineBook</div>
                <h1 class="h3 mb-1">Thông báo của bạn</h1>
                <p class="text-secondary mb-0">Những tin mới nhất về vé và tài khoản.</p>
            </div>
        </header>

        <div class="notification-list">
            @forelse ($notifications as $notification)
                <article class="notification-card {{ $notification->read_at ? '' : 'notification-unread' }}">
                    <div class="notification-card-icon" aria-hidden="true">
                        {{ $notification->read_at ? '✓' : '!' }}
                    </div>
                    <div class="notification-card-content">
                        <div class="notification-card-heading">
                            <h2>{{ $notification->title }}</h2>
                            @if (! $notification->read_at)
                                <span class="notification-new-badge">Mới</span>
                            @endif
                        </div>
                        <p>{{ $notification->message }}</p>
                        <time datetime="{{ $notification->created_at->toIso8601String() }}">
                            {{ $notification->created_at->format('d/m/Y · H:i') }}
                        </time>
                    </div>
                </article>
            @empty
                <div class="notification-empty">
                    <span aria-hidden="true">♢</span>
                    <h2>Chưa có thông báo</h2>
                    <p>Khi có cập nhật về vé hoặc tài khoản, thông báo sẽ xuất hiện ở đây.</p>
                </div>
            @endforelse
        </div>

        <div class="mt-3">{{ $notifications->links() }}</div>
    </div>
@endsection
