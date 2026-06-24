<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Laravel') }} - @yield('title', 'Issue Tracker')</title>
    @if (file_exists(public_path('hot')) || file_exists(public_path('build/manifest.json')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif
</head>
<body class="min-h-screen font-sans antialiased bg-slate-50 text-slate-900">
    @php
        $navItems = [
            [
                'label' => 'Dashboard',
                'route' => 'issue-tracker.projects.index',
                'icon' => '◌',
                'group' => ['issue-tracker.projects.*', 'issue-tracker.issues.*', 'issue-tracker.tags.*'],
            ],
            [
                'label' => 'Projects',
                'route' => 'issue-tracker.projects.index',
                'icon' => '▣',
                'group' => ['issue-tracker.projects.*'],
            ],
            [
                'label' => 'Issues',
                'route' => 'issue-tracker.issues.index',
                'icon' => '▤',
                'group' => ['issue-tracker.issues.*'],
            ],
            [
                'label' => 'Tags',
                'route' => 'issue-tracker.tags.index',
                'icon' => '◔',
                'group' => ['issue-tracker.tags.*'],
            ],
        ];

        $activeGroup = collect($navItems)->first(function ($item) {
            foreach ($item['group'] as $pattern) {
                if (request()->routeIs($pattern)) {
                    return true;
                }
            }

            return false;
        });
    @endphp

    <div class="flex min-h-screen w-full flex-col lg:flex-row">
        <aside class="surface w-full flex-shrink-0 border-b border-slate-200 p-4 lg:sticky lg:top-0 lg:h-screen lg:w-72 lg:border-b-0 lg:border-r lg:self-start">
            <div class="flex h-full flex-col gap-4">
                <div class="rounded-md border border-slate-200 bg-slate-50 px-4 py-4 text-slate-900">
                    <p class="text-xs font-semibold uppercase tracking-[0.35em] text-cyan-700">Mini Issue Tracker</p>
                    <h1 class="mt-3 text-xl font-semibold text-slate-900">@yield('heading', 'Dashboard')</h1>
                    <p class="mt-2 text-sm text-slate-600">Projects, issues, tags, and comments in one place.</p>
                </div>

                <nav class="space-y-1">
                    @foreach ($navItems as $item)
                        @php
                            $isActive = collect($item['group'])->contains(fn ($pattern) => request()->routeIs($pattern));
                        @endphp
                        <a
                            href="{{ route($item['route']) }}"
                            class="flex items-center gap-3 rounded-md px-4 py-3 text-sm font-semibold transition {{ $isActive ? 'bg-sky-50 text-sky-800 ring-1 ring-sky-200' : 'text-slate-700 hover:bg-slate-50' }}"
                        >
                            <span class="text-base">{{ $item['icon'] }}</span>
                            <span>{{ $item['label'] }}</span>
                        </a>
                    @endforeach
                </nav>

                <div class="mt-auto pt-2">
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="btn-primary w-full">Logout</button>
                    </form>
                </div>
            </div>
        </aside>

        <main class="min-w-0 flex-1">
            <div class="mx-auto flex w-full max-w-screen-2xl flex-col gap-6 px-4 py-4 sm:px-6 sm:py-6 lg:px-8 lg:py-8">
                @if (session('success'))
                    <div class="rounded-md border border-emerald-200 bg-emerald-50 px-4 py-3 text-emerald-800 shadow-sm">
                        {{ session('success') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="rounded-md border border-rose-200 bg-rose-50 px-4 py-3 text-rose-800 shadow-sm">
                        <ul class="list-disc space-y-1 pl-5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @yield('content')
            </div>
        </main>
    </div>
</body>
</html>
