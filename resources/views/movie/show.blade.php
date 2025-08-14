@extends('layout.user')

@section('title', $movie->title)

@section('content')
    <div class="max-w-4xl mx-auto">
        <a href="{{ route('movies.public') }}" class="inline-block bg-blue-100 text-blue-700 px-4 py-2 rounded-lg hover:bg-blue-200 font-semibold mb-4">&larr; Quay lại danh sách</a>
        <div class="bg-white rounded-2xl shadow-lg p-8 flex flex-col md:flex-row gap-8 mt-3">
            <img src="{{ $movie->poster_url ?? 'https://via.placeholder.com/300x400?text=No+Image' }}" alt="Poster" class="w-72 h-96 object-cover rounded-xl mb-4 md:mb-0 shadow">
            <div class="flex-1 flex flex-col gap-2">
                <h2 class="text-3xl font-extrabold text-blue-900 mb-2">{{ $movie->title }}</h2>
                <div class="flex gap-2 mb-2">
                    @if($movie->category)
                        <span class="inline-block bg-blue-100 text-blue-700 text-xs px-2 py-1 rounded-full font-semibold">{{ $movie->category->name }}</span>
                    @endif
                    @if($movie->release_date)
                        <span class="inline-block bg-gray-100 text-gray-600 text-xs px-2 py-1 rounded-full">{{ $movie->release_date }}</span>
                    @endif
                </div>
                <div class="text-gray-500 mb-2">Thời lượng: {{ $movie->duration }} phút</div>
                <div class="mb-4 text-gray-700 leading-relaxed">{{ $movie->description }}</div>
            </div>
        </div>
    </div>
@endsection