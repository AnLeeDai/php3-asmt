<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Phim Online')</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="bg-gradient-to-br from-blue-50 to-blue-100 min-h-screen flex flex-col">
    <header class="bg-white shadow mb-8">
        <div class="container mx-auto px-4 py-4 flex justify-between items-center">
            <a href="{{ route('movies.public') }}" class="text-2xl font-bold text-blue-600 cursor-pointer">Phim Online</a>
            <nav>
                <ul class="flex space-x-6">
                    <li><a href="{{ route('movies.public') }}" class="text-gray-700 hover:text-blue-600 font-medium">Trang chủ</a></li>
                    @auth
                        <li><span class="text-gray-700 font-medium">{{ Auth::user()->name }}</span></li>
                        <li>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="text-gray-700 hover:text-blue-600 font-medium">Đăng xuất</button>
                            </form>
                        </li>
                    @else
                        <li><a href="{{ route('login') }}" class="text-gray-700 hover:text-blue-600 font-medium">Đăng nhập</a></li>
                        <li><a href="{{ route('register') }}" class="text-gray-700 hover:text-blue-600 font-medium">Đăng ký</a></li>
                    @endauth
                </ul>
            </nav>
        </div>
    </header>
    <main class="flex-1 container mx-auto px-4 py-8">
        @yield('content')
    </main>
    <footer class="bg-white shadow mt-8">
        <div class="container mx-auto px-4 py-4 text-center text-gray-500">
            &copy; {{ date('Y') }} Phim Online
        </div>
    </footer>
</body>
</html>
