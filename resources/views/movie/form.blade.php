@extends('layout.admin')

@section('title', isset($movie) ? 'Sửa phim' : 'Thêm phim mới')

@section('content')
    <div class="max-w-2xl mx-auto">
        @if(session('success'))
            <div class="bg-green-100 text-green-700 px-4 py-2 rounded mb-4">{{ session('success') }}</div>
        @endif

        <form action="{{ isset($movie) ? route('admin.movies.update', $movie->id) : route('admin.movies.store') }}"
            method="POST" enctype="multipart/form-data" class="space-y-4 bg-white p-6 rounded shadow">
            @csrf
            @if(isset($movie))
                @method('PUT')
            @endif

            <div>
                <label for="category_id" class="block font-medium mb-1">Danh mục</label>
                <select name="category_id" id="category_id" class="w-full border rounded px-3 py-2">
                    <option value="">-- Chọn danh mục --</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ (string) old('category_id', $movie->category_id ?? '') === (string) $cat->id ? 'selected' : '' }}>
                            {{ $cat->name }}
                        </option>
                    @endforeach
                </select>
                @error('category_id')<div class="text-red-500 text-sm mt-1">{{ $message }}</div>@enderror
            </div>

            <div>
                <label for="title" class="block font-medium mb-1">Tên phim</label>
                <input type="text" name="title" id="title" class="w-full border rounded px-3 py-2"
                    value="{{ old('title', $movie->title ?? '') }}" required>
                @error('title')<div class="text-red-500 text-sm mt-1">{{ $message }}</div>@enderror
            </div>

            <div>
                <label for="description" class="block font-medium mb-1">Mô tả</label>
                <textarea name="description" id="description"
                    class="w-full border rounded px-3 py-2">{{ old('description', $movie->description ?? '') }}</textarea>
                @error('description')<div class="text-red-500 text-sm mt-1">{{ $message }}</div>@enderror
            </div>

            <div>
                <label for="release_date" class="block font-medium mb-1">Ngày phát hành</label>
                <input type="date" name="release_date" id="release_date" class="w-full border rounded px-3 py-2"
                    value="{{ old('release_date', isset($movie->release_date) ? \Illuminate\Support\Carbon::parse($movie->release_date)->format('Y-m-d') : '') }}">
                @error('release_date')<div class="text-red-500 text-sm mt-1">{{ $message }}</div>@enderror
            </div>

            <div>
                <label for="duration" class="block font-medium mb-1">Thời lượng (phút)</label>
                <input type="number" name="duration" id="duration" class="w-full border rounded px-3 py-2"
                    value="{{ old('duration', $movie->duration ?? '') }}">
                @error('duration')<div class="text-red-500 text-sm mt-1">{{ $message }}</div>@enderror
            </div>

            <div>
                <label for="poster" class="block font-medium mb-1">Poster (tải từ máy)</label>
                <input type="file" name="poster" id="poster" class="w-full border rounded px-3 py-2" accept="image/*">
                @error('poster')<div class="text-red-500 text-sm mt-1">{{ $message }}</div>@enderror

                @if(!empty($movie?->poster_url))
                    <div class="mt-2">
                        <img src="{{ $movie->poster_url }}" alt="Poster hiện tại" class="h-28 rounded border">
                    </div>
                @endif
            </div>

            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                {{ isset($movie) ? 'Cập nhật' : 'Thêm' }}
            </button>

            @if(isset($movie))
                <a href="{{ route('admin.movies') }}" class="ml-2 text-gray-500 hover:underline">Hủy</a>
            @endif
        </form>
    </div>
@endsection