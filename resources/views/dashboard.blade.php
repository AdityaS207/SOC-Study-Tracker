@extends('layouts.app')

@section('title', 'SOC Analyst dashboard')

@section('content')

<div x-data="tracker()" x-init="init()" class="space-y-6">

    <!-- HEADER -->
    <header class="flex flex-wrap items-center justify-between gap-3">
        <div>
            <h1 class="text-2xl font-bold">
                SOC Analyst dashboard
            </h1>

            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                28 Hari · 4 Minggu · SOC Analyst Learning Roadmap
            </p>
        </div>

        <div class="flex items-center gap-2">
        <button
            type="button"
            x-data="{ dark: document.documentElement.classList.contains('dark') }"
            @click="dark = !dark; document.documentElement.classList.toggle('dark', dark); localStorage.setItem('theme', dark ? 'dark' : 'light')"
            class="rounded-lg border border-gray-300 dark:border-gray-600 px-3 py-1 text-sm dark:text-gray-200"
            x-text="dark ? '☀️ Light' : '🌙 Dark'">
        </button>

        <span class="rounded-full bg-blue-100 dark:bg-blue-900/40 px-3 py-1 text-sm font-medium text-blue-700 dark:text-blue-300">
            Learning Progress
        </span>
        </div>
    </header>

    @include('dashboard.home')

    @include('dashboard.week')

    @include('dashboard.day')

</div>

@endsection