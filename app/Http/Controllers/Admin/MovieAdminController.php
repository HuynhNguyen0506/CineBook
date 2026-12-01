<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Movie;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use App\Http\Controllers\Admin\ShowtimeAdminController;

class MovieAdminController extends Controller
{
    public function index()
    {
        $movies = Movie::latest()->paginate(15);

        return view('admin.movies.index', compact('movies'));
    }

    public function create()
    {
        $movie = new Movie;
        $availableTags = Movie::AVAILABLE_TAGS;

        return view('admin.movies.form', compact(
            'movie',
            'availableTags'
        ));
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
        $availableTags = Movie::AVAILABLE_TAGS;

        return view('admin.movies.form', compact(
            'movie',
            'availableTags'
        ));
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

    private function validated($request)
    {
        $data = $request->validate([
            'title' => 'required|max:255',
            'description' => 'nullable|string',
            'genre' => 'required|max:100',
            'duration' => 'required|integer|min:1',
            'release_date' => 'nullable|date',
            'poster' => 'nullable|url|max:1000',
            'trailer_url' => 'nullable|url|max:1000',
            'status' => 'required|in:showing,coming',

            'tags' => 'nullable|array',
            'tags.*' => [
                'string',
                Rule::in(Movie::AVAILABLE_TAGS)
            ]
        ]);

        $data['tags'] = $request->input('tags', []);

        return $data;
    }
}