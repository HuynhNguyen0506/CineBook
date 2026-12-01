<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Movie;
use Illuminate\Http\Request;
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

        return view('admin.movies.form', compact('movie', 'availableGenres'));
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

        return view('admin.movies.form', compact('movie', 'availableGenres'));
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
            'trailer_url' => 'nullable|url|max:1000',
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
}