@extends('layout.auth')
@section('title', 'Đăng ký')

@section('content')
    <div class="w-full max-w-md bg-white rounded-xl shadow-lg p-8">
        <h2 class="text-2xl font-bold text-center text-indigo-700 mb-6">Đăng ký</h2>
        <form action="{{ route('register') }}" method="POST" class="space-y-6" novalidate>
            @csrf
            <div>
                <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Tên</label>
                <input type="text" name="name" id="name" required
                    class="block w-full rounded-lg border border-gray-300 px-4 py-2 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 transition"
                    placeholder="Tên">
                @error('name')
                    <span class="text-red-500 text-sm">{{ $message }}</span>
                @enderror
            </div>
            <div>
                <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                <input type="email" name="email" id="email" required
                    class="block w-full rounded-lg border border-gray-300 px-4 py-2 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 transition"
                    placeholder="Email">
                @error('email')
                    <span class="text-red-500 text-sm">{{ $message }}</span>
                @enderror
            </div>

            <div>
                <label for="password" class="block text-sm font-medium text-gray-700 mb-1">Mật khẩu</label>
                <input type="password" name="password" id="password" required
                    class="block w-full rounded-lg border border-gray-300 px-4 py-2 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 transition"
                    placeholder="Mật khẩu">
                @error('password')
                    <span class="text-red-500 text-sm">{{ $message }}</span>
                @enderror
            </div>

            <div>
                <label for="password_confirmation" class="block text-sm font-medium text-gray-700 mb-1">Xác nhận mật khẩu</label>
                <input type="password" name="password_confirmation" id="password_confirmation" required
                    class="block w-full rounded-lg border border-gray-300 px-4 py-2 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 transition"
                    placeholder="Xác nhận mật khẩu">
            </div>

            <div class="flex items-center justify-between">
                <button type="submit"
                    class="cursor-pointer w-full bg-indigo-600 hover:bg-indigo-700 text-white font-semibold py-2 rounded-lg shadow transition focus:outline-none focus:ring-2 focus:ring-indigo-400">
                    Đăng ký
                </button>
            </div>

            <div class="text-center text-sm text-gray-500 mt-4">
                Đã có tài khoản? <a href="{{ route('login') }}" class="text-indigo-600 hover:text-indigo-700">Đăng nhập</a>
            </div>
        </form>
    </div>
@endsection