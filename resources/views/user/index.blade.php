@extends('layout.admin')

@section('title', 'Quản lý người dùng')

@section('content')
<div class="max-w-4xl mx-auto">
    <h2 class="text-xl font-bold mb-4">Danh sách người dùng</h2>
    <table class="w-full bg-white rounded shadow mb-4">
        <thead>
            <tr class="bg-blue-100">
                <th class="py-2 px-4 text-left">Tên</th>
                <th class="py-2 px-4 text-left">Email</th>
                <th class="py-2 px-4 text-left">Quyền</th>
                <th class="py-2 px-4 text-left">Ngày tạo</th>
            </tr>
        </thead>
        <tbody>
            @foreach($users as $user)
                <tr>
                    <td class="py-2 px-4">{{ $user->name }}</td>
                    <td class="py-2 px-4">{{ $user->email }}</td>
                    <td class="py-2 px-4">{{ $user->role }}</td>
                    <td class="py-2 px-4">{{ $user->created_at->format('d/m/Y') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
    <div class="mt-4">
        {{ $users->links() }}
    </div>
</div>
@endsection
