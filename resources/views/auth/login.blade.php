@extends('layouts.guest')

@section('title', 'Login')

@section('content')
    <div class="mb-8">
        <div class="inline-flex rounded-full border border-emerald-200 bg-emerald-50 px-3 py-1 text-xs font-semibold uppercase tracking-[0.35em] text-emerald-700">
            Mini Issue Tracker
        </div>
        <h1 class="mt-4 text-3xl font-semibold text-slate-900">Sign in</h1>
        <p class="mt-3 text-sm text-slate-600">Use one of the seeded team accounts to access projects, issues, tags, and comments.</p>
        <p class="mt-4 rounded-2xl border border-fuchsia-200 bg-gradient-to-r from-fuchsia-50 via-cyan-50 to-amber-50 px-4 py-3 text-sm text-slate-700">
            Demo accounts: <span class="font-semibold">alice@example.com</span> or <span class="font-semibold">bob@example.com</span> with password <span class="font-semibold">password</span>.
        </p>
    </div>

    <form method="POST" action="{{ route('login') }}" class="space-y-5">
        @csrf
        <div>
            <label class="mb-2 block text-sm font-medium text-slate-700" for="email">Email</label>
            <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus
                class="w-full rounded-2xl border border-slate-200 bg-white px-4 py-3 text-slate-900 outline-none ring-0 placeholder:text-slate-400 focus:border-cyan-300 focus:ring-2 focus:ring-cyan-200">
            @error('email')
                <p class="mt-2 text-sm text-rose-600">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label class="mb-2 block text-sm font-medium text-slate-700" for="password">Password</label>
            <input id="password" name="password" type="password" required
                class="w-full rounded-2xl border border-slate-200 bg-white px-4 py-3 text-slate-900 outline-none ring-0 placeholder:text-slate-400 focus:border-fuchsia-300 focus:ring-2 focus:ring-fuchsia-200">
            @error('password')
                <p class="mt-2 text-sm text-rose-600">{{ $message }}</p>
            @enderror
        </div>

        <button type="submit" class="btn-primary w-full">
            Sign in
        </button>
    </form>
@endsection
