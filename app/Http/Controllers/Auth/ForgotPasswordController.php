<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\TaiKhoan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

class ForgotPasswordController extends Controller
{
    public function showLinkRequestForm()
    {
        return view('auth.forgot-password');
    }

    public function sendResetLinkEmail(Request $request)
    {
        $request->validate(['email' => 'required|email']);

        $user = TaiKhoan::where('Email', $request->email)->first();

        if (!$user) {
            return back()->withErrors(['email' => 'Email không tồn tại trong hệ thống.']);
        }

        // Tạo token reset
        $token = Str::random(60);
        
        // Lưu token vào database
        DB::table('password_reset_tokens')->updateOrInsert(
            ['email' => $request->email],
            [
                'token' => Hash::make($token),
                'created_at' => now()
            ]
        );

        // Gửi email reset (trong thực tế cần cấu hình email)
        // Mail::send('emails.password-reset', ['token' => $token, 'email' => $request->email], function($message) use ($request) {
        //     $message->to($request->email);
        //     $message->subject('Đặt lại mật khẩu');
        // });

        // Tạm thời redirect với token (trong môi trường production nên gửi email)
        return redirect()->route('password.reset', ['token' => $token, 'email' => $request->email])
            ->with('success', 'Liên kết đặt lại mật khẩu đã được gửi!');
    }

    public function showResetForm(Request $request, $token = null)
    {
        return view('auth.reset-password')->with(
            ['token' => $token, 'email' => $request->email]
        );
    }

    public function reset(Request $request)
    {
        $request->validate([
            'token' => 'required',
            'email' => 'required|email',
            'password' => 'required|min:6|confirmed',
        ]);

        // Kiểm tra token
        $resetRecord = DB::table('password_reset_tokens')
            ->where('email', $request->email)
            ->first();

        if (!$resetRecord || !Hash::check($request->token, $resetRecord->token)) {
            return back()->withErrors(['email' => 'Token không hợp lệ.']);
        }

        // Cập nhật mật khẩu
        $user = TaiKhoan::where('Email', $request->email)->first();
        $user->update([
            'MatKhau' => Hash::make($request->password)
        ]);

        // Xóa token
        DB::table('password_reset_tokens')->where('email', $request->email)->delete();

        return redirect()->route('login')
            ->with('success', 'Mật khẩu đã được đặt lại thành công!');
    }
}