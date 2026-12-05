@extends('layouts.admin')

@section('title', 'Quy tắc giá vé')

@section('content')
    <div class="mb-4">
        <h1 class="h3 mb-1">Quy tắc giá vé</h1>
        <p class="text-secondary mb-0">Quy tắc được áp dụng theo điều kiện ngày, giờ và hạng ghế.</p>
        <p class="small text-secondary mt-2 mb-0">
            BR-03: giá cuối = giá cơ bản suất chiếu × hệ số ngày/giờ + phụ thu hạng ghế.
            Quy tắc phần trăm tạo hệ số; phụ thu ghế VIP lấy từ chênh lệch giá ghế VIP và ghế thường của phòng.
            Các điều chỉnh số tiền được cộng sau khi tính hệ số.
        </p>
    </div>

    <form method="POST"
        action="{{ $editingRule->exists ? route('admin.pricing.update', $editingRule) : route('admin.pricing.store') }}"
        class="card card-body mb-4">
        @csrf
        @if($editingRule->exists)
            @method('PUT')
        @endif

        <h2 class="h5">{{ $editingRule->exists ? 'Sửa quy tắc' : 'Thêm quy tắc' }}</h2>
        <div class="row g-3">
            <div class="col-md-6">
                <label for="name" class="form-label">Tên quy tắc</label>
                <input
                    id="name"
                    name="name"
                    class="form-control"
                    value="{{ old('name', $editingRule->name) }}"
                    required
                    maxlength="150">
                @error('name')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>
            <div class="col-md-3">
                <label for="seat_type" class="form-label">Hạng ghế</label>
                <select id="seat_type" name="seat_type" class="form-select">
                    <option value="">Tất cả</option>
                    <option value="standard" @selected(old('seat_type', $editingRule->seat_type) === 'standard')>Ghế thường</option>
                    <option value="vip" @selected(old('seat_type', $editingRule->seat_type) === 'vip')>Ghế VIP</option>
                    <option value="couple" @selected(old('seat_type', $editingRule->seat_type) === 'couple')>Ghế đôi</option>
                </select>
                @error('seat_type')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>
            <div class="col-md-3">
                <label for="day_type" class="form-label">Ngày áp dụng</label>
                <select id="day_type" name="day_type" class="form-select" required>
                    @foreach(['all' => 'Tất cả ngày', 'weekday' => 'Ngày thường', 'weekend' => 'Cuối tuần'] as $value => $label)
                        <option value="{{ $value }}" @selected(old('day_type', $editingRule->day_type) === $value)>
                            {{ $label }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label for="start_time" class="form-label">Bắt đầu giờ</label>
                <input id="start_time" name="start_time" type="time" class="form-control"
                    value="{{ old('start_time', $editingRule->start_time ? substr($editingRule->start_time, 0, 5) : '') }}">
                @error('start_time')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>
            <div class="col-md-3">
                <label for="end_time" class="form-label">Kết thúc giờ</label>
                <input id="end_time" name="end_time" type="time" class="form-control"
                    value="{{ old('end_time', $editingRule->end_time ? substr($editingRule->end_time, 0, 5) : '') }}">
                @error('end_time')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>
            <div class="col-md-3">
                <label for="adjustment_type" class="form-label">Kiểu điều chỉnh</label>
                <select id="adjustment_type" name="adjustment_type" class="form-select" required>
                    <option value="fixed" @selected(old('adjustment_type', $editingRule->adjustment_type) === 'fixed')>
                        Cộng số tiền (VNĐ)
                    </option>
                    <option value="percentage" @selected(old('adjustment_type', $editingRule->adjustment_type) === 'percentage')>
                        Tăng theo phần trăm
                    </option>
                </select>
            </div>
            <div class="col-md-3">
                <label for="adjustment_value" class="form-label">Giá trị</label>
                <input
                    id="adjustment_value"
                    name="adjustment_value"
                    type="number"
                    step="0.01"
                    min="0"
                    class="form-control"
                    value="{{ old('adjustment_value', $editingRule->adjustment_value ?? 0) }}"
                    required>
                @error('adjustment_value')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>
            <div class="col-md-3">
                <label for="priority" class="form-label">Ưu tiên</label>
                <input
                    id="priority"
                    name="priority"
                    type="number"
                    min="0"
                    max="100000"
                    class="form-control"
                    value="{{ old('priority', $editingRule->priority ?? 0) }}"
                    required>
            </div>
            <div class="col-md-3">
                <label for="valid_from" class="form-label">Có hiệu lực từ</label>
                <input id="valid_from" name="valid_from" type="date" class="form-control"
                    value="{{ old('valid_from', $editingRule->valid_from?->format('Y-m-d')) }}">
            </div>
            <div class="col-md-3">
                <label for="valid_until" class="form-label">Đến hết ngày</label>
                <input id="valid_until" name="valid_until" type="date" class="form-control"
                    value="{{ old('valid_until', $editingRule->valid_until?->format('Y-m-d')) }}">
                @error('valid_until') <div class="text-danger">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-3 d-flex align-items-end">
                <div class="form-check mb-2">
                    <input id="is_active" name="is_active" type="checkbox" value="1" class="form-check-input"
                        @checked(old('is_active', $editingRule->is_active ?? true))>
                    <label for="is_active" class="form-check-label">Đang áp dụng</label>
                </div>
            </div>
        </div>
        <div class="d-flex gap-2 mt-3">
            <button type="submit" class="btn btn-primary">{{ $editingRule->exists ? 'Lưu thay đổi' : 'Thêm quy tắc' }}</button>
            @if($editingRule->exists)
                <a href="{{ route('admin.pricing.index') }}" class="btn btn-outline-secondary">Hủy sửa</a>
            @endif
        </div>
    </form>

    <div class="card">
        <div class="table-responsive">
            <table class="table table-striped align-middle mb-0">
                <thead>
                    <tr>
                        <th>Quy tắc</th>
                        <th>Hạng ghế</th>
                        <th>Ngày / giờ</th>
                        <th>Điều chỉnh</th>
                        <th>Ưu tiên</th>
                        <th>Trạng thái</th>
                        <th class="text-end">Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pricingRules as $rule)
                        <tr>
                            <td>{{ $rule->name }}</td>
                            <td>{{ $rule->seat_type ?? 'Tất cả' }}</td>
                            <td>
                                {{ $rule->day_type }}
                                @if($rule->start_time && $rule->end_time)
                                    <div class="small text-secondary">
                                        {{ substr($rule->start_time, 0, 5) }}–{{ substr($rule->end_time, 0, 5) }}
                                    </div>
                                @endif
                            </td>
                            <td>
                                {{ $rule->adjustment_type === 'percentage' ? $rule->adjustment_value . '%' : number_format($rule->adjustment_value) . 'đ' }}
                            </td>
                            <td>{{ $rule->priority }}</td>
                            <td>{{ $rule->is_active ? 'Đang áp dụng' : 'Đã tắt' }}</td>
                            <td class="text-end text-nowrap">
                                <a
                                    href="{{ route('admin.pricing.index', ['edit' => $rule->id]) }}"
                                    class="btn btn-sm admin-action admin-action-edit"
                                >Sửa</a>
                                <form
                                    method="POST"
                                    action="{{ route('admin.pricing.destroy', $rule) }}"
                                    class="d-inline"
                                    onsubmit="return confirm('Xóa quy tắc giá này?')"
                                >
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm admin-action admin-action-delete" type="submit">
                                        Xóa
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-secondary py-4">
                                Chưa có quy tắc giá.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-3">
        {{ $pricingRules->links('pagination::bootstrap-5') }}
    </div>
@endsection
