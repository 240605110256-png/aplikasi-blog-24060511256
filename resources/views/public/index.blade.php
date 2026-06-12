@extends('layouts.public')

@section('title', 'Beranda - Sistem Manajemen Blog')

@section('content')
    <h4 class="mb-4 fw-semibold" style="color: #2C3E50;">Artikel Terbaru</h4>

    @if(request()->has('kategori'))
        <div class="alert alert-info py-2 mb-4 d-flex justify-content-between align-items-center">
            <span>Menampilkan artikel untuk kategori terpilih.</span>
            <a href="{{ route('home') }}" class="btn btn-sm btn-outline-info">Hapus Filter</a>
        </div>
    @endif

    @forelse($artikel as $item)
        <div class="card">
            @if($item->gambar)
                <img src="{{ asset('storage/gambar/' . $item->gambar) }}" class="card-img-top article-img" alt="{{ $item->judul }}">
            @endif
            <div class="card-body p-4">
                <h5 class="card-title mb-2">{{ $item->judul }}</h5>
                <div class="article-meta">
                    <span class="me-3">
                        <i class="bi bi-person"></i> {{ $item->penulis->nama_depan ?? 'Penulis' }} {{ $item->penulis->nama_belakang ?? '' }}
                    </span>
                    <span class="me-3">
                        <i class="bi bi-calendar"></i> {{ $item->hari_tanggal }}
                    </span>
                    <span>
                        <i class="bi bi-tag"></i> {{ $item->kategori->nama_kategori ?? 'Uncategorized' }}
                    </span>
                </div>
                <p class="card-text text-muted" style="line-height: 1.6;">
                    {{ Str::limit(strip_tags($item->isi), 150) }}
                </p>
                <a href="{{ route('public.show', $item->id) }}" class="btn btn-primary btn-sm px-4" style="border-radius: 20px;">Kelanjutannya &rarr;</a>
            </div>
        </div>
    @empty
        <div class="alert alert-warning">
            Belum ada artikel yang diterbitkan.
        </div>
    @endforelse
@endsection

@section('sidebar')
    <div class="card p-4">
        <h5 class="widget-title">Kategori Artikel</h5>
        <div class="d-flex flex-column">
            <a href="{{ route('home') }}" class="category-item {{ !request()->has('kategori') ? 'fw-bold text-primary' : '' }}">
                <span>Semua Kategori</span>
            </a>
            @foreach($kategoriList as $kat)
                <a href="{{ route('home', ['kategori' => $kat->id]) }}" class="category-item {{ request('kategori') == $kat->id ? 'fw-bold text-primary' : '' }}">
                    <span>{{ $kat->nama_kategori }}</span>
                    <span class="badge-count">{{ $kat->artikel_count }}</span>
                </a>
            @endforeach
        </div>
    </div>
@endsection
