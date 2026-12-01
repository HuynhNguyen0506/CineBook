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
        $query = Seat::with('screen.cinema')->orderBy('screen_id')
            ->orderBy('row_label')->orderBy('seat_number');

        if ($request->filled('screen_id')) {
            $query->where('screen_id', $request->screen_id);
        }

        $seats = $query->paginate(30)->withQueryString();
        $screens = Screen::with('cinema')->orderBy('cinema_id')->orderBy('name')->get();

        return view('admin.seats.index', compact('seats', 'screens'));
    }

    public function create()
    {
        $seat = new Seat(['seat_type' => 'Gold']);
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
            'type' => 'required|in:Gold,Platinum,Box',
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
