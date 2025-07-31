@extends('layouts.app')

@section('content')
<h2 class="fw-bold mb-4">📋 Data Turnamen Basket</h2>
<a href="{{ route('contents.create') }}" class="btn btn-primary mb-3">+ Tambah Konten Turnamen</a>

<table class="table table-striped">
    <thead>
        <tr>
            <th>No</th>
            <th>Nama Turnamen</th>
            <th>Kategori</th>
            <th>Gambar</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        @foreach($contents as $index => $content)
        <tr>
            <td>{{ $index + 1 }}</td>
            <td>{{ $content->title }}</td>
            <td>{{ $content->category->name }}</td>
            <td>
                @if($content->image)
                <img src="{{ asset('storage/' . $content->image) }}" width="80" alt="Gambar turnamen">
                @endif
            </td>
            <td>
                <a href="{{ route('contents.edit', $content) }}" class="btn btn-sm btn-warning">Edit</a>
                <form action="{{ route('contents.destroy', $content) }}" method="POST" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-sm btn-danger" onclick="return confirm('Yakin ingin menghapus konten ini?')">Hapus</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection
