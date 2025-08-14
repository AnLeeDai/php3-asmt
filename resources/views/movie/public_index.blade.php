@extends('layout.app')

@section('title', 'Danh sách phim')

@section('content')
    <div class="max-w-7xl mx-auto">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between mb-8 gap-4">
            <h2 class="text-3xl font-extrabold text-blue-900 tracking-tight">Khám phá phim mới nhất</h2>
            <form method="GET" action="{{ route('movies.public') }}" class="flex flex-wrap gap-2 md:gap-4 items-center">
                <input type="text" name="q" value="{{ request('q') }}" placeholder="Tìm kiếm phim..." class="border border-blue-200 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-300 focus:outline-none shadow-sm">
                <select name="category_id" class="border border-blue-200 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-300 focus:outline-none shadow-sm">
                    <option value="">Tất cả thể loại</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ (string) request('category_id') === (string) $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                    @endforeach
                </select>
                <input type="number" name="year" min="1900" max="2100" value="{{ request('year') }}" placeholder="Năm phát hành" class="border border-blue-200 rounded-lg px-3 py-2 w-32 focus:ring-2 focus:ring-blue-300 focus:outline-none shadow-sm">
                <select name="sort" class="border border-blue-200 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-300 focus:outline-none shadow-sm">
                    <option value="new" {{ request('sort', 'new') === 'new' ? 'selected' : '' }}>Mới nhất</option>
                    <option value="old" {{ request('sort') === 'old' ? 'selected' : '' }}>Cũ nhất</option>
                    <option value="az" {{ request('sort') === 'az' ? 'selected' : '' }}>Tên A → Z</option>
                    <option value="za" {{ request('sort') === 'za' ? 'selected' : '' }}>Tên Z → A</option>
                    <option value="popular" {{ request('sort') === 'popular' ? 'selected' : '' }}>Phổ biến</option>
                </select>
                <button class="bg-blue-600 text-white px-4 py-2 rounded-lg font-semibold shadow hover:bg-blue-700 transition">Lọc</button>
                @if(request()->hasAny(['q', 'category_id', 'year', 'sort']) && (request('q') || request('category_id') || request('year') || request('sort') !== 'new'))
                    <a href="{{ route('movies.public') }}" class="px-4 py-2 border rounded-lg text-gray-500 hover:text-blue-600">Xóa lọc</a>
                @endif
            </form>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-8">
            @forelse($movies as $movie)
                <div class="bg-white rounded-2xl shadow-lg p-4 flex flex-col hover:shadow-2xl transition group relative overflow-hidden">
                    <img src="{{ $movie->poster_url ?? 'https://via.placeholder.com/300x400?text=No+Image' }}" alt="Poster" class="w-full h-64 object-cover rounded-xl mb-3 group-hover:scale-105 transition">
                    <div class="flex items-center gap-2 mb-2">
                        @if($movie->category)
                            <span class="inline-block bg-blue-100 text-blue-700 text-xs px-2 py-1 rounded-full font-semibold">{{ $movie->category->name }}</span>
                        @endif
                        @if($movie->release_date)
                            <span class="inline-block bg-gray-100 text-gray-600 text-xs px-2 py-1 rounded-full">{{ $movie->release_date }}</span>
                        @endif
                    </div>
                    <div class="font-bold text-lg mb-1 truncate">{{ $movie->title }}</div>
                    <div class="flex-1 text-gray-600 text-sm mb-2 line-clamp-3">{{ $movie->description }}</div>
                    <a href="{{ route('movies.show', $movie->id) }}" class="mt-auto inline-block bg-gradient-to-r from-blue-500 to-blue-700 text-white px-4 py-2 rounded-lg font-semibold shadow hover:from-blue-600 hover:to-blue-800 transition text-center">Xem chi tiết</a>
                </div>
            @empty
                <div class="md:col-span-3 text-center text-gray-500">Không tìm thấy phim phù hợp.</div>
            @endforelse
        </div>

        <div class="mt-8 flex justify-center">
            {{ $movies->links() }}
        </div>
    </div>
@endsection