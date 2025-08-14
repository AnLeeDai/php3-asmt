<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') | Phim Online</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>

<body class="bg-gray-100 min-h-screen flex flex-col">
    <header class="bg-white shadow">
        <div class="container mx-auto px-4 py-4 flex justify-between items-center">
            <a href="" class="text-2xl font-bold text-blue-600 cursor-pointer">Phim Online</a>

            <nav>
                <ul class="flex space-x-6 items-center">
                    <li><a href="" class="text-gray-700 hover:text-blue-600 font-medium">Trang chủ</a></li>
                    @if(Auth::check())
                        <li class="relative group">
                            <button class="flex items-center space-x-2 focus:outline-none">
                                <img src="{{ Auth::user()->avatar ? asset(Auth::user()->avatar) : 'https://ui-avatars.com/api/?name=' . urlencode(Auth::user()->name) }}"
                                    alt="avatar" class="w-8 h-8 rounded-full object-cover border" />
                                <span class="text-gray-700 font-medium">{{ Auth::user()->name }}</span>
                                <svg class="w-4 h-4 ml-1 text-gray-500" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M19 9l-7 7-7-7" />
                                </svg>
                            </button>

                            <!-- Dropdown -->
                            <ul
                                class="absolute right-0 mt-5 w-40 bg-white border rounded shadow-lg opacity-0 scale-95 group-hover:opacity-100 group-hover:scale-100 transform transition-all duration-150 z-10">
                                <li>
                                    <form method="GET" action="{{ route('logout') }}">
                                        @csrf
                                        <button type="submit"
                                            class="block w-full text-left px-4 py-2 text-gray-700 hover:bg-gray-100">
                                            Đăng xuất
                                        </button>
                                    </form>
                                </li>
                            </ul>
                        </li>
                    @else
                        <li><a href="{{ route('login') }}" class="text-gray-700 hover:text-blue-600 font-medium">Đăng
                                nhập</a></li>
                    @endif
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