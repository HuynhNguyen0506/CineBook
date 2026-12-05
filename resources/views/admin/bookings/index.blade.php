
@extends('layouts.admin')

@section('title', 'Quản lý đặt vé')

@section('content')

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <h1 class="h3 mb-1">Quản lý đặt vé</h1>
        <p class="text-secondary mb-0">
            Theo dõi các đơn đặt vé của khách hàng.
        </p>
    </div>

    <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-secondary">
        Quay lại Dashboard
    </a>
</div>

<form method="GET" action="{{ route('admin.bookings.index') }}" class="panel p-3 mb-3">
    <div class="row g-2">
        <div class="col-md-6 col-xl-4">
            <label for="booking-search" class="form-label">Tìm đặt vé</label>
            <input
                type="text"
                name="q"
                id="booking-search"
                class="form-control"
                value="{{ request('q') }}"
                placeholder="Tìm mã vé, tên khách, email hoặc tên phim">
        </div>

        <div class="col-md-6 col-xl-3">
            <label for="booking-status" class="form-label">Trạng thái đặt</label>
            <select id="booking-status" name="status" class="form-select">
                <option value="">Tất cả trạng thái</option>
                @php($bookingStatusLabels = [
                    'pending' => 'Chờ xử lý',
                    'confirmed' => 'Đã xác nhận',
                    'cancelled' => 'Đã hủy',
                    'failed' => 'Thất bại',
                    'expired' => 'Hết hạn',
                ])
                @foreach($bookingStatuses as $status)
                    <option value="{{ $status }}" @selected(request('status') === $status)>
                        {{ $bookingStatusLabels[$status] ?? $status }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="col-md-6 col-xl-3">
            <label for="booking-payment-status" class="form-label">Thanh toán</label>
            <select id="booking-payment-status" name="payment_status" class="form-select">
                <option value="">Tất cả thanh toán</option>
                @php($paymentStatusLabels = [
                    'unpaid' => 'Chưa thanh toán',
                    'paid' => 'Đã thanh toán',
                    'failed' => 'Thanh toán lỗi',
                    'refunded' => 'Đã hoàn tiền',
                ])
                @foreach($paymentStatuses as $status)
                    <option value="{{ $status }}" @selected(request('payment_status') === $status)>
                        {{ $paymentStatusLabels[$status] ?? $status }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="col-md-6 col-xl-2">
            <label for="booking-cinema" class="form-label">Rạp</label>
            <select id="booking-cinema" name="cinema_id" class="form-select">
                <option value="">Tất cả rạp</option>
                @foreach($cinemas as $cinema)
                    <option value="{{ $cinema->id }}" @selected(request('cinema_id') == $cinema->id)>
                        {{ $cinema->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="col-md-4">
            <label for="booking-date-from" class="form-label">Đặt từ ngày</label>
            <input
                id="booking-date-from"
                type="date"
                name="date_from"
                value="{{ request('date_from') }}"
                class="form-control">
        </div>

        <div class="col-md-4">
            <label for="booking-date-to" class="form-label">Đến ngày</label>
            <input
                id="booking-date-to"
                type="date"
                name="date_to"
                value="{{ request('date_to') }}"
                class="form-control">
        </div>

        <div class="col-md-4 d-flex gap-2 align-items-end">
            <button type="submit" class="btn btn-primary">Lọc</button>
            <a href="{{ route('admin.bookings.index') }}" class="btn btn-outline-secondary">Xóa lọc</a>
        </div>
    </div>
</form>

<div class="table-responsive panel">

    <table class="table align-middle mb-0">

        <thead>
            <tr>
                <th>Mã vé</th>
                <th>Khách hàng</th>
                <th>Phim</th>
                <th>Suất chiếu</th>
                <th>Ghế</th>
                <th>Tổng tiền</th>
                <th>Trạng thái</th>
                <th></th>
            </tr>
        </thead>

        <tbody>

            @forelse($bookings as $booking)

                <tr>
                    <td class="fw-bold">
                        {{ $booking->booking_code }}
                    </td>

                    <td>
                        {{ $booking->user->name ?? 'Tài khoản đã xóa' }}

                        <div class="small text-secondary">
                            {{ $booking->user->email ?? '' }}
                        </div>
                    </td>

                    <td>
                        {{ $booking->showtime->movie->title ?? 'Phim không tồn tại' }}
                    </td>

                    <td>
                        {{ $booking->showtime->starts_at->format('d/m/Y H:i') }}
                    </td>

                    <td>
                        {{ $booking->details->pluck('seat_label')->join(', ') }}
                    </td>

                    <td>
                        {{ number_format($booking->total_amount) }}đ
                    </td>

                    <td>
                        @if($booking->payment_status === 'paid')
                            <span class="badge text-bg-success">
                                Đã thanh toán
                            </span>
                        @elseif($booking->status === 'pending')
                            <span class="badge text-bg-warning">
                                Chờ thanh toán
                            </span>
                        @else
                            <span class="badge text-bg-secondary">
                                {{ $booking->status }}
                            </span>
                        @endif
                    </td>

                    <td>
                        <a
                            href="{{ route('admin.bookings.show', $booking) }}"
                            class="btn btn-sm admin-action admin-action-view">
                            Chi tiết
                        </a>
                    </td>
                </tr>

            @empty

                <tr>
                    <td colspan="8" class="text-center text-secondary py-4">
                        Chưa có đơn đặt vé phù hợp.
                    </td>
                </tr>

            @endforelse

        </tbody>

    </table>

    <div class="mt-3">
        {{ $bookings->links('pagination::bootstrap-5') }}
    </div>

</div>

@endsection
