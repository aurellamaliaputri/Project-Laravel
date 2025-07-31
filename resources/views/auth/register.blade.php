@extends('layouts.app')

@section('content')
<div class="container mx-auto px-6 py-20 max-w-md">
    <h2 class="text-2xl font-bold mb-6 text-center">Register</h2>

    <form action="{{ route('register') }}" method="POST"
          class="bg-white p-6 rounded shadow">
        @csrf

        <div class="mb-4">
            <label class="block text-gray-700">Name</label>
            <input type="text" name="name" value="{{ old('name') }}"
                   class="w-full mt-1 p-2 border rounded" />
            @error('name') <span class="text-sm text-red-500">{{ $message }}</span> @enderror
        </div>

        <div class="mb-4">
            <label class="block text-gray-700">Email</label>
            <input type="email" name="email" value="{{ old('email') }}"
                   class="w-full mt-1 p-2 border rounded" />
            @error('email') <span class="text-sm text-red-500">{{ $message }}</span> @enderror
        </div>

        <div class="mb-4">
            <label class="block text-gray-700">Password</label>
            <input type="password" name="password"
                   class="w-full mt-1 p-2 border rounded" />
            @error('password') <span class="text-sm text-red-500">{{ $message }}</span> @enderror
        </div>

        <div class="mb-6">
            <label class="block text-gray-700">Confirm Password</label>
            <input type="password" name="password_confirmation"
                   class="w-full mt-1 p-2 border rounded" />
        </div>

        <button class="w-full bg-blue-500 text-white py-2 rounded hover:bg-blue-600">
            Register
        </button>
    </form>
</div>
@endsection