<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Cinema;
use App\Models\Screen;
use Illuminate\Http\Request;

class ScreenAdminController extends Controller
{
    public function index()
    {
        $screens = Screen::with('cinema')->withCount('seats', 'showtimes')
            ->orderBy('cinema_id')->orderBy('name')->paginate(15);

        return view('admin.screens.index', compact('screens'));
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
        ]);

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
        ]);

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
