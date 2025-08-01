@extends('layouts.app')

@section('content')
    <h2 class="mb-4 text-2xl font-bold text-green-600 animate__animated animate__fadeIn">Tambah Artikel Baru</h2>
    <form action="{{ route('articles.store') }}" method="POST" class="animate__animated animate__fadeIn">
        @csrf
        <div class="mb-3">
            <label class="form-label text-gray-700">Judul</label>
            <input type="text" name="title" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label text-gray-700">Konten</label>
            <textarea name="content" rows="5" class="form-control" required></textarea>
        </div>
        <div class="mb-3">
            <label class="form-label text-gray-700">Kategori</label>
            <select name="category_id" class="form-control" required>
                <option value="">-- Pilih Kategori --</option>
                @foreach ($categories as $cat)
                    <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="form-check mb-3">
            <input type="checkbox" name="is_publish" class="form-check-input" value="1">
            <label class="form-check-label">Publikasikan sekarang</label>
        </div>
        <button type="submit" class="btn btn-primary hover:bg-blue-600 hover:scale-105 transform transition-all duration-300">Simpan</button>
    </form>
@endsection
