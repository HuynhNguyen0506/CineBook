<nav class="navbar cb-nav sticky-top">
    @php
        $headerCinemas = \App\Models\Cinema::query()
            ->where('status', 'active')
            ->orderBy('name')
            ->get(['id', 'name']);
    @endphp

    <div class="container cb-nav-inner">
        <a class="navbar-brand fw-bold d-flex align-items-center gap-2" href="{{ route('home') }}">
            <img class="cb-nav-logo" src="{{ asset('images/cinebook-icon.svg') }}" alt="" width="34" height="34">
            <span>Cine<span class="brand-accent">Book</span></span>
        </a>

        <div class="cb-nav-links cb-nav-left" aria-label="Điều hướng chính">
            <a class="nav-link cb-nav-button {{ request()->routeIs('home', 'home.page') ? 'active' : '' }}"
                href="{{ route('home') }}" @if(request()->routeIs('home', 'home.page')) aria-current="page" @endif>Trang chủ</a>
            <div class="dropdown">
                <button
                    class="nav-link cb-nav-button dropdown-toggle {{ request()->routeIs('cinemas.*', 'showtimes.*') ? 'active' : '' }}"
                    type="button"
                    data-bs-toggle="dropdown"
                    aria-expanded="false"
                >
                    Lịch chiếu
                </button>
                <ul class="dropdown-menu cb-cinema-menu">
                    <li>
                        <a class="dropdown-item" href="{{ route('showtimes.index') }}">Lịch chiếu theo rạp</a>
                    </li>
                    @if($headerCinemas->isNotEmpty())
                        <li><hr class="dropdown-divider"></li>
                        @foreach($headerCinemas as $headerCinema)
                            <li>
                                <a
                                    class="dropdown-item {{ request()->routeIs('showtimes.*') && (string) request('cinema_id') === (string) $headerCinema->id ? 'active' : '' }}"
                                    href="{{ route('showtimes.index', ['cinema_id' => $headerCinema->id]) }}"
                                    @if(request()->routeIs('showtimes.*') && (string) request('cinema_id') === (string) $headerCinema->id) aria-current="page" @endif
                                >
                                    {{ $headerCinema->name }}
                                </a>
                            </li>
                        @endforeach
                    @else
                        <li><span class="dropdown-item-text text-secondary">Chưa có rạp hoạt động</span></li>
                    @endif
                </ul>
            </div>
            <a class="nav-link cb-nav-button {{ request()->routeIs('movies.*') ? 'active' : '' }}"
                href="{{ route('movies.index') }}">Phim chiếu</a>
            <a class="nav-link cb-nav-button {{ request()->routeIs('reviews.*') ? 'active' : '' }}"
                href="{{ route('reviews.index') }}">Review</a>
            <a class="nav-link cb-nav-button {{ request()->routeIs('actors.*') ? 'active' : '' }}"
                href="{{ route('actors.index') }}">Diễn viên</a>
        </div>

        <div class="cb-nav-actions">
            <div class="cb-nav-search">
                <button class="cb-nav-icon-button" type="button" data-search-toggle
                    aria-expanded="false" aria-controls="header-movie-search" aria-label="Tìm kiếm phim">
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <circle cx="11" cy="11" r="6.5"></circle>
                        <path d="M16 16l4 4"></path>
                    </svg>
                </button>
                <form class="cb-nav-search-form" method="GET" action="{{ route('movies.index') }}" role="search">
                    <label class="visually-hidden" for="header-movie-search">Tìm kiếm phim</label>
                    <input id="header-movie-search" type="search" name="q"
                        value="{{ request()->routeIs('movies.*') ? request('q') : '' }}"
                        class="form-control" placeholder="Tìm kiếm phim..." autocomplete="off"
                        required aria-required="true">
                    <button type="submit" aria-label="Tìm kiếm">
                        <svg viewBox="0 0 24 24" aria-hidden="true">
                            <circle cx="11" cy="11" r="6.5"></circle>
                            <path d="M16 16l4 4"></path>
                        </svg>
                    </button>
                </form>
            </div>

            @auth
                @if(auth()->user()->role === 'user')
                    @php
                        $headerNotifications = \App\Models\Notification::where('user_id', auth()->id())
                            ->latest()
                            ->limit(5)
                            ->get();
                        $headerUnreadCount = \App\Models\Notification::where('user_id', auth()->id())
                            ->whereNull('read_at')
                            ->count();
                    @endphp
                    <div class="dropdown cb-notification-dropdown">
                        <button class="cb-notification-button" type="button" data-bs-toggle="dropdown"
                            aria-expanded="false" aria-label="Thông báo">
                            <svg viewBox="0 0 24 24" aria-hidden="true">
                                <path d="M18 9a6 6 0 00-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9"></path>
                                <path d="M10 21h4"></path>
                            </svg>
                            @if($headerUnreadCount > 0)
                                <span class="cb-notification-badge">{{ $headerUnreadCount > 9 ? '9+' : $headerUnreadCount }}</span>
                            @endif
                        </button>
                        <div class="dropdown-menu dropdown-menu-end cb-notification-menu">
                            <div class="cb-notification-heading">
                                <strong>Thông báo</strong>
                            </div>
                            @forelse($headerNotifications as $notification)
                                <form action="{{ route('notifications.read', $notification) }}" method="POST"
                                    class="cb-notification-read-form">
                                    @csrf
                                    <button type="submit" class="cb-notification-item {{ $notification->read_at ? '' : 'unread' }}">
                                        <strong>{{ $notification->title }}</strong>
                                        <p>{{ $notification->message }}</p>
                                        <time datetime="{{ $notification->created_at->toIso8601String() }}">
                                            {{ $notification->created_at->format('d/m/Y H:i') }}
                                        </time>
                                    </button>
                                </form>
                            @empty
                                <div class="cb-notification-empty">Bạn chưa có thông báo.</div>
                            @endforelse
                        </div>
                    </div>
                    <a class="cb-nav-icon-button {{ request()->routeIs('booking.*') ? 'active' : '' }}"
                        href="{{ route('booking.history') }}" aria-label="Vé của tôi" title="Vé của tôi">
                        <svg viewBox="0 0 24 24" aria-hidden="true">
                            <path d="M3.5 7.5h17v4a2.5 2.5 0 000 5v4h-17v-4a2.5 2.5 0 000-5z"></path>
                            <path d="M12 8v12"></path>
                        </svg>
                    </a>
                    <a class="cb-nav-icon-button {{ request()->routeIs('profile', 'edit.profile') ? 'active' : '' }}"
                        href="{{ route('profile') }}" aria-label="Tài khoản" title="Tài khoản">
                        <svg viewBox="0 0 24 24" aria-hidden="true">
                            <circle cx="12" cy="8" r="4"></circle>
                            <path d="M4.5 20c1.2-4 3.7-6 7.5-6s6.3 2 7.5 6"></path>
                        </svg>
                    </a>
                @endif
                <form action="{{ route(auth()->user()->role === 'admin' ? 'admin.logout' : 'logout') }}"
                    method="POST" class="cb-nav-logout">
                    @csrf
                    <button class="nav-link cb-nav-button" type="submit">Đăng xuất</button>
                </form>
            @else
                <a class="nav-link cb-nav-button cb-nav-login {{ request()->routeIs('login') ? 'active' : '' }}"
                    href="{{ route('login') }}">Đăng nhập</a>
                <a class="nav-link cb-nav-button cb-nav-cta {{ request()->routeIs('register') ? 'active' : '' }}"
                    href="{{ route('register') }}">Đăng ký</a>
            @endauth
        </div>
    </div>
</nav>
