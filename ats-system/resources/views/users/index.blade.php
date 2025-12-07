@extends('layout.admin')

@section('content')
    <div class="bg-gray-100 min-h-screen py-8">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center mb-6">
                <h1 class="text-3xl font-bold text-gray-800">Users</h1>
                <a href="{{ route('users.create') }}" class="inline-block bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-4 rounded-lg shadow-md transition-colors duration-300">
                    Add User
                </a>
            </div>

            <div class="bg-white shadow-md rounded-lg overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="min-w-full leading-normal">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-5 py-3 border-b-2 border-gray-200 text-gray-800 text-center text-sm uppercase font-semibold">
                                    Name
                                </th>
                                <th class="px-5 py-3 border-b-2 border-gray-200 text-gray-800 text-center text-sm uppercase font-semibold">
                                    Email
                                </th>
                                <th class="px-5 py-3 border-b-2 border-gray-200 text-gray-800 text-center text-sm uppercase font-semibold">
                                    Role
                                </th>
                                <th class="px-5 py-3 border-b-2 border-gray-200 text-gray-800 text-center text-sm uppercase font-semibold">
                                    Actions
                                </th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @forelse($users as $user)
                                <tr class="hover:bg-gray-50 transition-colors duration-150">
                                    <td class="px-5 py-4 whitespace-nowrap text-sm text-gray-900 text-center">
                                        {{ $user->name }}
                                    </td>
                                    <td class="px-5 py-4 whitespace-nowrap text-sm text-gray-900 text-center">
                                        {{ $user->email }}
                                    </td>
                                    <td class="px-5 py-4 whitespace-nowrap text-sm text-gray-900 text-center">
                                        @forelse($user->roles as $role)
                                            <span class="bg-blue-200 text-blue-800 px-2 py-1 rounded-full text-xs font-semibold">
                                                {{ $role->name }}
                                            </span>
                                        @empty
                                            <span class="bg-gray-200 text-gray-600 px-2 py-1 rounded-full text-xs font-semibold">N/A</span>
                                        @endforelse
                                    </td>
                                    <td class="px-5 py-4 whitespace-nowrap text-sm font-medium text-center">
                                        <div class="flex justify-center space-x-2">
                                            <a href="#" class="text-indigo-600 hover:text-indigo-900 transition-colors duration-150">Edit</a>
                                            <a href="#" class="text-red-600 hover:text-red-900 transition-colors duration-150">Delete</a>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-5 py-4 text-center text-gray-500 text-sm">No users found.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
