@extends('layouts.guest')

@section('title', 'Log in — '.config('app.name'))

@section('content')
    <div class="rounded-lg border border-[#e3e3e0] bg-white p-6 shadow-sm dark:border-[#3E3E3A] dark:bg-[#161615]">
        <h1 class="text-lg font-semibold">Log in</h1>

        @if (session('status'))
            <p class="mt-4 text-sm text-green-700 dark:text-green-400">{{ session('status') }}</p>
        @endif

        @if ($errors->any())
            <ul class="mt-4 list-inside list-disc text-sm text-red-600 dark:text-red-400">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        @endif

        <form method="POST" action="{{ route('login.store') }}" class="mt-6 space-y-4">
            @csrf
            <div>
                <label for="email" class="block text-sm font-medium">Email</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username"
                    class="mt-1 block w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm shadow-sm focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-900" />
            </div>
            <div>
                <label for="password" class="block text-sm font-medium">Password</label>
                <input id="password" type="password" name="password" required autocomplete="current-password"
                    class="mt-1 block w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm shadow-sm focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-900" />
            </div>
            <div class="flex items-center gap-2">
                <input id="remember" type="checkbox" name="remember" class="rounded border-gray-300" />
                <label for="remember" class="text-sm">Remember me</label>
            </div>
            <button type="submit" class="w-full rounded-sm bg-[#1b1b18] px-4 py-2 text-sm font-medium text-white hover:bg-black dark:bg-[#EDEDEC] dark:text-[#1b1b18]">
                Log in
            </button>
        </form>

        @if (Route::has('password.request'))
            <p class="mt-4 text-center text-sm">
                <a href="{{ route('password.request') }}" class="underline underline-offset-4">Forgot your password?</a>
            </p>
        @endif
        @if (Route::has('register'))
            <p class="mt-2 text-center text-sm text-[#706f6c] dark:text-[#A1A09A]">
                <a href="{{ route('register') }}" class="underline underline-offset-4">Create an account</a>
            </p>
        @endif
    </div>
@endsection
