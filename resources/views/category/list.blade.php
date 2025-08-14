@extends('layout.admin')

@section('title', 'Danh sách thể loại')

@section('content')
    <div class="max-w-xl mx-auto">
        <div class="flex justify-between items-center mb-4">
            <h2 class="text-xl font-bold">Danh sách thể loại</h2>
            <a href="{{ route('admin.categories.create') }}"
                class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">+ Thêm mới thể loại</a>
        </div>
        @if(session('success'))
            <div class="bg-green-100 text-green-700 px-4 py-2 rounded mb-4">{{ session('success') }}</div>
        @endif
        <table class="w-full bg-white rounded shadow mb-4">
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
                            <a href="{{ route('admin.categories.edit', $item->id) }}"
                                class="text-yellow-600 hover:underline">Sửa</a>
                            <form action="{{ route('admin.categories.destroy', $item->id) }}" method="POST"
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
            {!! $categories->links() !!}
        </div>
    </div>
@endsection