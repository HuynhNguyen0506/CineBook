<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Cinema;
use App\Models\Movie;
use App\Models\Showtime;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class MovieController extends Controller
{
    public function index(Request $r)
    {
        $filters = $r->validate([
            'q' => 'nullable|string|max:100',
            'genre' => 'nullable|string|max:100',
            'language' => 'nullable|string|max:100',
            'city' => 'nullable|string|max:100',
            'date' => 'nullable|date_format:Y-m-d',
            'weekday' => 'nullable|integer|between:1,7',
        ]);
        $query = Movie::query()->whereIn('status', Movie::VISIBLE_STATUSES);

        if (!empty($filters['q'])) {
            $keyword = trim($filters['q']);
            $query->where(function ($builder) use ($keyword) {
                $builder->where('title', 'like', "%{$keyword}%")
                    ->orWhere('director', 'like', "%{$keyword}%")
                    ->orWhere('cast_members', 'like', "%{$keyword}%");
            });
        }

        if (!empty($filters['genre'])) {
            $genre = trim($filters['genre']);
            $query->where(function ($genres) use ($genre) {
                $genres->where('genre', $genre)
                    ->orWhere('genre', 'like', $genre . ',%')
                    ->orWhere('genre', 'like', '%, ' . $genre)
                    ->orWhere('genre', 'like', '%, ' . $genre . ',%');
            });
        }

        if (!empty($filters['language'])) {
            $query->where('language', $filters['language']);
        }

        if (!empty($filters['city']) || !empty($filters['date']) || isset($filters['weekday'])) {
            $query->whereHas('showtimes', function ($showtimes) use ($filters) {
                $showtimes->whereIn('status', ['scheduled', 'active'])
                    ->where('start_at', '>', now());

                if (!empty($filters['city'])) {
                    $showtimes->whereHas('screen.cinema', function ($cinemas) use ($filters) {
                        $cinemas->where('city', $filters['city']);
                    });
                }

                if (!empty($filters['date'])) {
                    $showtimes->whereDate('start_at', $filters['date']);
                }

                if (isset($filters['weekday'])) {
                    $showtimes->onWeekday((int) $filters['weekday']);
                }
            });
        }

        $movies = $query->latest()
            ->paginate(12)
            ->withQueryString();

        $availableGenres = Movie::query()
            ->whereIn('status', Movie::VISIBLE_STATUSES)
            ->whereNotNull('genre')
            ->where('genre', '!=', '')
            ->pluck('genre')
            ->flatMap(fn (string $genres) => explode(',', $genres))
            ->map(fn (string $genre) => trim($genre))
            ->filter()
            ->unique()
            ->sort()
            ->values();
        $availableLanguages = Movie::whereNotNull('language')
            ->where('language', '!=', '')
            ->distinct()
            ->orderBy('language')
            ->pluck('language');
        $availableCities = Cinema::whereNotNull('city')
            ->where('city', '!=', '')
            ->distinct()
            ->orderBy('city')
            ->pluck('city');
        $weekdays = Showtime::WEEKDAYS;

        return view('client.movies.index', compact(
            'movies',
            'availableGenres',
            'availableLanguages',
            'availableCities',
            'weekdays'
        ));
    }

    public function show(Movie $movie)
    {
        $movie->load(['showtimes' => fn ($query) => $query
            ->where('start_at', '>', now())
            ->whereIn('status', ['scheduled', 'active'])
            ->orderBy('start_at')
            ->with('screen.cinema')]);
        $cinemas = $movie->showtimes
            ->map(fn ($showtime) => $showtime->screen->cinema)
            ->unique('id')
            ->values();
        $latestReview = $movie->reviews()
            ->with('user')
            ->where('status', 'approved');
        $latestReview = $latestReview->orderByDesc('created_at')->orderByDesc('id')->first();
        $averageRating = $movie->reviews()->where('status', 'approved')->avg('rating');

        return view('client.movies.show', compact('movie', 'cinemas', 'latestReview', 'averageRating'));
    }
}
