<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Cinema;
use App\Models\Screen;
use Illuminate\Http\Request;

class ScreenAdminController extends Controller
{
    public function index(Request $request)
    {
        $filters = $request->validate([
            'q' => 'nullable|string|max:100',
            'cinema_id' => 'nullable|integer|exists:cinemas,id',
        ]);

        $query = Screen::with('cinema')->withCount('seats', 'showtimes');

        if (!empty($filters['q'])) {
            $keyword = $filters['q'];
            $query->where(function ($builder) use ($keyword) {
                $builder->where('name', 'like', "%{$keyword}%")
                    ->orWhereHas('cinema', function ($cinemaQuery) use ($keyword) {
                        $cinemaQuery->where('name', 'like', "%{$keyword}%");
                    });
            });
        }

        if (!empty($filters['cinema_id'])) {
            $query->where('cinema_id', $filters['cinema_id']);
        }

        $screens = $query->orderBy('cinema_id')->orderBy('name')
            ->paginate(15)->withQueryString();
        $cinemas = Cinema::orderBy('name')->get(['id', 'name']);

        return view('admin.screens.index', compact('screens', 'cinemas'));
    }

    public function create()
    {
        $screen = new Screen();
        $cinemas = Cinema::orderBy('name')->get();

        return view('admin.screens.form', compact('screen', 'cinemas'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'cinema_id' => 'required|exists:cinemas,id',
            'name' => 'required|string|max:100',
            'regular_seat_price' => 'required|integer|min:1000|max:1000000',
        ]);
        $data['vip_seat_price'] = (int) $data['regular_seat_price'] + 30000;

        Screen::create($data);

        return redirect()->route('admin.screens.index')
            ->with('success', 'Đã thêm phòng chiếu. Tiếp theo, hãy tạo ghế cho phòng.');
    }

    public function edit(Screen $screen)
    {
        $cinemas = Cinema::orderBy('name')->get();
        return view('admin.screens.form', compact('screen', 'cinemas'));
    }

    public function update(Request $request, Screen $screen)
    {
        $data = $request->validate([
            'cinema_id' => 'required|exists:cinemas,id',
            'name' => 'required|string|max:100',
            'regular_seat_price' => 'required|integer|min:1000|max:1000000',
        ]);
        $data['vip_seat_price'] = (int) $data['regular_seat_price'] + 30000;

        $screen->update($data);

        return redirect()->route('admin.screens.index')
            ->with('success', 'Đã cập nhật phòng chiếu.');
    }

    public function destroy(Screen $screen)
    {
        if ($screen->showtimes()->exists()) {
            return back()->with('error', 'Không thể xóa phòng đang có suất chiếu. Hãy xử lý các suất chiếu trước.');
        }

        if ($screen->seats()->whereHas('showtimeSeats', function ($query) {
            $query->whereIn('status', ['held', 'booked']);
        })->exists()) {
            return back()->with('error', 'Không thể xóa phòng có ghế đã phát sinh đặt vé.');
        }

        $screen->delete();

        return back()->with('success', 'Đã xóa phòng chiếu.');
    }
}
