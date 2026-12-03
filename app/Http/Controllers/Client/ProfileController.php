<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\City;
use App\Models\User;
use Illuminate\Foundation\Auth\EmailVerificationRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    public function profile()
    {
        $user = User::with('city')->findOrFail(auth()->id());
        $cities = City::orderBy('name')->get();

        return view('client.profile.index', compact('user', 'cities'));
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:100',
            'phone' => 'nullable|string|max:20|unique:users,phone,' . auth()->id(),
            'email' => 'required|email|max:255|unique:users,email,' . auth()->id(),
            'age' => 'nullable|integer|min:1|max:120',
            'preferred_language' => 'required|in:vi,en',
            'city_id' => 'nullable|exists:cities,id',
        ]);

        $user = auth()->user();
        $emailChanged = $user->email !== $data['email'];

        if ($emailChanged) {
            $user->forceFill(['email_verified_at' => null])->save();
        }

        $user->update($data);

        if ($emailChanged) {
            $user->sendEmailVerificationNotification();
        }

        return redirect()->route('profile')->with(
            'success',
            $emailChanged
                ? 'Đã cập nhật hồ sơ. Vui lòng xác minh email mới qua liên kết đã gửi.'
                : 'Đã cập nhật hồ sơ.'
        );
    }

    public function updateAvatar(Request $request)
    {
        $request->validate([
            'avatar' => 'required|image|mimes:jpg,jpeg,png,webp|mimetypes:image/jpeg,image/png,image/webp|max:5120',
        ]);

        $user = auth()->user();
        $avatarPath = $request->file('avatar')->store('avatars', 'public');

        if ($avatarPath === false) {
            abort(500, 'Không thể lưu ảnh đại diện. Vui lòng thử lại.');
        }

        $oldAvatarPath = $user->avatar;
        $user->update(['avatar' => $avatarPath]);

        if ($oldAvatarPath && str_starts_with($oldAvatarPath, 'avatars/')) {
            Storage::disk('public')->delete($oldAvatarPath);
        }

        return redirect()->route('profile')->with('success', 'Đã cập nhật ảnh đại diện.');
    }

    public function sendVerification()
    {
        $user = auth()->user();

        if ($user->hasVerifiedEmail()) {
            return redirect()->route('profile')->with('success', 'Email của bạn đã được xác minh.');
        }

        $user->sendEmailVerificationNotification();

        return redirect()->route('profile')->with('success', 'Đã gửi liên kết xác minh email.');
    }

    public function verifyEmail(EmailVerificationRequest $request)
    {
        $request->fulfill();

        return redirect()->route('profile')->with('success', 'Email của bạn đã được xác minh.');
    }
}
