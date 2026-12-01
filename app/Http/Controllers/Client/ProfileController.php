<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\City;
use App\Models\User;
use Illuminate\Http\Request;

class ProfileController extends Controller
{
    public function profile(){
        $user = User::with('city')->findOrFail(auth()->id());
        $cities = City::orderBy('name')->get();

        return view('client.profile.index', compact('user', 'cities'));
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:100',
            'phone' => 'nullable|string|max:20|unique:users,phone,' . auth()->id(),
            'age' => 'nullable|integer|min:1|max:120',
            'preferred_language' => 'required|in:vi,en',
            'city_id' => 'nullable|exists:cities,id',
        ]);

        auth()->user()->update($data);

        return redirect()->route('profile')->with('success', 'Đã cập nhật hồ sơ.');
    }
}
