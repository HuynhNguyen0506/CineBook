@extends('layouts.admin')

@section('title', $screen->exists ? 'Sửa phòng chiếu' : 'Thêm phòng chiếu')

@section('content')
    <div class="mb-4">
        <h1 class="h3">{{ $screen->exists ? 'Cập nhật phòng chiếu' : 'Thêm phòng chiếu mới' }}</h1>
        <p class="text-secondary">Chọn rạp quản lý và đặt tên cho phòng. Số ghế sẽ tự động tính theo danh sách ghế đã tạo.</p>
    </div>

    <form
        method="POST"
        action="{{ $screen->exists ? route('admin.screens.update', $screen) : route('admin.screens.store') }}"
    >
        @csrf
        @if($screen->exists)
            @method('PUT')
        @endif

        <div class="panel p-4">
            <div class="mb-3">
                <label class="form-label fw-bold">Rạp</label>
                <select name="cinema_id" class="form-select" required>
                    <option value="">-- Chọn rạp --</option>
                    @foreach($cinemas as $cinema)
                        <option value="{{ $cinema->id }}" @selected(old('cinema_id', $screen->cinema_id) == $cinema->id)>
                            {{ $cinema->name }} - {{ $cinema->city }}
                        </option>
                    @endforeach
                </select>
                @error('cinema_id')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
                @if($cinemas->isEmpty())
                    <div class="text-warning mt-2">Bạn cần thêm rạp trước khi tạo phòng chiếu.</div>
                @endif
            </div>
            <div class="mb-3">
                <label class="form-label fw-bold">Tên phòng</label>
                <input
                    type="text"
                    name="name"
                    class="form-control"
                    value="{{ old('name', $screen->name) }}"
                    required
                    maxlength="255"
                    placeholder="Ví dụ: Phòng 1">
                @error('name')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>
            <div class="row g-3 mb-4">
                <div class="col-md-6">
                    <label for="regular_seat_price" class="form-label fw-bold">Giá ghế thường (VNĐ)</label>
                    <input
                        id="regular_seat_price"
                        type="number"
                        name="regular_seat_price"
                        class="form-control"
                        value="{{ old('regular_seat_price', $screen->regular_seat_price ?? 90000) }}"
                        min="1000"
                        max="1000000"
                        step="1000"
                        required>
                    @error('regular_seat_price')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-6">
                    <label for="vip_seat_price" class="form-label fw-bold">Giá ghế VIP (VNĐ)</label>
                    <input
                        id="vip_seat_price"
                        type="number"
                        class="form-control"
                        value="{{ old('vip_seat_price', $screen->vip_seat_price ?? 120000) }}"
                        min="1000"
                        max="1000000"
                        step="1000"
                        readonly>
                    <div class="form-text">Tự động = giá ghế thường + 30.000đ.</div>
                    @error('vip_seat_price')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>
            </div>
            <div class="d-flex gap-2">
                <button
                    type="submit"
                    class="btn btn-primary"
                    @disabled($cinemas->isEmpty())>
                    {{ $screen->exists ? 'Lưu thay đổi' : 'Thêm phòng' }}
                </button>
                <a href="{{ route('admin.screens.index') }}" class="btn btn-secondary">Quay lại</a>
            </div>
        </div>
    </form>

@push('scripts')
<script>
    const regularPriceInput = document.getElementById('regular_seat_price');
    const vipPriceInput = document.getElementById('vip_seat_price');
    if (regularPriceInput && vipPriceInput) {
        const updateVipPrice = () => {
            vipPriceInput.value = (Number(regularPriceInput.value || 0) + 30000);
        };
        regularPriceInput.addEventListener('input', updateVipPrice);
        updateVipPrice();
    }
</script>
@endpush
@endsection
