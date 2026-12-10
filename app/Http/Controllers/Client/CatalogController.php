<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Cinema;
use App\Models\Movie;
use App\Models\Showtime;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Str;

class CatalogController extends Controller
{
    public function showtimes(Request $request)
    {
        $filters = $request->validate([
            'date' => ['nullable', 'date_format:Y-m-d'],
            'cinema_id' => ['nullable', 'integer', 'exists:cinemas,id'],
        ]);

        $cinemas = Cinema::query()
            ->where('status', 'active')
            ->orderBy('name')
            ->get(['id', 'name', 'address', 'city']);
        $selectedCinema = $cinemas->firstWhere('id', (int) ($filters['cinema_id'] ?? 0)) ?? $cinemas->first();
        $selectedDate = \Illuminate\Support\Carbon::parse($filters['date'] ?? today()->toDateString())->startOfDay();
        $dateOptions = collect(range(0, 6))->map(function (int $offset) use ($selectedDate) {
            $date = today()->addDays($offset);

            return [
                'date' => $date,
                'label' => $offset === 0 ? 'Hôm nay' : Showtime::WEEKDAYS[$date->isoWeekday()],
                'is_selected' => $date->isSameDay($selectedDate),
            ];
        });

        $filterShowtimes = function ($query) use ($selectedCinema, $selectedDate) {
            $query->whereIn('status', ['scheduled', 'active'])
                ->where('start_at', '>', now())
                ->whereDate('start_at', $selectedDate->toDateString())
                ->whereHas('screen.cinema', function ($cinemas) use ($selectedCinema) {
                    $cinemas->where('status', 'active');
                    if ($selectedCinema) {
                        $cinemas->whereKey($selectedCinema->id);
                    }
                });
        };

        $movies = Movie::query()
            ->whereIn('status', Movie::VISIBLE_STATUSES)
            ->whereHas('showtimes', $filterShowtimes)
            ->with(['showtimes' => function ($query) use ($filterShowtimes) {
                $filterShowtimes($query);
                $query->with('screen.cinema')->orderBy('start_at');
            }])
            ->orderBy('title')
            ->paginate(10)
            ->withQueryString();

        return view('client.catalog.showtimes', compact('movies', 'cinemas', 'selectedCinema', 'selectedDate', 'dateOptions'));
    }

    public function actors(Request $request)
    {
        $filters = $request->validate(['q' => ['nullable', 'string', 'max:100']]);

        $movies = Movie::query()
            ->whereIn('status', Movie::VISIBLE_STATUSES)
            ->whereNotNull('cast_members')
            ->get(['id', 'title', 'cast_members']);

        $actors = $movies
            ->flatMap(fn (Movie $movie) => collect($movie->cast_members)
                ->map(fn ($name) => [
                    'name' => trim((string) $name),
                    'movie_id' => $movie->id,
                    'movie_title' => $movie->title,
                ]))
            ->filter(fn ($actor) => $actor['name'] !== '')
            ->groupBy(fn ($actor) => mb_strtolower($actor['name']))
                ->map(function ($appearances) {
                    $name = $appearances->first()['name'];
                    $photo = 'images/actors/' . Str::slug($name) . '.jpg';

                    return [
                        'name' => $name,
                        'movies' => $appearances->unique('movie_id')->pluck('movie_title')->values(),
                        'photo' => is_file(public_path($photo)) ? asset($photo) : null,
                    ];
                })
            ->when(! empty($filters['q']), fn ($actors) => $actors->filter(
                fn ($actor) => str_contains(mb_strtolower($actor['name']), mb_strtolower($filters['q']))
            ))
            ->sortBy('name')
            ->values();

        $perPage = 24;
        $page = LengthAwarePaginator::resolveCurrentPage();
        $actors = new LengthAwarePaginator(
            $actors->forPage($page, $perPage)->values(),
            $actors->count(),
            $perPage,
            $page,
            ['path' => $request->url(), 'query' => $request->query()]
        );

        return view('client.catalog.actors', compact('actors'));
    }

    public function showActor(string $actor)
    {
        $actor = trim($actor);
        abort_if($actor === '' || mb_strlen($actor) > 255, 404);

        $actorKey = mb_strtolower($actor);
        $movies = Movie::query()
            ->whereIn('status', Movie::VISIBLE_STATUSES)
            ->whereNotNull('cast_members')
            ->orderByDesc('release_date')
            ->orderByDesc('id')
            ->get([
                'id',
                'title',
                'description',
                'duration_minutes',
                'genre',
                'language',
                'director',
                'cast_members',
                'release_date',
                'poster_path',
                'status',
            ])
            ->filter(fn (Movie $movie) => collect($movie->cast_members)->contains(
                fn ($name) => mb_strtolower(trim((string) $name)) === $actorKey
            ))
            ->values();

        $firstMovie = $movies->first();
        abort_if($firstMovie === null, 404);

        $actorName = collect($firstMovie->cast_members)->first(
            fn ($name) => mb_strtolower(trim((string) $name)) === $actorKey
        );
        $actorName = trim((string) $actorName);
        $photoPath = 'images/actors/' . Str::slug($actorName) . '.jpg';
        $actorPhoto = is_file(public_path($photoPath)) ? asset($photoPath) : null;

        $perPage = 12;
        $page = LengthAwarePaginator::resolveCurrentPage();
        $movies = new LengthAwarePaginator(
            $movies->forPage($page, $perPage)->values(),
            $movies->count(),
            $perPage,
            $page,
            ['path' => request()->url(), 'query' => request()->query()]
        );

        return view('client.catalog.actor-show', compact('actorName', 'actorPhoto', 'movies'));
    }
}
