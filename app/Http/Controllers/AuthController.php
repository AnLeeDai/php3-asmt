<?php

namespace App\Http\Controllers;

use App\Models\User;

class AuthController extends Controller
{
    public function loginView()
    {
        return view('auth.login');
    }

    public function registerView()
    {
        return view('auth.register');
    }

    public function login()
    {
        $data = request()->validate(
            [
                'email' => 'required|email',
                'password' => 'required|string|min:6',
            ],
            [
                'email.required' => 'Email là bắt buộc.',
                'email.email' => 'Email không hợp lệ.',
                'password.required' => 'Mật khẩu là bắt buộc.',
                'password.min' => 'Mật khẩu phải có ít nhất 6 ký tự.',
            ]
        );

        // Xử lý đăng nhập
        $user = User::where('email', $data['email'])->first();

        if ($user && password_verify($data['password'], $user->password)) {
            // Đăng nhập thành công
            auth()->login($user);

            if ($user->role === 'admin') {
                return redirect()->route('admin.dashboard');
            }

            return redirect()->route('movies.public');
        }

        return back()->withErrors([
            'email' => 'Thông tin đăng nhập không chính xác.',
        ]);
    }

    public function register()
    {
        $data = request()->validate(
            [
                'name' => 'required|string|max:255',
                'email' => 'required|email|unique:users,email',
                'password' => 'required|string|min:6|confirmed',
            ],
            [
                'name.required' => 'Tên là bắt buộc.',
                'email.required' => 'Email là bắt buộc.',
                'email.email' => 'Email không hợp lệ.',
                'email.unique' => 'Email đã được sử dụng.',
                'password.required' => 'Mật khẩu là bắt buộc.',
                'password.min' => 'Mật khẩu phải có ít nhất 6 ký tự.',
                'password.confirmed' => 'Mật khẩu xác nhận không khớp.',
            ]
        );

        $data['password'] = bcrypt($data['password']);
        $data['role'] = 'user';
        $data['avatar'] = 'https://avatar.iran.liara.run/public';

        $user = User::create($data);

        if (!$user) {
            return back()->withErrors(['error' => 'Đăng ký không thành công. Vui lòng thử lại.']);
        }

        return redirect()->route('login')->with('success', 'Đăng ký thành công! Chào mừng bạn đến với hệ thống.');
    }

    public function logout()
    {
        auth()->logout();
        return redirect()->route('movies.public')->with('success', 'Bạn đã đăng xuất thành công.');
    }
}
