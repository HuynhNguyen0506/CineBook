<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Movie;
use App\Models\Screen;
use App\Models\Showtime;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Validation\ValidationException;

class ShowtimeAdminController extends Controller
{
    public function index()
    {
        $showtimes = Showtime::with(['movie', 'screen.cinema'])
            ->latest('starts_at')->paginate(15);

        return view('admin.showtimes.index', compact('showtimes'));
    }

    public function create()
    {
        $showtime = new Showtime(['status' => 'active', 'base_price' => 90000]);
        $movies = Movie::orderBy('title')->get();
        $screens = Screen::with('cinema')->withCount('seats')
            ->orderBy('cinema_id')->orderBy('name')->get();

        return view('admin.showtimes.form', compact('showtime', 'movies', 'screens'));
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $this->checkSchedule($data);

        Showtime::create($data);

        return redirect()->route('admin.showtimes.index')
            ->with('success', 'Đã thêm suất chiếu.');
    }

    public function edit(Showtime $showtime)
    {
        $movies = Movie::orderBy('title')->get();
        $screens = Screen::with('cinema')->withCount('seats')
            ->orderBy('cinema_id')->orderBy('name')->get();

        return view('admin.showtimes.form', compact('showtime', 'movies', 'screens'));
    }

    public function update(Request $request, Showtime $showtime)
    {
        $data = $this->validated($request, $showtime);

        if ($showtime->bookings()->exists()) {
            $scheduleChanged =
                $showtime->movie_id != $data['movie_id'] ||
                $showtime->screen_id != $data['screen_id'] ||
                $showtime->starts_at->format('Y-m-d\TH:i') != $data['starts_at'];

            if ($scheduleChanged) {
                return back()->withErrors([
                    'starts_at' => 'Suất chiếu đã có khách đặt vé, không thể thay đổi phim, phòng hoặc giờ chiếu.'
                ])->withInput();
            }
        }

        $this->checkSchedule($data, $showtime->id);
        $showtime->update($data);

        return redirect()->route('admin.showtimes.index')
            ->with('success', 'Đã cập nhật suất chiếu.');
    }

    public function destroy(Showtime $showtime)
    {
        if ($showtime->bookings()->exists()) {
            return back()->with('error', 'Không thể xóa suất chiếu đã có khách đặt vé.');
        }

        $showtime->delete();

        return back()->with('success', 'Đã xóa suất chiếu.');
    }

    private function validated(Request $request, ?Showtime $showtime = null): array
    {
        $startsAtRules = ['required', 'date_format:Y-m-d\TH:i'];

        // Khi sửa suất chiếu cũ, cho phép giữ nguyên thời gian đã qua.
        if (!$showtime || !$showtime->starts_at ||
            $request->input('starts_at') !== $showtime->starts_at->format('Y-m-d\TH:i')) {
            $startsAtRules[] = 'after:now';
        }

        return $request->validate([
            'movie_id' => 'required|exists:movies,id',
            'screen_id' => 'required|exists:screens,id',
            'starts_at' => $startsAtRules,
            'base_price' => 'required|integer|min:1000|max:1000000',
            'status' => 'required|in:active,cancelled',
        ]);
    }

    private function checkSchedule(array $data, ?int $ignoreId = null): void
    {
        if ($data['status'] !== 'active') {
            return;
        }

        $movie = Movie::findOrFail($data['movie_id']);
        $newStart = Carbon::parse($data['starts_at']);
        $newEnd = $newStart->copy()->addMinutes($movie->duration);

        $query = Showtime::with('movie')
            ->where('screen_id', $data['screen_id'])
            ->where('status', 'active');

        if ($ignoreId) {
            $query->where('id', '!=', $ignoreId);
        }

        foreach ($query->get() as $existing) {
            $oldStart = Carbon::parse($existing->starts_at);
            $oldEnd = $oldStart->copy()->addMinutes($existing->movie->duration);

            if ($oldStart < $newEnd && $oldEnd > $newStart) {
                throw ValidationException::withMessages([
                    'starts_at' => 'Phòng chiếu đã có suất chiếu khác trong khoảng thời gian này.'
                ]);
            }
        }
    }
}
