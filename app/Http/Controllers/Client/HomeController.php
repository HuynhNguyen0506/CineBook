<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Movie;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function home()
    {
        $latestMovies = Movie::query()
            ->whereIn('status', Movie::VISIBLE_STATUSES)
            ->with(['showtimes' => fn ($query) => $query
                ->whereIn('status', ['scheduled', 'active'])
                ->where('start_at', '>', now())
                ->orderBy('start_at')])
            ->orderByDesc('release_date')
            ->orderByDesc('id')
            ->limit(4)
            ->get();

        return view('client.home.index', compact('latestMovies'));
    }
}
