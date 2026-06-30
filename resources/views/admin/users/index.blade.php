@extends('admin.layout')

@section('title', 'Users')

@section('content')
<div class="mb-6">
    <h2 class="text-3xl font-extrabold text-gray-900">Users</h2>
    <p class="text-gray-700 mt-1 font-medium">Manage registered users and their roles</p>
</div>

<div class="bg-white rounded-2xl shadow-md border-2 border-gray-300 overflow-hidden">
    @if($users->isEmpty())
        <div class="p-12 text-center">
            <svg class="w-16 h-16 mx-auto text-gray-500 mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
            </svg>
            <p class="text-gray-800 font-bold">No users found</p>
        </div>
    @else
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-200">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-extrabold text-gray-900 uppercase">ID</th>
                        <th class="px-6 py-3 text-left text-xs font-extrabold text-gray-900 uppercase">Name</th>
                        <th class="px-6 py-3 text-left text-xs font-extrabold text-gray-900 uppercase">Email</th>
                        <th class="px-6 py-3 text-left text-xs font-extrabold text-gray-900 uppercase">Role</th>
                        <th class="px-6 py-3 text-left text-xs font-extrabold text-gray-900 uppercase">Joined</th>
                        <th class="px-6 py-3 text-right text-xs font-extrabold text-gray-900 uppercase">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-300">
                    @foreach($users as $user)
                    <tr class="hover:bg-gray-100 transition-colors">
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-800 font-semibold">{{ $user->id }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 font-bold">{{ $user->name }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-800 font-semibold">{{ $user->email }}</td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            @if($user->is_admin)
                                <span class="inline-flex px-2.5 py-0.5 rounded-full text-xs font-extrabold bg-indigo-300 text-indigo-900 border border-indigo-600">Admin</span>
                            @else
                                <span class="inline-flex px-2.5 py-0.5 rounded-full text-xs font-extrabold bg-gray-300 text-gray-900 border border-gray-500">User</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-800 font-semibold">{{ $user->created_at->format('Y-m-d') }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-right text-sm space-x-2">
                            <form action="{{ route('admin.users.update', $user) }}" method="POST" class="inline-block">
                                @csrf
                                @method('PUT')
                                <input type="hidden" name="is_admin" value="{{ $user->is_admin ? 0 : 1 }}">
                                <button type="submit" class="px-3 py-1.5 rounded-lg text-xs font-bold {{ $user->is_admin ? 'bg-amber-300 text-amber-900 hover:bg-amber-400 border border-amber-600' : 'bg-emerald-300 text-emerald-900 hover:bg-emerald-400 border border-emerald-600' }} transition-colors">
                                    {{ $user->is_admin ? 'Demote' : 'Promote' }}
                                </button>
                            </form>
                            @if(!$user->is_admin)
                                <form action="{{ route('admin.users.destroy', $user) }}" method="POST" class="inline-block">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" onclick="return confirm('Are you sure?')" class="px-3 py-1.5 rounded-lg text-xs font-bold bg-red-300 text-red-900 hover:bg-red-400 transition-colors border border-red-600">Delete</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
@endsection
