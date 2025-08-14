@extends('layout.admin')

@section('title', isset($category) ? 'Sửa thể loại' : 'Thêm thể loại mới')

@section('content')
<div class="max-w-xl mx-auto">
    <h2 class="text-xl font-bold mb-4">{{ isset($category) ? 'Sửa thể loại' : 'Thêm thể loại mới' }}</h2>
    @if(session('success'))
        <div class="bg-green-100 text-green-700 px-4 py-2 rounded mb-4">{{ session('success') }}</div>
    @endif
    <form action="{{ isset($category) ? route('admin.categories.update', $category->id) : route('admin.categories.store') }}" method="POST" class="space-y-4 bg-white p-6 rounded shadow">
        @csrf
        @if(isset($category))
            @method('PUT')
        @endif
        <div>
            <label for="name" class="block font-medium mb-1">Tên thể loại</label>
            <input type="text" name="name" id="name" class="w-full border rounded px-3 py-2" value="{{ old('name', $category->name ?? '') }}" required>
            @error('name')<div class="text-red-500 text-sm mt-1">{{ $message }}</div>@enderror
        </div>
        <div>
            <label for="description" class="block font-medium mb-1">Mô tả</label>
            <textarea name="description" id="description" class="w-full border rounded px-3 py-2">{{ old('description', $category->description ?? '') }}</textarea>
            @error('description')<div class="text-red-500 text-sm mt-1">{{ $message }}</div>@enderror
        </div>
        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">{{ isset($category) ? 'Cập nhật' : 'Thêm' }}</button>
        @if(isset($category))
            <a href="{{ route('admin.categories') }}" class="ml-2 text-gray-500 hover:underline">Hủy</a>
        @endif
    </form>
</div>
@endsection
