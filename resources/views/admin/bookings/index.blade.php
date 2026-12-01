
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

<form method="GET" action="{{ route('admin.bookings.index') }}" class="panel mb-3">
    <div class="row g-2">

        <div class="col-md-7">
            <input
                type="text"
                name="q"
                class="form-control"
                value="{{ request('q') }}"
                placeholder="Tìm mã vé, tên khách, email hoặc tên phim">
        </div>

        <div class="col-md-3">
            <select name="status" class="form-select">
                <option value="">Tất cả trạng thái</option>

                <option value="pending" @selected(request('status') === 'pending')>
                    Chờ thanh toán
                </option>

                <option value="paid" @selected(request('status') === 'paid')>
                    Đã thanh toán
                </option>

                <option value="cancelled" @selected(request('status') === 'cancelled')>
                    Đã hủy
                </option>
            </select>
        </div>

        <div class="col-md-2 d-flex gap-2">
            <button class="btn btn-primary flex-fill">
                Tìm
            </button>

            <a href="{{ route('admin.bookings.index') }}" class="btn btn-outline-secondary">
                Xóa lọc
            </a>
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
                            class="btn btn-sm btn-outline-primary">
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
