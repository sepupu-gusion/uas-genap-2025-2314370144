@extends('layouts.app')

@section('content')
    <div class="text-center py-5">
        <h1 class="display-4 text-blue-600 animate__animated animate__fadeIn">Selamat datang di <span class="text-green-500">ART</span></h1>
        <p class="lead text-blue-500 animate__animated animate__fadeIn animate__delay-1s">Berbagi Artikel, Menyebar Inspirasi</p>
        <a href="{{ route('articles.index') }}" class="btn btn-primary btn-lg animate__animated animate__fadeIn animate__delay-2s">Lihat Artikel</a>
    </div>
@endsection
