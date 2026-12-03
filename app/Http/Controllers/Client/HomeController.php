<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Cinema;
use App\Models\City;
use App\Models\Movie;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class HomeController extends Controller
{
    public function home(Request $request)
    {
        $requestedCityId = $request->exists('city_id')
            ? $request->input('city_id')
            : $request->user()?->city_id;

        $filters = $request->validate([
            'city_id' => ['sometimes', 'nullable', 'integer', 'exists:cities,id'],
            'cinema_id' => [
                'sometimes',
                'nullable',
                'integer',
                Rule::exists('cinemas', 'id')->where(function ($query) use ($requestedCityId) {
                    if ($requestedCityId) {
                        $query->where('city_id', $requestedCityId);
                    }
                }),
            ],
        ]);

        $cityId = array_key_exists('city_id', $filters)
            ? ($filters['city_id'] !== null ? (int) $filters['city_id'] : null)
            : $request->user()?->city_id;
        $cinemaId = isset($filters['cinema_id']) ? (int) $filters['cinema_id'] : null;

        $latestMovies = $this->filterMoviesByLocation(
            Movie::query()->whereIn('status', Movie::VISIBLE_STATUSES),
            $cityId,
            $cinemaId
        )
            ->orderByDesc('release_date')
            ->orderByDesc('id')
            ->limit(4)
            ->get();

        $currentlyShowingMovies = $this->filterMoviesByLocation(
            Movie::query()->whereIn('status', Movie::CURRENT_STATUSES),
            $cityId,
            $cinemaId
        )
            ->orderByDesc('release_date')
            ->orderByDesc('id')
            ->limit(4)
            ->get();

        $romanceMovies = $this->filterMoviesByLocation(
            $this->moviesByGenre('Tình cảm'),
            $cityId,
            $cinemaId
        )
            ->orderByDesc('release_date')
            ->orderByDesc('id')
            ->limit(4)
            ->get();

        $dramaMovies = $this->filterMoviesByLocation(
            $this->moviesByGenre('Chính kịch'),
            $cityId,
            $cinemaId
        )
            ->orderByDesc('release_date')
            ->orderByDesc('id')
            ->limit(4)
            ->get();

        $cities = City::query()
            ->orderBy('name')
            ->get();
        $cinemas = Cinema::query()
            ->where('status', 'active')
            ->orderBy('name')
            ->get(['id', 'name', 'city_id']);

        return view('client.home.index', compact(
            'latestMovies',
            'currentlyShowingMovies',
            'romanceMovies',
            'dramaMovies',
            'cities',
            'cinemas',
            'cityId',
            'cinemaId'
        ));
    }

    private function filterMoviesByLocation(Builder $movies, ?int $cityId, ?int $cinemaId): Builder
    {
        if ($cityId !== null || $cinemaId !== null) {
            $movies->whereHas('showtimes', fn (Builder $showtimes) => $this->filterShowtimesByLocation(
                $showtimes,
                $cityId,
                $cinemaId
            ));
        }

        return $movies
            ->withAvg(['reviews as approved_reviews_avg_rating' => fn (Builder $reviews) => $reviews
                ->where('status', 'approved')], 'rating')
            ->with([
                'showtimes' => function (Relation $showtimes) use ($cityId, $cinemaId) {
                    $this->filterShowtimesByLocation($showtimes, $cityId, $cinemaId)
                        ->orderBy('start_at')
                        ->limit(1)
                        ->with('screen.cinema');
                },
            ]);
    }

    private function filterShowtimesByLocation(Builder|Relation $showtimes, ?int $cityId, ?int $cinemaId): Builder|Relation
    {
        return $showtimes
            ->whereIn('status', ['scheduled', 'active'])
            ->where('start_at', '>', now())
            ->whereHas('screen.cinema', function (Builder $cinemas) use ($cityId, $cinemaId) {
                $cinemas->where('status', 'active');
                if ($cityId !== null) {
                    $cinemas->where('city_id', $cityId);
                }
                if ($cinemaId !== null) {
                    $cinemas->whereKey($cinemaId);
                }
            });
    }

    private function moviesByGenre(string $genre): Builder
    {
        return Movie::query()
            ->whereIn('status', Movie::VISIBLE_STATUSES)
            ->where(function (Builder $query) use ($genre) {
                $query->where('genre', $genre)
                    ->orWhere('genre', 'like', $genre . ',%')
                    ->orWhere('genre', 'like', '%, ' . $genre)
                    ->orWhere('genre', 'like', '%, ' . $genre . ',%');
            });
    }
}
