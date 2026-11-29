<?php

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Kiểm tra đăng nhập
        if (!$request->session()->has('id')) {
            return redirect()->route('login')
                ->with('error', 'Vui lòng đăng nhập để tiếp tục.');
        }

        // Lấy thông tin người dùng
        $user = User::find($request->session()->get('id'));

        // Kiểm tra tài khoản và quyền Admin
        if (!$user || $user->role !== 'admin') {
            abort(403, '');
        }

        return $next($request);
    }
}
