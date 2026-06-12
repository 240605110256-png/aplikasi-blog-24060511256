@extends('layouts.public')

@section('title', $artikel->judul . ' - Sistem Manajemen Blog')

@section('content')
    <div class="mb-3">
        <a href="{{ route('home') }}" class="text-decoration-none text-muted">
            &larr; Kembali ke Beranda
        </a>
    </div>

    <div class="card">
        @if($artikel->gambar)
            <img src="{{ asset('storage/gambar/' . $artikel->gambar) }}" class="card-img-top" alt="{{ $artikel->judul }}" style="width: 100%; height: auto; max-height: 400px; object-fit: cover; border-top-left-radius: 8px; border-top-right-radius: 8px;">
        @endif
        <div class="card-body p-4 p-md-5">
            <h2 class="card-title mb-3 fw-bold">{{ $artikel->judul }}</h2>
            
            <div class="article-meta mb-4 pb-3" style="border-bottom: 1px solid #e9ecef; font-size: 13px;">
                <span class="me-3 fw-semibold text-dark">
                    Oleh: {{ $artikel->penulis->nama_depan ?? 'Penulis' }} {{ $artikel->penulis->nama_belakang ?? '' }}
                </span>
                <span class="me-3">
                    Tanggal: {{ $artikel->hari_tanggal }}
                </span>
                <span class="badge bg-secondary">
                    Kategori: {{ $artikel->kategori->nama_kategori ?? 'Uncategorized' }}
                </span>
            </div>
            
            <div class="article-content" style="line-height: 1.8; font-size: 15px; color: #444;">
                {!! nl2br(e($artikel->isi)) !!}
            </div>
        </div>
    </div>
@endsection

@section('sidebar')
    <div class="card p-4">
        <h5 class="widget-title">Artikel Terkait</h5>
        
        @forelse($artikelTerkait as $terkait)
            <div class="related-article-item">
                @if($terkait->gambar)
                    <img src="{{ asset('storage/gambar/' . $terkait->gambar) }}" class="related-article-img" alt="{{ $terkait->judul }}">
                @else
                    <div class="related-article-img bg-light d-flex align-items-center justify-content-center text-muted" style="font-size: 10px;">No Img</div>
                @endif
                
                <div>
                    <a href="{{ route('public.show', $terkait->id) }}" class="related-article-title">
                        {{ Str::limit($terkait->judul, 40) }}
                    </a>
                    <div class="related-article-date">{{ $terkait->hari_tanggal }}</div>
                </div>
            </div>
        @empty
            <p class="text-muted small">Belum ada artikel terkait di kategori ini.</p>
        @endforelse
    </div>

    <div class="card p-4 mt-4">
        <h5 class="widget-title">Kategori Artikel</h5>
        <div class="d-flex flex-column">
            <a href="{{ route('home') }}" class="category-item">
                <span>Semua Kategori</span>
            </a>
            @foreach($kategoriList as $kat)
                <a href="{{ route('home', ['kategori' => $kat->id]) }}" class="category-item {{ $kat->id == $artikel->id_kategori ? 'fw-bold text-primary' : '' }}">
                    <span>{{ $kat->nama_kategori }}</span>
                    <span class="badge-count">{{ $kat->artikel_count }}</span>
                </a>
            @endforeach
        </div>
    </div>
@endsection
