@extends('layouts.app')

@section('content')
<div class="container py-5">
    {{-- Judul --}}
    <div class="text-center mb-5">
        <h1 class="fw-bold" style="font-family: 'Poppins', sans-serif; color: #023e8a;">
            🏀 {{ $content->title }}
        </h1>
        <p class="text-muted fs-5">
            Kategori: <span class="badge bg-info text-white">{{ $content->category->name }}</span>
        </p>
    </div>

    {{-- Gambar --}}
    <div class="row justify-content-center mb-4">
        <div class="col-md-8 text-center">
            @if($content->image)
                <img src="{{ asset('storage/' . $content->image) }}"
                     alt="{{ $content->title }}"
                     class="img-fluid rounded-4 shadow"
                     style="max-height: 450px; object-fit: cover;">
            @else
                <img src="https://via.placeholder.com/800x450?text=No+Image"
                     alt="No Image"
                     class="img-fluid rounded-4 shadow">
            @endif
        </div>
    </div>

    {{-- Deskripsi --}}
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="bg-light p-4 rounded-4 shadow-sm">
                <h4 class="mb-3 text-primary">Deskripsi Turnamen 📝</h4>
                <p class="fs-5" style="line-height: 1.7;">
                    {{ $content->body }}
                </p>

                <a href="{{ route('home') }}" class="btn btn-outline-primary mt-3 rounded-pill">
                    ← Kembali ke Daftar Turnamen
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
