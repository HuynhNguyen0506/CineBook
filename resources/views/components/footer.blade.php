<footer class="site-footer mt-5">
    <div class="container py-4">
        <div class="row gy-3 align-items-center">
            <div class="col-md-5">
                <a class="navbar-brand fw-bold d-inline-flex align-items-center gap-2" href="{{ route('home') }}">
                    <img class="cb-nav-logo" src="{{ asset('images/cinebook-icon.svg') }}" alt="" width="29" height="29">
                    <span>Cine<span class="brand-accent">Book</span></span>
                </a>
                <p class="small text-secondary mb-0 mt-2">Tìm phim hay, chọn chỗ đẹp, tận hưởng trọn vẹn.</p>
            </div>
            <div class="col-md-4 small text-secondary">Đặt vé trực tuyến · Vé điện tử tiện lợi</div>
            <div class="col-md-3 text-md-end small">
                <a href="{{ route('movies.index') }}">Khám phá phim</a>
                <div class="text-secondary mt-1">&copy; {{ date('Y') }} CineBook</div>
            </div>
        </div>
    </div>
</footer>