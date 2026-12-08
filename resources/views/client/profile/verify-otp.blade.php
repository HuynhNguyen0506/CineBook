@extends('layouts.client')

@section('title', 'Xác thực email')

@section('content')
<div class="site-container py-5">

    <div class="card mx-auto shadow-sm" style="max-width: 450px;">
        <div class="card-body p-4">

            <h2 class="text-center mb-3">Xác thực email</h2>

            <p class="text-center text-secondary">
                Mã OTP đã được gửi đến email:
                <strong>{{ auth()->user()->email }}</strong>
            </p>

            <form action="{{ route('otp.verify') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label for="otp" class="form-label">
                        Nhập mã OTP
                    </label>

                    <input
                        type="text"
                        name="otp"
                        id="otp"
                        class="form-control @error('otp') is-invalid @enderror"
                        maxlength="6"
                        inputmode="numeric"
                        pattern="[0-9]{6}"
                        placeholder="Nhập 6 chữ số"
                        required
                        autofocus
                    >

                    @error('otp')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <button type="submit" class="btn btn-primary w-100">
                    Xác thực email
                </button>
            </form>

            <form action="{{ route('otp.send') }}" method="POST" class="mt-3">
                @csrf

                <button type="submit" class="btn btn-outline-secondary w-100">
                    Gửi lại mã OTP
                </button>
            </form>

            <div class="text-center mt-3">
                <a href="{{ route('profile') }}">
                    Quay lại hồ sơ
                </a>
            </div>

        </div>
    </div>

</div>
@endsection
