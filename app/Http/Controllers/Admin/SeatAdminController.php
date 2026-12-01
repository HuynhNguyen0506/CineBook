<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Screen;
use App\Models\Seat;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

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
        $seat = new Seat(['type' => 'standard']);
        $screens = Screen::with('cinema')->orderBy('cinema_id')->orderBy('name')->get();

        return view('admin.seats.form', compact('seat', 'screens'));
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        Seat::create($data);
        $this->updateCapacity($data['screen_id']);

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

        if ($seat->bookings()->exists() &&
            ($oldScreenId != $data['screen_id'] ||
             $seat->row_label != $data['row_label'] ||
             $seat->seat_number != $data['seat_number'] ||
             $seat->type != $data['type'])) {
            return back()->withErrors([
                'screen_id' => 'Ghế đã được sử dụng trong đơn đặt vé, không thể đổi phòng hoặc số ghế.'
            ])->withInput();
        }

        $seat->update($data);
        $this->updateCapacity($oldScreenId);
        $this->updateCapacity($data['screen_id']);

        return redirect()->route('admin.seats.index', ['screen_id' => $data['screen_id']])
            ->with('success', 'Đã cập nhật ghế.');
    }

    public function destroy(Seat $seat)
    {
        if ($seat->bookings()->exists()) {
            return back()->with('error', 'Không thể xóa ghế đã phát sinh đặt vé.');
        }

        $screenId = $seat->screen_id;
        $seat->delete();
        $this->updateCapacity($screenId);

        return back()->with('success', 'Đã xóa ghế.');
    }

    private function validated(Request $request, ?Seat $seat = null): array
    {
        return $request->validate([
            'screen_id' => 'required|exists:screens,id',
            'row_label' => ['required', 'string', 'max:3', 'regex:/^[A-Za-z]+$/'],
            'seat_number' => 'required|integer|min:1|max:999',
            'type' => 'required|in:standard,vip',
        ], [
            'row_label.regex' => 'Ký hiệu hàng ghế chỉ được chứa chữ cái, ví dụ A, B, C.',
        ]);
    }

    private function updateCapacity(int $screenId): void
    {
        Screen::whereKey($screenId)->update([
            'capacity' => Seat::where('screen_id', $screenId)->count()
        ]);
    }
}
