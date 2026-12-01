<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Cinema;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CinemaAdminController extends Controller
{
    public function index()
    {
        $cinemas = Cinema::withCount('screens')->orderBy('name')->paginate(15);
        return view('admin.cinemas.index', compact('cinemas'));
    }

    public function create()
    {
        $cinema = new Cinema();
        return view('admin.cinemas.form', compact('cinema'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:150',
            'address' => 'required|string|max:255',
            'city' => 'required|string|max:100',
        ]);

        $data['slug'] = Str::slug($data['name']) . '-' . Str::lower(Str::random(6));
        Cinema::create($data);

        return redirect()->route('admin.cinemas.index')
            ->with('success', 'Đã thêm rạp chiếu phim.');
    }

    public function edit(Cinema $cinema)
    {
        return view('admin.cinemas.form', compact('cinema'));
    }

    public function update(Request $request, Cinema $cinema)
    {
        $data = $request->validate([
            'name' => 'required|string|max:150',
            'address' => 'required|string|max:255',
            'city' => 'required|string|max:100',
        ]);

        $cinema->update($data);

        return redirect()->route('admin.cinemas.index')
            ->with('success', 'Đã cập nhật thông tin rạp.');
    }

    public function destroy(Cinema $cinema)
    {
        if ($cinema->screens()->exists()) {
            return back()->with('error', 'Không thể xóa rạp đang có phòng chiếu. Hãy xử lý các phòng chiếu trước.');
        }

        $cinema->delete();

        return back()->with('success', 'Đã xóa rạp.');
    }
}
