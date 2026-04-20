@extends('layouts.guest')

@section('title', 'Two-factor authentication — '.config('app.name'))

@section('content')
    <div class="rounded-lg border border-[#e3e3e0] bg-white p-6 shadow-sm dark:border-[#3E3E3A] dark:bg-[#161615]">
        <h1 class="text-lg font-semibold">Two-factor authentication</h1>
        <p class="mt-2 text-sm text-[#706f6c] dark:text-[#A1A09A]">Enter your authentication code or a recovery code.</p>

        @if ($errors->any())
            <ul class="mt-4 list-inside list-disc text-sm text-red-600 dark:text-red-400">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        @endif

        <form method="POST" action="{{ route('two-factor.login.store') }}" class="mt-6 space-y-4">
            @csrf
            <div>
                <label for="code" class="block text-sm font-medium">Code</label>
                <input id="code" type="text" name="code" inputmode="numeric" autofocus autocomplete="one-time-code"
                    class="mt-1 block w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm shadow-sm focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-900" />
            </div>
            <div>
                <label for="recovery_code" class="block text-sm font-medium">Recovery code</label>
                <input id="recovery_code" type="text" name="recovery_code" autocomplete="off"
                    class="mt-1 block w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm shadow-sm focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-900" />
            </div>
            <button type="submit" class="w-full rounded-sm bg-[#1b1b18] px-4 py-2 text-sm font-medium text-white hover:bg-black dark:bg-[#EDEDEC] dark:text-[#1b1b18]">
                Continue
            </button>
        </form>
    </div>
@endsection
