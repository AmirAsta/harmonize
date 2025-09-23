@extends('radio.layouts.app')

@section('title', 'داشبورد رادیو')

@section('content')
    <div class="container mx-auto p-6">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-bold text-gray-800">🎵 داشبورد رادیو</h1>

            <!-- دکمه آپلود آهنگ -->
            <a href="{{ route('radio.uploadForm') }}"
               class="px-4 py-2 btn btn-danger  rounded-lg shadow ">
                ➕ آپلود آهنگ جدید
            </a>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

            <!-- کاربران -->
            <div class="bg-white rounded-2xl shadow p-6 text-center hover:shadow-lg transition">
                <h2 class="text-lg font-semibold text-gray-700">👤 کاربران</h2>
                <p class="text-3xl font-bold text-blue-600 mt-2">{{ $usersCount }}</p>
                <a href="#" class="text-sm text-blue-500 mt-3 inline-block">مدیریت کاربران</a>
            </div>

            <!-- آهنگ‌ها -->
            <div class="bg-white rounded-2xl shadow p-6 text-center hover:shadow-lg transition">
                <h2 class="text-lg font-semibold text-gray-700">🎶 آهنگ‌ها</h2>
                <p class="text-3xl font-bold text-green-600 mt-2">{{ $songsCount }}</p>
                <a href="#" class="text-sm text-green-500 mt-3 inline-block">مدیریت آهنگ‌ها</a>
            </div>

            <!-- پلی‌لیست‌ها -->
            <div class="bg-white rounded-2xl shadow p-6 text-center hover:shadow-lg transition">
                <h2 class="text-lg font-semibold text-gray-700">📻 پلی‌لیست‌ها</h2>
                <p class="text-3xl font-bold text-purple-600 mt-2">{{ $playlistsCount }}</p>
                <a href="#" class="text-sm text-purple-500 mt-3 inline-block">مدیریت پلی‌لیست‌ها</a>
            </div>
        </div>

        <!-- بخش آخرین فعالیت‌ها -->
        <div class="bg-white rounded-2xl shadow p-6 mt-8">
            <h2 class="text-xl font-semibold text-gray-700 mb-4">📋 آخرین فعالیت‌ها</h2>
            <ul class="divide-y divide-gray-200">
                @forelse($latestSongs as $song)
                    <li class="py-3">
                        🎵 آهنگ <span class="font-bold">{{ $song->title }}</span>
                        توسط کاربر <span class="text-blue-600">{{ $song->user->name ?? 'نامشخص' }}</span>
                        آپلود شد
                    </li>
                @empty
                    <li class="py-3 text-gray-500">هیچ فعالیت جدیدی ثبت نشده است</li>
                @endforelse
            </ul>
        </div>
    </div>
@endsection
