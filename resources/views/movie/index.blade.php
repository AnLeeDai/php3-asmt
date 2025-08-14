@extends('layout.admin')

@section('title', 'Danh sách phim')

@section('content')
    <div class="max-w-4xl mx-auto">
        <div class="flex justify-between items-center mb-4">
            <h2 class="text-xl font-bold">Danh sách phim</h2>
            <a href="{{ route('admin.movies.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                + Thêm phim mới
            </a>
        </div>

        @if(session('success'))
            <div class="bg-green-100 text-green-700 px-4 py-2 rounded mb-4">{{ session('success') }}</div>
        @endif

        <table class="w-full bg-white rounded shadow mb-4">
            <thead>
                <tr class="bg-blue-100">
                    <th class="py-2 px-4 text-left">Tên phim</th>
                    <th class="py-2 px-4 text-left">Ngày phát hành</th>
                    <th class="py-2 px-4 text-left">Thời lượng</th>
                    <th class="py-2 px-4 text-left">Thể loại</th>
                    <th class="py-2 px-4 text-left">Poster</th>
                    <th class="py-2 px-4 text-left">Hành động</th>
                </tr>
            </thead>
            <tbody>
                @foreach($movies as $movie)
                    <tr>
                        <td class="py-2 px-4">{{ $movie->title }}</td>
                        <td class="py-2 px-4">{{ $movie->release_date }}</td>
                        <td class="py-2 px-4">{{ $movie->duration }}</td>
                        <td class="py-2 px-4">{{ $movie->category->name ?? 'Không có' }}</td>
                        <td class="py-2 px-4">
                            @if($movie->poster_url)
                                <img src="{{ $movie->poster_url }}" alt="{{ $movie->title }}" class="h-16 rounded border">
                            @else
                                <span class="text-gray-400 italic">Không có</span>
                            @endif
                        </td>
                        <td class="py-2 px-4 flex gap-2">
                            <a href="{{ route('admin.movies.edit', $movie->id) }}"
                                class="text-yellow-600 hover:underline">Sửa</a>
                            <form action="{{ route('admin.movies.destroy', $movie->id) }}" method="POST"
                                onsubmit="return confirm('Bạn có chắc muốn xóa?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:underline">Xóa</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="mt-4">
            {{ $movies->links() }}
        </div>
    </div>
@endsection