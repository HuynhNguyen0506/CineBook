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
            <a class="btn btn-outline-primary" href="{{ route('booking.history') }}">
                Lịch sử đặt vé <span aria-hidden="true">→</span>
            </a>
        </header>

        <div class="profile-layout">
            <aside class="profile-overview">
                <div class="profile-avatar">
                    @if($user->avatar)
                        <img
                            src="{{ asset('storage/' . $user->avatar) }}"
                            alt="Ảnh đại diện {{ $user->name }}"
                        >
                    @else
                        <span aria-hidden="true">
                            {{ \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($user->name, 0, 1)) }}
                        </span>
                    @endif
                </div>
                <h2>{{ $user->name }}</h2>
                <p class="profile-email">{{ $user->email }}</p>
                <div class="profile-avatar-form">
                    <button
                        type="button"
                        class="btn btn-outline-primary btn-sm"
                        data-bs-toggle="modal"
                        data-bs-target="#avatarUploadModal"
                    >
                        Cập nhật ảnh đại diện
                    </button>
                </div>
                <div class="profile-divider"></div>
                <div class="profile-email-verification">
                    @if($user->hasVerifiedEmail())
                        <span class="badge text-bg-success">Email đã xác minh</span>
                    @else
                        <span class="badge text-bg-warning">Email chưa xác minh</span>
                        <form
                            action="{{ route('verification.send') }}"
                            method="POST"
                            class="mt-2"
                        >
                            @csrf
                            <button type="submit" class="btn btn-outline-primary btn-sm">Gửi lại liên kết xác minh</button>
                        </form>
                    @endif
                </div>
                <div class="profile-divider"></div>
                <div class="profile-overview-item">
                    <span>Thành phố ưa thích</span>
                    <strong>
                        {{ $user->city?->name ?? 'Chưa thiết lập' }}
                    </strong>
                </div>
                <div class="profile-overview-item">
                    <span>Ngôn ngữ</span>
                    <strong>
                        {{ $user->preferred_language === 'en' ? 'English' : 'Tiếng Việt' }}
                    </strong>
                </div>
                <a class="profile-history-link" href="{{ route('booking.history') }}">
                    Xem các vé đã đặt <span aria-hidden="true">→</span>
                </a>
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
                            @error('name')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-12">
                            <label for="email" class="form-label">Email</label>
                            <input id="email" name="email" type="email"
                                class="form-control @error('email') is-invalid @enderror"
                                value="{{ old('email', $user->email) }}" required maxlength="255" autocomplete="email">
                            @error('email')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                            <div class="form-text">Thay đổi email sẽ yêu cầu xác minh lại địa chỉ mới.</div>
                        </div>

                        <div class="col-md-7">
                            <label for="phone" class="form-label">Số điện thoại</label>
                            <input
                                id="phone"
                                name="phone"
                                type="tel"
                                class="form-control @error('phone') is-invalid @enderror"
                                value="{{ old('phone', $user->phone) }}" maxlength="20" autocomplete="tel">
                            @error('phone')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-5">
                            <label for="age" class="form-label">Tuổi</label>
                            <input
                                id="age"
                                name="age"
                                type="number"
                                min="1"
                                max="120"
                                class="form-control @error('age') is-invalid @enderror"
                                value="{{ old('age', $user->age) }}"
                            >
                            @error('age')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="preferred_language" class="form-label">Ngôn ngữ ưa thích</label>
                            <select
                                id="preferred_language"
                                name="preferred_language"
                                class="form-select"
                                required
                            >
                                <option value="vi" @selected(old('preferred_language', $user->preferred_language) === 'vi')>
                                    Tiếng Việt
                                </option>
                                <option value="en" @selected(old('preferred_language', $user->preferred_language) === 'en')>
                                    English
                                </option>
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label for="city_id" class="form-label">Thành phố ưa thích</label>
                            <select id="city_id" name="city_id" class="form-select @error('city_id') is-invalid @enderror">
                                <option value="">Chưa chọn</option>
                                @foreach ($cities as $city)
                                    <option
                                        value="{{ $city->id }}"
                                        @selected((string) old('city_id', $user->city_id) === (string) $city->id)
                                    >
                                        {{ $city->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('city_id')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="profile-form-actions">
                        <span>Hãy kiểm tra thông tin trước khi lưu.</span>
                        <button type="submit" class="btn btn-primary px-4">Lưu hồ sơ</button>
                    </div>
                </form>
            </section>
        </div>

        <div class="modal fade avatar-upload-modal" id="avatarUploadModal" tabindex="-1"
            aria-labelledby="avatarUploadModalLabel" aria-hidden="true"
            data-show-on-load="@error('avatar') 1 @else 0 @enderror">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <form
                        action="{{ route('profile.avatar') }}"
                        method="POST"
                        enctype="multipart/form-data"
                        data-avatar-upload-form
                    >
                        @csrf
                        <div class="modal-header">
                            <h2 class="modal-title h5" id="avatarUploadModalLabel">Cập nhật ảnh đại diện</h2>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Đóng"></button>
                        </div>
                        <div class="modal-body text-center">
                            <div class="avatar-upload-preview">
                                @if($user->avatar)
                                    <img
                                        src="{{ asset('storage/' . $user->avatar) }}"
                                        alt="Ảnh xem trước"
                                        data-avatar-preview
                                    >
                                    <span class="d-none" data-avatar-placeholder aria-hidden="true">Ảnh xem trước</span>
                                @else
                                    <img class="d-none" alt="Ảnh xem trước" data-avatar-preview>
                                    <span data-avatar-placeholder aria-hidden="true">Chọn ảnh để xem trước</span>
                                @endif
                            </div>
                            <label for="avatar-upload-input" class="avatar-upload-picker">
                                <span class="d-block fw-semibold">Chọn hình ảnh</span>
                                <small>JPG, PNG hoặc WEBP · Tối đa 5 MB</small>
                            </label>
                            <input
                                id="avatar-upload-input"
                                name="avatar"
                                type="file"
                                accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
                                class="visually-hidden @error('avatar') is-invalid @enderror"
                                data-avatar-input
                                required
                            >
                            <div class="small text-secondary mt-2" data-avatar-filename>Chưa chọn tệp</div>
                            @error('avatar')
                                <div class="text-danger small mt-2">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Hủy</button>
                            <button type="submit" class="btn btn-primary" data-avatar-submit disabled>Tải ảnh lên</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
