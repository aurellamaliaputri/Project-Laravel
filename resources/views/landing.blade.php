@extends('layouts.app')

@section('content')
<div class="container py-5">
    {{-- Judul utama --}}
    <div class="text-center mb-5">
        <h1 class="fw-bold display-5" style="font-family: 'Poppins', sans-serif; color: #023e8a;">
            🏀 TURNAMEN BASKETBALL 😎
        </h1>
        <p class="lead text-muted" style="max-width: 600px; margin: 0 auto;">
            Eksplor berbagai turnamen seru dan kompetitif dari berbagai sekolah dan komunitas! 💪🔥
        </p>
    </div>

    {{-- Daftar turnamen --}}
    <div class="row">
        @forelse($contents as $content)
        <div class="col-md-6 col-lg-4 mb-4">
            <div class="card h-100 shadow-sm border-0 rounded-4 tournament-card">
                @if($content->image)
                <img src="{{ asset('storage/' . $content->image) }}"
                     class="card-img-top rounded-top-4"
                     alt="{{ $content->title }}"
                     style="height: 220px; object-fit: cover;">
                @else
                <img src="https://via.placeholder.com/400x220/0077b6/ffffff?text=No+Image"
                     class="card-img-top rounded-top-4"
                     alt="No Image"
                     style="height: 220px; object-fit: cover;">
                @endif

                <div class="card-body d-flex flex-column px-4 py-3">
                    <h5 class="fw-semibold text-primary-emphasis mb-2" style="color: #023e8a;">
                        {{ $content->title }}
                    </h5>
                    <p class="text-muted flex-grow-1" style="font-size: 0.95rem;">
                        {{ Str::limit($content->body, 100) }}
                    </p>
                    <div class="mt-3 d-flex justify-content-between align-items-center">
    <span class="badge px-3 py-2 rounded-pill text-white"
          style="background-color: #0096c7;">
        {{ $content->category->name }}
    </span>

    <a href="{{ route('content.show', $content->id) }}"
       class="btn btn-sm btn-primary rounded-pill px-4"
       style="background-color: #0077b6;">
       Lihat Detail
    </a>
</div>
                </div>
            </div>
        </div>
        @empty
        <div class="col-12">
            <p class="text-center text-muted fs-5">
                Belum ada turnamen yang tersedia saat ini. Yuk tambahkan kontenmu! 🏀
            </p>
        </div>
        @endforelse
    </div>
</div>

{{-- Efek Hover dan Style Kartu --}}
<style>
    .tournament-card {
        transition: all 0.3s ease-in-out;
        background-color: #f0f8ff;
    }

    .tournament-card:hover {
        transform: translateY(-7px);
        box-shadow: 0 20px 30px rgba(0, 119, 182, 0.2);
    }

    .btn-sm:hover {
        background-color: #0096c7 !important;
    }
</style>
@endsection
