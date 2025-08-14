<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>



<body class="bg-gradient-to-br from-blue-50 to-blue-100 min-h-screen flex flex-col">
    <div class="flex flex-1 min-h-screen">
        <!-- Sidebar -->
        <aside
            class="w-72 bg-white/80 backdrop-blur-md border-r border-blue-100 flex flex-col justify-between py-8 px-6 min-h-screen">
            <div>
                <div class="flex items-center mb-10">
                    <span
                        class="w-8 h-8 bg-blue-600 rounded-lg mr-3 flex items-center justify-center text-white font-bold text-xl">★</span>
                    <span class="font-bold text-xl text-blue-900">Phim Online</span>
                </div>
                <nav>
                    <ul class="space-y-2">
                        <li>
                            <a href="{{ route('admin.categories') }}"
                                class="flex items-center gap-3 px-4 py-2 rounded-lg text-blue-700 hover:bg-blue-50">
                                <span class="material-icons">category</span> Quản lý thể loại
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('admin.movies') }}"
                                class="flex items-center gap-3 px-4 py-2 rounded-lg text-blue-700 hover:bg-blue-50">
                                <span class="material-icons">movie</span> Quản lý phim
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('admin.users') }}"
                                class="flex items-center gap-3 px-4 py-2 rounded-lg text-blue-700 hover:bg-blue-50">
                                <span class="material-icons">group</span> Quản lý người dùng
                            </a>
                        </li>
                    </ul>
                </nav>
            </div>
            <div class="flex items-center gap-3 mt-auto w-full justify-between">
                <div class="flex items-center gap-3">
                    <img src="{{ Auth::user()->avatar ?? 'https://ui-avatars.com/api/?name=' . urlencode(Auth::user()->name) }}"
                        class="w-12 h-12 rounded-full object-cover border" alt="avatar">
                    <div class="flex flex-col justify-center">
                        <div class="font-semibold text-blue-900 leading-tight">{{ Auth::user()->name ?? 'Admin' }}</div>
                        <div class="text-xs text-blue-400 leading-tight">admin@example.com</div>
                    </div>
                </div>

                <form method="POST" action="{{ route('logout') }}" class="ml-2">
                    @csrf
                    <button type="submit"
                        class="flex items-center gap-1 text-blue-500 hover:text-blue-700 font-medium cursor-pointer">
                        <span class="material-icons">logout</span>
                    </button>
                </form>
            </div>
        </aside>

        <!-- Main content -->
        <div class="flex-1 flex flex-col">
            <!-- Header -->
            <header class="flex items-center justify-between px-10 py-6 bg-transparent">
                <div>
                    <h1 class="text-2xl font-bold text-blue-900">@yield('title', 'Home')</h1>
                </div>

                <div class="flex items-center gap-6">
                    <div class="flex items-center gap-2 bg-white px-4 py-2 rounded-lg shadow">
                        <span class="text-blue-700 font-bold">
                            {{ \App\Models\Movie::count() }}
                        </span>
                        <span class="text-xs text-blue-400">Movies</span>
                    </div>

                </div>
            </header>

            <main class="flex-1 px-10 pb-10">
                @yield('content')
            </main>
        </div>
    </div>
    <!-- Google Material Icons -->
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
</body>

</html>