<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Screen;
use App\Models\Seat;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class SeatAdminController extends Controller
{
    public function index(Request $request)
    {
        $filters = $request->validate([
            'q' => 'nullable|string|max:100',
            'screen_id' => 'nullable|integer|exists:screens,id',
            'seat_type' => 'nullable|string|max:30',
        ]);

        $seatTypes = Seat::query()
            ->whereNotNull('seat_type')
            ->distinct()
            ->orderBy('seat_type')
            ->pluck('seat_type');
        $query = Seat::with('screen.cinema')->orderBy('screen_id')
            ->orderBy('row_label')->orderBy('seat_number');

        if (!empty($filters['q'])) {
            $keyword = $filters['q'];
            $query->where(function ($builder) use ($keyword) {
                $builder->where('row_label', 'like', "%{$keyword}%")
                    ->orWhereHas('screen', function ($screenQuery) use ($keyword) {
                        $screenQuery->where('name', 'like', "%{$keyword}%")
                            ->orWhereHas('cinema', function ($cinemaQuery) use ($keyword) {
                                $cinemaQuery->where('name', 'like', "%{$keyword}%");
                            });
                    });

                if (ctype_digit($keyword)) {
                    $builder->orWhere('seat_number', (int) $keyword);
                }
            });
        }

        if (!empty($filters['screen_id'])) {
            $query->where('screen_id', $filters['screen_id']);
        }

        if (!empty($filters['seat_type'])) {
            $query->where('seat_type', $filters['seat_type']);
        }

        $seats = $query->paginate(30)->withQueryString();
        $screens = Screen::with('cinema')->orderBy('cinema_id')->orderBy('name')->get();

        return view('admin.seats.index', compact('seats', 'screens', 'seatTypes'));
    }

    public function create()
    {
        $seat = new Seat(['seat_type' => 'standard']);
        $screens = Screen::with('cinema')->orderBy('cinema_id')->orderBy('name')->get();

        return view('admin.seats.form', compact('seat', 'screens'));
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        Seat::create($data);

        return redirect()->route('admin.seats.index', ['screen_id' => $data['screen_id']])
            ->with('success', 'Đã thêm ghế.');
    }

    public function edit(Seat $seat)
    {
        $screens = Screen::with('cinema')->orderBy('cinema_id')->orderBy('name')->get();
        return view('admin.seats.form', compact('seat', 'screens'));
    }

    public function update(Request $request, Seat $seat)
    {
        $data = $this->validated($request, $seat);
        $oldScreenId = $seat->screen_id;

        if ($this->hasBookings($seat) &&
            ($oldScreenId != $data['screen_id'] ||
             $seat->row_label != $data['row_label'] ||
             $seat->seat_number != $data['seat_number'] ||
             $seat->type != $data['seat_type'])) {
            return back()->withErrors([
                'screen_id' => 'Ghế đã được sử dụng trong đơn đặt vé, không thể đổi phòng hoặc số ghế.'
            ])->withInput();
        }

        $seat->update($data);

        return redirect()->route('admin.seats.index', ['screen_id' => $data['screen_id']])
            ->with('success', 'Đã cập nhật ghế.');
    }

    public function destroy(Seat $seat)
    {
        if ($this->hasBookings($seat)) {
            return back()->with('error', 'Không thể xóa ghế đã phát sinh đặt vé.');
        }

        $seat->delete();

        return back()->with('success', 'Đã xóa ghế.');
    }

    private function validated(Request $request, ?Seat $seat = null): array
    {
        $data = $request->validate([
            'screen_id' => 'required|exists:screens,id',
            'row_label' => ['required', 'string', 'max:3', 'regex:/^[A-Za-z]+$/'],
            'seat_number' => 'required|integer|min:1|max:999',
            'type' => 'required|in:standard,vip,couple',
        ], [
            'row_label.regex' => 'Ký hiệu hàng ghế chỉ được chứa chữ cái, ví dụ A, B, C.',
        ]);

        $data['seat_type'] = $data['type'];
        unset($data['type']);

        return $data;
    }

    private function hasBookings(Seat $seat): bool
    {
        return DB::table('booking_details')
            ->join('showtime_seats', 'showtime_seats.id', '=', 'booking_details.showtime_seat_id')
            ->where('showtime_seats.seat_id', $seat->id)
            ->exists();
    }
}
