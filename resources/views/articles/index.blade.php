@extends('layouts.app')

@section('content')
    <h2 class="mb-4 text-2xl font-bold text-blue-600 animate__animated animate__fadeIn">Daftar Artikel</h2>
    @foreach ($articles as $article)
        <div class="card mb-3 shadow-lg hover:shadow-xl transition-all duration-300 transform hover:scale-105">
            <div class="card-body">
                <h5 class="text-xl font-semibold">{{ $article->title }}</h5>
                <p>{{ Str::limit($article->content, 100) }}</p>
                <p><strong>Kategori:</strong> {{ $article->category->name ?? '-' }}</p>
                <div class="d-flex justify-content-between">
                    <a href="{{ route('articles.edit', $article) }}" class="btn btn-sm btn-warning">Edit</a>
                    <form action="{{ route('likes.store', $article->id) }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-sm btn-outline-info">❤️ Like ({{ $article->likes->count() }})</button>
                    </form>
                </div>
            </div>
        </div>
    @endforeach
@endsection
