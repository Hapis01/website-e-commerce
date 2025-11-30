@extends('layouts.app')

@section('content')
<div class="max-w-md mx-auto bg-white rounded shadow p-6">
    <h1 class="text-2xl font-bold mb-4">Login</h1>
    <form action="{{ route('login.attempt') }}" method="POST" class="space-y-4">
        @csrf
        <div>
            <label class="block text-sm text-gray-700">Email</label>
            <input type="email" name="email" value="{{ old('email') }}" class="w-full border-gray-300 rounded" required>
            @error('email')<div class="text-red-600 text-sm">{{ $message }}</div>@enderror
        </div>
        <div>
            <label class="block text-sm text-gray-700">Password</label>
            <input type="password" name="password" class="w-full border-gray-300 rounded" required>
        </div>
        <label class="inline-flex items-center gap-2">
            <input type="checkbox" name="remember" value="1"> Remember me
        </label>
        <button class="w-full bg-indigo-600 text-white px-4 py-2 rounded">Login</button>
    </form>
    <div class="mt-4 text-sm">Don't have an account? <a href="{{ route('register') }}" class="text-indigo-600">Register</a></div>
    <div class="mt-2 text-sm">Try: admin@example.com / password</div>
    <div class="text-sm">or user@example.com / password</div>
    </div>
@endsection