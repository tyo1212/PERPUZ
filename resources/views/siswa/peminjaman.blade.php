@extends('layouts.app')

@section('title', 'Peminjaman Buku')

@section('content')
<div class="d-flex" id="wrapper">
    <nav id="sidebar" class="bg-success text-white vh-100 p-3 flex-shrink-0 sticky-top" style="width: 250px;">
        <a class="navbar-brand fw-bold text-white d-block mb-4 fs-4 text-decoration-none" href="#">
            Perpustakaan Siswa
        </a>
        
        <ul class="nav nav-pills flex-column mb-auto">
            <li class="nav-item mb-2">
                <a href="{{ route('siswa.dashboard') }}" class="nav-link {{ request()->routeIs('siswa.dashboard') ? 'active bg-light text-success' : 'text-white' }}">
                    Dashboard
                </a>
            </li>
            <li class="nav-item mb-2">
                <a href="{{ route('siswa.peminjaman') }}" class="nav-link {{ request()->routeIs('siswa.peminjaman') ? 'active bg-light text-success' : 'text-white' }}">
                    Peminjaman Buku
                </a>
            </li>
            <li class="nav-item mb-2">
                <a href="{{ route('siswa.pengembalian') }}" class="nav-link {{ request()->routeIs('siswa.pengembalian') ? 'active bg-light text-success' : 'text-white' }}">
                    Pengembalian Buku
                </a>
            </li>
        </ul>

        <hr>

        <div class="mb-3 small px-2">
            <div class="fw-bold">{{ $anggota->nama }}</div>
            <div class="text-white-50">{{ $anggota->kelas }} - {{ strtoupper($anggota->jurusan) }}</div>
        </div>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="btn btn-light btn-sm w-100 text-success fw-bold">
                Logout
            </button>
        </form>
    </nav>

    <div id="page-content-wrapper" class="flex-grow-1 p-4 bg-light">
        <div class="container-fluid">
            
            <div class="mb-4">
                <h3 class="fw-bold text-dark">Katalog Peminjaman</h3>
                <p class="text-muted">Pilih buku yang ingin kamu baca dan klik "Pinjam".</p>
            </div>

            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show shadow-sm border-0" role="alert">
                    <strong>Berhasil!</strong> {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show shadow-sm border-0" role="alert">
                    <strong>Oops!</strong> {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if($sedangDipinjam->count() > 0)
            <div class="card border-0 shadow-sm mb-4 bg-warning bg-opacity-10 border-start border-warning border-4">
                <div class="card-body">
                    <h6 class="fw-bold text-warning-emphasis mb-2">📌 Pengingat: Kamu sedang meminjam buku:</h6>
                    <div class="row row-cols-1 row-cols-md-2 g-2">
                        @foreach($sedangDipinjam as $pinjam)
                            <div class="col small text-dark">
                                <i class="bi bi-check2-circle text-warning me-1"></i>
                                <strong>{{ $pinjam->buku->judul }}</strong> 
                                <span class="text-muted">(Sejak: {{ \Carbon\Carbon::parse($pinjam->tanggal_pinjam)->format('d M Y') }})</span>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
            @endif

            <div class="row row-cols-1 row-cols-md-2 row-cols-xl-3 g-4">
                @forelse($buku as $b)
                <div class="col">
                    <div class="card h-100 border-0 shadow-sm hover-shadow transition">
                        <div class="card-body p-4">
                            <div class="mb-3">
                                <span class="badge bg-success bg-opacity-10 text-success mb-2 px-3 py-2">Tersedia</span>
                                <h5 class="card-title fw-bold mb-0 text-dark">{{ $b->judul }}</h5>
                            </div>
                            
                            <div class="small mb-4">
                                <div class="d-flex justify-content-between mb-1">
                                    <span class="text-muted">Pengarang</span>
                                    <span class="fw-semibold">{{ $b->pengarang }}</span>
                                </div>
                                <div class="d-flex justify-content-between mb-1">
                                    <span class="text-muted">Penerbit</span>
                                    <span class="fw-semibold">{{ $b->penerbit }}</span>
                                </div>
                                <div class="d-flex justify-content-between">
                                    <span class="text-muted">Tahun Terbit</span>
                                    <span class="fw-semibold">{{ $b->tahun }}</span>
                                </div>
                            </div>

                            <hr class="text-muted opacity-25">

                            @php
                                $sudahDipinjam = $sedangDipinjam->where('id_buku', $b->id_buku)->first();
                            @endphp
                            
                            @if($sudahDipinjam)
                                <button class="btn btn-secondary w-100 btn-sm py-2 disabled" disabled>
                                    Kamu Sedang Meminjam Buku Ini
                                </button>
                            @else
                                <form method="POST" action="{{ route('siswa.peminjaman.store') }}">
                                    @csrf
                                    <input type="hidden" name="id_buku" value="{{ $b->id_buku }}">
                                    <button type="submit" class="btn btn-success w-100 py-2 shadow-sm" 
                                            onclick="return confirm('Pinjam buku ini?')">
                                        Pinjam Sekarang
                                    </button>
                                </form>
                            @endif
                        </div>
                    </div>
                </div>
                @empty
                <div class="col-12">
                    <div class="text-center py-5 bg-white rounded shadow-sm">
                        <div class="fs-1 mb-3">📚</div>
                        <h5 class="text-muted">Koleksi buku saat ini sedang kosong.</h5>
                    </div>
                </div>
                @endforelse
            </div>

        </div>
    </div>
</div>

<style>
    .hover-shadow:hover {
        transform: translateY(-5px);
        box-shadow: 0 .5rem 1.5rem rgba(0,0,0,.1)!important;
    }
    .transition {
        transition: all 0.3s ease;
    }
</style>
@endsection