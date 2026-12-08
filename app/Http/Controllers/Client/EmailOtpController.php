<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Otp;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\DB;

class EmailOtpController extends Controller
{
    // Gửi OTP đến email
    public function sendOtp()
    {
        $user = auth()->user();

        if (!$user) {
            return redirect()->route('login');
        }

        if ($user->email_verified_at) {
            return redirect()->route('profile')
                ->with('success', 'Email đã được xác thực.');
        }

        // Kiểm tra thời gian gửi gần nhất
        $latestOtp = Otp::where('user_id', $user->id)
            ->latest('id')
            ->first();

        if (
            $latestOtp &&
            $latestOtp->last_sent_at &&
            $latestOtp->last_sent_at->copy()->addSeconds(60)->isFuture()
        ) {
            return back()->with(
                'error',
                'Vui lòng đợi 60 giây trước khi gửi lại OTP.'
            );
        }

        // Tạo OTP 6 chữ số
        $otp = (string) random_int(100000, 999999);

        // Xóa OTP cũ chưa sử dụng
        Otp::where('user_id', $user->id)
            ->whereNull('used_at')
            ->delete();

        // Lưu OTP đã mã hóa
        $otpRecord = Otp::create([
            'user_id' => $user->id,
            'code_hash' => Hash::make($otp),
            'expires_at' => now()->addMinutes(5),
            'attempts' => 0,
            'last_sent_at' => now(),
        ]);

        try {
            Mail::raw(
                "Xin chào {$user->name},\n\n"
                . "Mã OTP xác thực email CineBook của bạn là: {$otp}\n\n"
                . "Mã có hiệu lực trong 5 phút. "
                . "Vui lòng không chia sẻ mã này với bất kỳ ai.",
                function ($message) use ($user) {
                    $message->to($user->email)
                        ->subject('Mã OTP xác thực email - CineBook');
                }
            );

            // Gửi thành công thì chuyển sang trang nhập OTP
            return redirect()->route('otp.page')
                ->with('success', 'Mã OTP đã được gửi đến email của bạn.');

        } catch (\Throwable $e) {

            report($e);

            $otpRecord->delete();

            return back()->with(
                'error',
                'Không thể gửi email. Vui lòng thử lại.'
            );
        }
    }

    // Kiểm tra OTP
    public function verifyOtp(Request $request)
    {
        $request->validate([
            'otp' => ['required', 'digits:6'],
        ]);

        $user = auth()->user();

        if (!$user) {
            return redirect()->route('login');
        }

        if ($user->email_verified_at) {
            return redirect()->route('profile')
                ->with('success', 'Email đã được xác thực.');
        }

        $otpRecord = Otp::where('user_id', $user->id)
            ->whereNull('used_at')
            ->latest('id')
            ->first();

        if (!$otpRecord) {
            return back()->with(
                'error',
                'Bạn chưa có mã OTP. Vui lòng gửi mã mới.'
            );
        }

        if ($otpRecord->expires_at->isPast()) {
            return back()->with(
                'error',
                'Mã OTP đã hết hạn. Vui lòng gửi mã mới.'
            );
        }

        if ($otpRecord->attempts >= 5) {
            return back()->with(
                'error',
                'Bạn đã nhập sai quá 5 lần. Vui lòng gửi mã mới.'
            );
        }

        // Kiểm tra mã OTP
        if (!Hash::check($request->otp, $otpRecord->code_hash)) {
            $otpRecord->increment('attempts');

            return back()->with(
                'error',
                'Mã OTP không chính xác.'
            );
        }

        // Xác thực email
        DB::transaction(function () use ($otpRecord, $user) {

            $otpRecord->update([
                'used_at' => now(),
            ]);

            $user->forceFill([
                'email_verified_at' => now(),
            ])->save();

        });

        return redirect()->route('profile')
            ->with('success', 'Xác thực email thành công!');
    }
}
