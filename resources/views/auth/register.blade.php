@extends('layouts.app')

@section('content')
<div class="max-w-md mx-auto bg-white rounded shadow p-6">
    <h1 class="text-2xl font-bold mb-4">Register</h1>
    <form action="{{ route('register.attempt') }}" method="POST" class="space-y-4">
        @csrf
        <div>
            <label class="block text-sm text-gray-700">Name</label>
            <input type="text" name="name" value="{{ old('name') }}" class="w-full border-gray-300 rounded" required>
            @error('name')<div class="text-red-600 text-sm">{{ $message }}</div>@enderror
        </div>
        <div>
            <label class="block text-sm text-gray-700">Email</label>
            <input type="email" name="email" value="{{ old('email') }}" class="w-full border-gray-300 rounded" required>
            @error('email')<div class="text-red-600 text-sm">{{ $message }}</div>@enderror
        </div>
        <div>
            <label class="block text-sm text-gray-700">Password</label>
            <input type="password" name="password" class="w-full border-gray-300 rounded" required>
            @error('password')<div class="text-red-600 text-sm">{{ $message }}</div>@enderror
        </div>
        <div>
            <label class="block text-sm text-gray-700">Confirm Password</label>
            <input type="password" name="password_confirmation" class="w-full border-gray-300 rounded" required>
        </div>
        <button class="w-full bg-indigo-600 text-white px-4 py-2 rounded">Create account</button>
    </form>
    <div class="mt-4 text-sm">Already have an account? <a href="{{ route('login') }}" class="text-indigo-600">Login</a></div>
    </div>
@endsection