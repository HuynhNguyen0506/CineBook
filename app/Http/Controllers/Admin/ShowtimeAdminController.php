<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Cinema;
use App\Models\Movie;
use App\Models\Screen;
use App\Models\Showtime;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Validation\ValidationException;

class ShowtimeAdminController extends Controller
{
    public function index(Request $request)
    {
        $filters = $request->validate([
            'q' => 'nullable|string|max:100',
            'movie_id' => 'nullable|integer|exists:movies,id',
            'cinema_id' => 'nullable|integer|exists:cinemas,id',
            'status' => 'nullable|string|max:30',
            'date_from' => 'nullable|date_format:Y-m-d',
            'date_to' => 'nullable|date_format:Y-m-d',
        ]);

        $showtimeStatuses = Showtime::query()
            ->whereNotNull('status')
            ->distinct()
            ->orderBy('status')
            ->pluck('status');
        $query = Showtime::with(['movie', 'screen.cinema']);

        if (!empty($filters['q'])) {
            $keyword = $filters['q'];
            $query->where(function ($builder) use ($keyword) {
                $builder->whereHas('movie', function ($movieQuery) use ($keyword) {
                    $movieQuery->where('title', 'like', "%{$keyword}%");
                })->orWhereHas('screen', function ($screenQuery) use ($keyword) {
                    $screenQuery->where('name', 'like', "%{$keyword}%")
                        ->orWhereHas('cinema', function ($cinemaQuery) use ($keyword) {
                            $cinemaQuery->where('name', 'like', "%{$keyword}%");
                        });
                });
            });
        }

        if (!empty($filters['movie_id'])) {
            $query->where('movie_id', $filters['movie_id']);
        }

        if (!empty($filters['cinema_id'])) {
            $query->whereHas('screen', function ($screenQuery) use ($filters) {
                $screenQuery->where('cinema_id', $filters['cinema_id']);
            });
        }

        if (!empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        if (!empty($filters['date_from'])) {
            $query->whereDate('start_at', '>=', $filters['date_from']);
        }

        if (!empty($filters['date_to'])) {
            $query->whereDate('start_at', '<=', $filters['date_to']);
        }

        $showtimes = $query->latest('start_at')->paginate(15)->withQueryString();
        $movies = Movie::orderBy('title')->get(['id', 'title']);
        $cinemas = Cinema::orderBy('name')->get(['id', 'name']);

        return view('admin.showtimes.index', compact(
            'showtimes',
            'movies',
            'cinemas',
            'showtimeStatuses'
        ));
    }

    public function create()
    {
        $showtime = new Showtime(['status' => 'scheduled', 'base_price' => 90000]);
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
                !$showtime->start_at->equalTo($data['start_at']);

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

        if (!$showtime || !$showtime->start_at ||
            $request->input('starts_at') !== $showtime->start_at->format('Y-m-d\TH:i')) {
            $startsAtRules[] = 'after:now';
        }

        $data = $request->validate([
            'movie_id' => 'required|exists:movies,id',
            'screen_id' => 'required|exists:screens,id',
            'starts_at' => $startsAtRules,
            'base_price' => 'required|integer|min:1000|max:1000000',
            'status' => 'required|in:scheduled,cancelled',
        ]);

        $movie = Movie::findOrFail($data['movie_id']);
        $startAt = Carbon::createFromFormat('Y-m-d\TH:i', $data['starts_at']);

        return [
            'movie_id' => $data['movie_id'],
            'screen_id' => $data['screen_id'],
            'start_at' => $startAt,
            'end_at' => $startAt->copy()->addMinutes($movie->duration_minutes),
            'base_price' => $data['base_price'],
            'status' => $data['status'],
        ];
    }

    private function checkSchedule(array $data, ?int $ignoreId = null): void
    {
        if (!in_array($data['status'], ['scheduled', 'active'], true)) {
            return;
        }

        $newStart = Carbon::parse($data['start_at']);
        $newEnd = Carbon::parse($data['end_at']);

        $query = Showtime::with('movie')
            ->where('screen_id', $data['screen_id'])
            ->whereIn('status', ['scheduled', 'active']);

        if ($ignoreId) {
            $query->where('id', '!=', $ignoreId);
        }

        foreach ($query->get() as $existing) {
            $oldStart = Carbon::parse($existing->start_at);
            $oldEnd = Carbon::parse($existing->end_at);

            if ($oldStart < $newEnd && $oldEnd > $newStart) {
                throw ValidationException::withMessages([
                    'starts_at' => 'Phòng chiếu đã có suất chiếu khác trong khoảng thời gian này.'
                ]);
            }
        }
    }
}
