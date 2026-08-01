@extends('layouts.admin')
@section('title', 'المستخدمين')
@section('content')

<h1 class="text-2xl font-black mb-6">المستخدمين</h1>

<form method="GET" class="mb-4">
    <input type="text" name="q" value="{{ request('q') }}" placeholder="ابحث بالاسم أو الإيميل..." class="border rounded-lg px-3 py-2 text-sm w-64">
</form>

<div class="bg-white border rounded-xl overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-gray-50 text-gray-500">
            <tr>
                <th class="text-right px-4 py-3">الاسم</th>
                <th class="px-4 py-3">الإيميل</th>
                <th class="px-4 py-3">الصلاحية</th>
                <th class="px-4 py-3"></th>
            </tr>
        </thead>
        <tbody class="divide-y">
            @foreach ($users as $user)
                <tr>
                    <td class="px-4 py-3 font-medium">{{ $user->name }}</td>
                    <td class="px-4 py-3 text-center">{{ $user->email }}</td>
                    <td class="px-4 py-3 text-center">
                        <span class="{{ $user->role == 'admin' ? 'bg-purple-100 text-purple-700' : 'bg-gray-100 text-gray-600' }} text-xs px-2 py-1 rounded-full">
                            {{ $user->role == 'admin' ? 'أدمن' : 'مستخدم' }}
                        </span>
                    </td>
                    <td class="px-4 py-3 text-center flex gap-3 justify-center">
                        @if ($user->id !== auth()->id())
                            <form method="POST" action="{{ route('admin.users.toggle-role', $user) }}">
                                @csrf @method('PATCH')
                                <button class="text-indigo-600">{{ $user->role == 'admin' ? 'إلغاء الأدمن' : 'ترقية لأدمن' }}</button>
                            </form>
                            <form method="POST" action="{{ route('admin.users.destroy', $user) }}" onsubmit="return confirm('متأكد؟')">
                                @csrf @method('DELETE')
                                <button class="text-red-500">حذف</button>
                            </form>
                        @else
                            <span class="text-gray-300">(أنت)</span>
                        @endif
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
<div class="mt-6">{{ $users->links() }}</div>
@endsection
