<?php

namespace App\Http\Controllers;

use App\Models\Movie;
use Illuminate\Http\Request;

class MovieController extends Controller
{
    public function index(Request $r)
    {
        $q = Movie::query()->where('status', 'showing');

        if ($r->filled('q')) {
            $q->where('title', 'like', '%' . $r->q . '%');
        }

        if ($r->filled('tag')) {
            $q->whereJsonContains('tags', $r->tag);
        }

        $movies = $q->latest()
            ->paginate(12)
            ->withQueryString();

        $availableTags = Movie::AVAILABLE_TAGS;

        return view('movies.index', compact(
            'movies',
            'availableTags'
        ));
    }

    public function show(Movie $movie)
    {
        $movie->load(['showtimes' => fn($q) => $q->where('starts_at', '>', now())->with('screen.cinema')]);
        return view('movies.show', compact('movie'));
    }
}
