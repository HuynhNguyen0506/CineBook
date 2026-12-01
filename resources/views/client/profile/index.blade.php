@extends('layouts.client')

@section('title', 'Hồ sơ cá nhân')

@section('content')
    <div class="site-container py-4 profile-page">
        <header class="profile-page-header">
            <div>
                <div class="section-eyebrow">Tài khoản CineBook</div>
                <h1>Hồ sơ cá nhân</h1>
                <p class="mb-0">Quản lý thông tin để đặt vé và nhận trải nghiệm phù hợp hơn.</p>
            </div>
            <a class="btn btn-outline-primary" href="{{ route('booking.history') }}">Lịch sử đặt vé <span aria-hidden="true">→</span></a>
        </header>

        <div class="profile-layout">
            <aside class="profile-overview">
                <div class="profile-avatar" aria-hidden="true">{{ \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($user->name, 0, 1)) }}</div>
                <h2>{{ $user->name }}</h2>
                <p class="profile-email">{{ $user->email }}</p>
                <div class="profile-divider"></div>
                <div class="profile-overview-item">
                    <span>Thành phố ưa thích</span>
                    <strong>{{ $user->city?->name ?? 'Chưa thiết lập' }}</strong>
                </div>
                <div class="profile-overview-item">
                    <span>Ngôn ngữ</span>
                    <strong>{{ $user->preferred_language === 'en' ? 'English' : 'Tiếng Việt' }}</strong>
                </div>
                <a class="profile-history-link" href="{{ route('booking.history') }}">Xem các vé đã đặt <span aria-hidden="true">→</span></a>
            </aside>

            <section class="profile-form-card" aria-labelledby="profile-form-heading">
                <div class="profile-form-heading">
                    <div class="section-eyebrow">Thông tin tài khoản</div>
                    <h2 id="profile-form-heading">Cập nhật hồ sơ</h2>
                    <p class="mb-0">Các thay đổi sẽ được lưu vào tài khoản CineBook của bạn.</p>
                </div>

                <form action="{{ route('edit.profile') }}" method="POST" class="profile-form">
                    @csrf
                    @method('PUT')

                    <div class="row g-3">
                        <div class="col-12">
                            <label for="name" class="form-label">Họ và tên</label>
                            <input id="name" name="name" class="form-control @error('name') is-invalid @enderror"
                                value="{{ old('name', $user->name) }}" required maxlength="100" autocomplete="name">
                            @error('name') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-7">
                            <label for="phone" class="form-label">Số điện thoại</label>
                            <input id="phone" name="phone" type="tel" class="form-control @error('phone') is-invalid @enderror"
                                value="{{ old('phone', $user->phone) }}" maxlength="20" autocomplete="tel">
                            @error('phone') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-5">
                            <label for="age" class="form-label">Tuổi</label>
                            <input id="age" name="age" type="number" min="1" max="120"
                                class="form-control @error('age') is-invalid @enderror" value="{{ old('age', $user->age) }}">
                            @error('age') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="preferred_language" class="form-label">Ngôn ngữ ưa thích</label>
                            <select id="preferred_language" name="preferred_language" class="form-select" required>
                                <option value="vi" @selected(old('preferred_language', $user->preferred_language) === 'vi')>Tiếng Việt</option>
                                <option value="en" @selected(old('preferred_language', $user->preferred_language) === 'en')>English</option>
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label for="city_id" class="form-label">Thành phố ưa thích</label>
                            <select id="city_id" name="city_id" class="form-select @error('city_id') is-invalid @enderror">
                                <option value="">Chưa chọn</option>
                                @foreach ($cities as $city)
                                    <option value="{{ $city->id }}" @selected((string) old('city_id', $user->city_id) === (string) $city->id)>
                                        {{ $city->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('city_id') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <div class="profile-form-actions">
                        <span>Hãy kiểm tra thông tin trước khi lưu.</span>
                        <button type="submit" class="btn btn-primary px-4">Lưu hồ sơ</button>
                    </div>
                </form>
            </section>
        </div>
    </div>
@endsection
