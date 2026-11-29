<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\City;
use App\Models\User;
use Illuminate\Http\Request;

class ProfileController extends Controller
{
    public function profile(){
        $user = User::with('city')->findOrFail(session('id'));
        $cities = City::all();

        return view('client.profile.index', compact('user', 'cities'));
    }
}
