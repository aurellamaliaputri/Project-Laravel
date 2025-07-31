@extends('layouts.app')

@section('content')
<div class="container mx-auto px-6 py-20 text-center">
    <h1 class="text-3xl font-bold mb-4">Dashboard</h1>
    <p class="text-gray-600">You are logged in, {{ Auth::user()->name }}!</p>
</div>
@endsection