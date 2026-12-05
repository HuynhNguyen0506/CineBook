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
    public function trailer(Request $request, string $filename): Response
    {
        abort_unless(preg_match('/\A[^\/\\\\]+\.(?:mp4|webm|ogg)\z/i', $filename) === 1, 404);

        $path = public_path('videos/' . $filename);
        abort_unless(is_file($path), 404);

        $fileSize = filesize($path);
        if ($fileSize === false) {
            throw new \RuntimeException('Unable to determine the trailer file size.');
        }

        $start = 0;
        $end = $fileSize - 1;
        $status = Response::HTTP_OK;
        $range = $request->header('Range');

        if ($range !== null) {
            if (!is_string($range) || preg_match('/\Abytes=(\d*)-(\d*)\z/i', $range, $matches) !== 1) {
                return response('', Response::HTTP_REQUESTED_RANGE_NOT_SATISFIABLE, [
                    'Accept-Ranges' => 'bytes',
                    'Content-Range' => 'bytes */' . $fileSize,
                ]);
            }

            if ($matches[1] === '' && $matches[2] === '') {
                return response('', Response::HTTP_REQUESTED_RANGE_NOT_SATISFIABLE, [
                    'Accept-Ranges' => 'bytes',
                    'Content-Range' => 'bytes */' . $fileSize,
                ]);
            }

            if ($matches[1] === '') {
                $suffixLength = (int) $matches[2];
                if ($suffixLength === 0) {
                    return response('', Response::HTTP_REQUESTED_RANGE_NOT_SATISFIABLE, [
                        'Accept-Ranges' => 'bytes',
                        'Content-Range' => 'bytes */' . $fileSize,
                    ]);
                }

                $start = max(0, $fileSize - $suffixLength);
            } else {
                $start = (int) $matches[1];
                $end = $matches[2] === '' ? $fileSize - 1 : (int) $matches[2];
            }

            if ($start >= $fileSize || $start > $end) {
                return response('', Response::HTTP_REQUESTED_RANGE_NOT_SATISFIABLE, [
                    'Accept-Ranges' => 'bytes',
                    'Content-Range' => 'bytes */' . $fileSize,
                ]);
            }

            $end = min($end, $fileSize - 1);
            $status = Response::HTTP_PARTIAL_CONTENT;
        }

        $contentLength = $end - $start + 1;
        $mimeType = match (strtolower(pathinfo($filename, PATHINFO_EXTENSION))) {
            'webm' => 'video/webm',
            'ogg' => 'video/ogg',
            default => 'video/mp4',
        };
        $headers = [
            'Accept-Ranges' => 'bytes',
            'Content-Length' => (string) $contentLength,
            'Content-Type' => $mimeType,
        ];

        if ($status === Response::HTTP_PARTIAL_CONTENT) {
            $headers['Content-Range'] = "bytes {$start}-{$end}/{$fileSize}";
        }

        return response()->stream(function () use ($path, $start, $contentLength): void {
            $stream = fopen($path, 'rb');
            if ($stream === false) {
                throw new \RuntimeException('Unable to open the trailer for streaming.');
            }

            try {
                if (fseek($stream, $start) !== 0) {
                    throw new \RuntimeException('Unable to seek to the requested trailer byte range.');
                }

                $remaining = $contentLength;
                while ($remaining > 0 && !connection_aborted()) {
                    $chunk = fread($stream, min(8192, $remaining));
                    if ($chunk === false) {
                        throw new \RuntimeException('Unable to read the trailer while streaming.');
                    }
                    if ($chunk === '') {
                        throw new \RuntimeException('The trailer ended before the requested byte range.');
                    }

                    echo $chunk;
                    $remaining -= strlen($chunk);
                }
            } finally {
                fclose($stream);
            }
        }, $status, $headers);
    }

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
