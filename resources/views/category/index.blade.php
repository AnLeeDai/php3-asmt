@extends('layout.admin')

@section('title', 'Quản lý thể loại')

@section('content')
<div class="max-w-xl mx-auto">

    @if(session('success'))
        <div class="bg-green-100 text-green-700 px-4 py-2 rounded mb-4">{{ session('success') }}</div>
    @endif

    @if(isset($category))
        <h2 class="text-xl font-bold mb-4">Sửa thể loại</h2>
        <form action="{{ route('admin.categories.update', $category->id) }}" method="POST" class="space-y-4 bg-white p-6 rounded shadow">
            @csrf
            @method('PUT')
            <div>
                <label for="name" class="block font-medium mb-1">Tên thể loại</label>
                <input type="text" name="name" id="name" class="w-full border rounded px-3 py-2" value="{{ old('name', $category->name) }}" required>
                @error('name')<div class="text-red-500 text-sm mt-1">{{ $message }}</div>@enderror
            </div>
            <div>
                <label for="description" class="block font-medium mb-1">Mô tả</label>
                <textarea name="description" id="description" class="w-full border rounded px-3 py-2">{{ old('description', $category->description) }}</textarea>
                @error('description')<div class="text-red-500 text-sm mt-1">{{ $message }}</div>@enderror
            </div>
            <button type="submit" class="bg-yellow-500 text-white px-4 py-2 rounded hover:bg-yellow-600">Cập nhật</button>
            <a href="{{ route('admin.categories') }}" class="ml-2 text-gray-500 hover:underline">Hủy</a>
        </form>
    @else
        <h2 class="text-xl font-bold mb-4">Thêm thể loại mới</h2>
        <form action="{{ route('admin.categories.store') }}" method="POST" class="space-y-4 bg-white p-6 rounded shadow">
            @csrf
            <div>
                <label for="name" class="block font-medium mb-1">Tên thể loại</label>
                <input type="text" name="name" id="name" class="w-full border rounded px-3 py-2" value="{{ old('name') }}" required>
                @error('name')<div class="text-red-500 text-sm mt-1">{{ $message }}</div>@enderror
            </div>
            <div>
                <label for="description" class="block font-medium mb-1">Mô tả</label>
                <textarea name="description" id="description" class="w-full border rounded px-3 py-2">{{ old('description') }}</textarea>
                @error('description')<div class="text-red-500 text-sm mt-1">{{ $message }}</div>@enderror
            </div>
            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Thêm</button>
        </form>
    @endif

    <h2 class="text-xl font-bold mt-10 mb-4">Danh sách thể loại</h2>
    <table class="w-full bg-white rounded shadow">
        <thead>
            <tr class="bg-blue-100">
                <th class="py-2 px-4 text-left">Tên</th>
                <th class="py-2 px-4 text-left">Mô tả</th>
                <th class="py-2 px-4 text-left">Hành động</th>
            </tr>
        </thead>
        <tbody>
            @foreach($categories as $item)
                <tr>
                    <td class="py-2 px-4">{{ $item->name }}</td>
                    <td class="py-2 px-4">{{ $item->description }}</td>
                    <td class="py-2 px-4 flex gap-2">
                        <a href="{{ route('admin.categories.edit', $item->id) }}" class="text-yellow-600 hover:underline">Sửa</a>
                        <form action="{{ route('admin.categories.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Bạn có chắc muốn xóa?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-600 hover:underline">Xóa</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
