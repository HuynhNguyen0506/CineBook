<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Movie;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class MovieAdminController extends Controller
{
    public function index()
    {
        $movies = Movie::latest()->paginate(15);

        return view('admin.movies.index', compact('movies'));
    }

    public function create()
    {
        $movie = new Movie();
        $availableGenres = Movie::AVAILABLE_GENRES;
        $trailerVideos = $this->trailerVideos();

        return view('admin.movies.form', compact('movie', 'availableGenres', 'trailerVideos'));
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);

        $data['slug'] = Str::slug($data['title']) . '-' . Str::random(4);

        Movie::create($data);

        return redirect()->route('admin.movies.index')
            ->with('success', 'Đã thêm phim.');
    }

    public function edit(Movie $movie)
    {
        $availableGenres = Movie::AVAILABLE_GENRES;
        $trailerVideos = $this->trailerVideos();

        return view('admin.movies.form', compact('movie', 'availableGenres', 'trailerVideos'));
    }

    public function update(Request $request, Movie $movie)
    {
        $data = $this->validated($request);

        $data['slug'] = Str::slug($data['title']) . '-' . $movie->id;

        $movie->update($data);

        return redirect()->route('admin.movies.index')
            ->with('success', 'Đã cập nhật phim.');
    }

    public function destroy(Movie $movie)
    {
        $movie->delete();

        return back()->with('success', 'Đã xóa phim.');
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'genre' => 'required|string|max:100',
            'language' => 'nullable|string|max:50',
            'director' => 'nullable|string|max:255',
            'cast_members' => 'nullable|string|max:1000',
            'duration_minutes' => 'required|integer|min:1|max:600',
            'release_date' => 'nullable|date',
            'poster_path' => 'nullable|string|max:1000',
            'trailer_url' => [
                'nullable',
                'string',
                'max:1000',
                function (string $attribute, mixed $value, \Closure $fail): void {
                    if (!is_string($value)) {
                        $fail('Trailer phải là URL http(s) hợp lệ hoặc video có trong thư mục public/videos.');
                        return;
                    }

                    $scheme = parse_url($value, PHP_URL_SCHEME);
                    $isWebUrl = filter_var($value, FILTER_VALIDATE_URL)
                        && in_array(strtolower((string) $scheme), ['http', 'https'], true);

                    if ($isWebUrl || in_array($value, $this->trailerVideos(), true)) {
                        return;
                    }

                    $fail('Trailer phải là URL http(s) hợp lệ hoặc video có trong thư mục public/videos.');
                },
            ],
            'age_rating' => 'nullable|string|max:20',
            'status' => 'required|in:showing,coming_soon,ended',
        ]);

        $data['cast_members'] = collect(explode(',', $data['cast_members'] ?? ''))
            ->map(fn (string $member) => trim($member))
            ->filter()
            ->values()
            ->all();

        return $data;
    }

    private function trailerVideos(): array
    {
        $directory = public_path('videos');
        if (!File::isDirectory($directory)) {
            return [];
        }

        return collect(File::files($directory))
            ->filter(fn ($file) => in_array(strtolower($file->getExtension()), ['mp4', 'webm', 'ogg'], true))
            ->map(fn ($file) => 'videos/' . $file->getFilename())
            ->sort()
            ->values()
            ->all();
    }
}
