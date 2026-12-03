@extends('layouts.admin')

@section('title', 'Báo cáo doanh thu')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
        <div>
            <h1 class="h4 mb-1">Doanh thu</h1>
            <p class="text-secondary mb-0">{{ $start->format('d/m/Y') }} – {{ $end->format('d/m/Y') }}</p>
        </div>
        <form method="GET" action="{{ route('admin.reports.index') }}" class="d-flex gap-2">
            <label for="period" class="visually-hidden">Khoảng thời gian</label>
            <select id="period" name="period" class="form-select">
                <option value="daily" @selected($period === 'daily')>Hôm nay</option>
                <option value="weekly" @selected($period === 'weekly')>Tuần này</option>
                <option value="monthly" @selected($period === 'monthly')>Tháng này</option>
            </select>
            <button type="submit" class="btn btn-primary">Xem</button>
        </form>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-md-6">
            <div class="card h-100">
                <div class="card-body">
                    <div class="text-secondary">Số đơn đã thanh toán</div>
                    <div class="display-6">{{ number_format($bookingCount) }}</div>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card h-100">
                <div class="card-body">
                    <div class="text-secondary">Tổng doanh thu</div>
                    <div class="display-6">{{ number_format($revenue) }}đ</div>
                </div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="table-responsive">
            <table class="table table-striped align-middle mb-0">
                <thead>
                    <tr>
                        <th>Thời gian</th>
                        <th>Số đơn</th>
                        <th>Doanh thu</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($rows as $row)
                        <tr>
                            <td>{{ $row['label'] }}</td>
                            <td>{{ $row['bookings'] }}</td>
                            <td>{{ number_format($row['revenue']) }}đ</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection
