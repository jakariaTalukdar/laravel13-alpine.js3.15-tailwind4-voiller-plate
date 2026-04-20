@extends('layouts.guest')

@section('title', 'Home — '.config('app.name'))

@section('content')
    <div class="rounded-lg border border-[#e3e3e0] bg-white p-6 shadow-sm dark:border-[#3E3E3A] dark:bg-[#161615]">
        <h1 class="text-lg font-semibold">You are signed in</h1>
        <p class="mt-2 text-sm text-[#706f6c] dark:text-[#A1A09A]">
            This is the post-login page (<code class="rounded bg-gray-100 px-1 py-0.5 text-xs dark:bg-gray-800">/home</code>).
        </p>
        <form method="POST" action="{{ route('logout') }}" class="mt-6">
            @csrf
            <button type="submit" class="inline-flex rounded-sm border border-[#19140035] px-4 py-1.5 text-sm font-medium hover:border-[#1915014a] dark:border-[#3E3E3A] dark:hover:border-[#62605b]">
                Log out
            </button>
        </form>
    </div>
@endsection
