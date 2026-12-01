<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AdminAuthController extends Controller
{
    public function login(){
        return view('admin.auth.login');
    }

    public function logout(Request $request){
        Auth::logout();
        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect()->route('admin.login')
            ->with('success', 'Đăng xuất thành công!');
    }

    public function submitLogin(Request $request){
        $request->validate([
            'login' => 'required',
            'password' => 'required',
        ], [
            'login.required' => 'Vui lòng nhập tên đăng nhập.',
            'password.required' => 'Vui lòng nhập mật khẩu.',
        ]);

        $user = User::where('email', $request->login) -> orWhere('phone', $request->login) -> first();
    if ($user && Hash::check($request->password, $user->password)) {
        if ($user->role !== 'admin') {
            return redirect()->route('admin.login')
                ->with('error', 'Tài khoản không có quyền quản trị.')
                ->withInput();
        }
        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('admin.dashboard')->with('success', 'Đăng nhập thành công!');
    }

    return redirect()->route('admin.login')
        ->with('error', 'Tên đăng nhập hoặc mật khẩu không chính xác.')
        ->withInput($request->only('login'));
    }
}
