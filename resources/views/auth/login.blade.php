@extends('layout.auth')
@section('title', 'Đăng nhập')


@section('content')
    <div class="w-full max-w-md bg-white rounded-xl shadow-lg p-8">
        <h2 class="text-2xl font-bold text-center text-indigo-700 mb-6">Đăng nhập</h2>
        <form action="{{ route('login') }}" method="POST" class="space-y-6" novalidate>
            @csrf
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
                <label for="password" class="block text-sm font-medium text-gray-700 mb-1">Password</label>
                <input type="password" name="password" id="password" required
                    class="block w-full rounded-lg border border-gray-300 px-4 py-2 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 transition"
                    placeholder="Password">
                @error('password')
                    <span class="text-red-500 text-sm">{{ $message }}</span>
                @enderror
            </div>

            <div class="flex items-center justify-between">
                <button type="submit"
                    class="cursor-pointer w-full bg-indigo-600 hover:bg-indigo-700 text-white font-semibold py-2 rounded-lg shadow transition focus:outline-none focus:ring-2 focus:ring-indigo-400">
                    Đăng nhập
                </button>
            </div>

            <div class="text-center text-sm text-gray-500 mt-4">
                Chưa có tài khoản? <a href="{{ route('register') }}" class="text-indigo-600 hover:text-indigo-700">Đăng ký
                    ngay</a>
            </div>
        </form>
    </div>
@endsection