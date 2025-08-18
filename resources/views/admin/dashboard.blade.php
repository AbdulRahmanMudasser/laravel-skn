@extends('layouts.admin')

@section('title', 'Admin Dashboard')

@section('content')

    {{-- Grid Content --}}
    {{-- <main class="dashboard-content"> --}}

        <!-- Header Section -->


        <!-- Optional: Add more dashboard sections below -->
        <section class="mt-6">
            <h2 class="text-xl font-semibold mb-4">User List</h2>
            <ul class="bg-white shadow rounded-lg divide-y divide-gray-200 p-4">
                @foreach ($users->where('role', '!=', 'admin') as $user)
                    <li class="py-2 px-4 flex justify-between">
                        <span>{{ $user->name }}</span>
                        <span class="text-gray-500">{{ $user->email }}</span>
                    </li>
                @endforeach
            </ul>
        </section>

    {{-- </main> --}}
@endsection
