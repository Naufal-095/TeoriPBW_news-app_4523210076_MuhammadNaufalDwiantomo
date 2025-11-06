@extends('layouts.main')

@section('container')
    <div class="bg-white p-6 rounded-lg shadow-md">
        <h1 class="text-3xl font-bold mb-4 text-gray-800">{{ $news->judul}}</h1>

        <p class="text-gray-600 mb-4">
            Oleh: {{ $news->wartawan->nama ?? 'Tidak diketahui' }} |
            Dipublikasikan pada: {{ $news->created_at->format('d M Y') }}
        </p>

        <p class="text-gray-800 leading-relaxed mb-6">{{ $news->isi }}</p>

        <a href="{{ route('news.index') }}" class="text-blue-500 hover:underline">
            ← Kembali ke Daftar Berita
        </a>
    </div>
@endsection
