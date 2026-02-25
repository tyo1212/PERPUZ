@extends('layouts.app')

@section('title', 'Dashboard Siswa')

@section('content')

<div class="d-flex" id="wrapper">
    <nav id="sidebar" class="bg-success text-white vh-100 p-3 flex-shrink-0 sticky-top" style="width: 280px;">
        <div class="d-flex align-items-center mb-4 ps-2">
            <span class="fs-4 fw-bold">Perpustakaan Siswa</span>
        </div>
        
        <ul class="nav nav-pills flex-column mb-auto">
            <li class="nav-item mb-2">
                <a href="{{ route('siswa.dashboard') }}" 
                   class="nav-link {{ request()->routeIs('siswa.dashboard') ? 'active bg-white text-success fw-bold' : 'text-white' }}">
                    <i class="bi bi-speedometer2 me-2"></i> Dashboard
                </a>
            </li>
            <li class="nav-item mb-2">
                <a href="{{ route('siswa.peminjaman') }}" 
                   class="nav-link {{ request()->routeIs('siswa.peminjaman') ? 'active bg-white text-success fw-bold' : 'text-white' }}">
                    <i class="bi bi-book me-2"></i> Peminjaman Buku
                </a>
            </li>
            <li class="nav-item mb-2">
                <a href="{{ route('siswa.pengembalian') }}" 
                   class="nav-link {{ request()->routeIs('siswa.pengembalian') ? 'active bg-white text-success fw-bold' : 'text-white' }}">
                    <i class="bi bi-arrow-left-right me-2"></i> Pengembalian Buku
                </a>
            </li>
        </ul>

        <hr class="bg-white">
        
        <div class="px-2 mb-3">
            <p class="mb-0 small opacity-75">Selamat datang,</p>
            <p class="fw-bold mb-0">{{ $anggota->nama }}</p>
            <small class="d-block opacity-75 text-truncate">{{ $anggota->kelas }} - {{ strtoupper($anggota->jurusan) }}</small>
        </div>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="btn btn-outline-light btn-sm w-100">
                <i class="bi bi-box-arrow-right me-1"></i> Logout
            </button>
        </form>
    </nav>

    <div id="page-content-wrapper" class="flex-grow-1 bg-light">
        <nav class="navbar navbar-light bg-white shadow-sm mb-4 py-3 px-4">
            <span class="navbar-brand mb-0 h4 fw-bold">Dashboard</span>
        </nav>

        <div class="container-fluid px-4">
            <div class="mb-4">
                <h3 class="fw-bold">Ringkasan Aktivitas</h3>
                <p class="text-muted">Pantau status peminjaman buku kamu secara real-time.</p>
            </div>

            <div class="row g-4">
                <div class="col-md-6">
                    <div class="card shadow-sm border-0 border-start border-warning border-5 h-100">
                        <div class="card-body">
                            <h6 class="text-muted text-uppercase small fw-bold">Buku Sedang Dipinjam</h6>
                            <div class="d-flex align-items-center mt-2">
                                <h1 class="fw-bold text-warning mb-0">{{ $totalPinjam }}</h1>
                                <span class="ms-2 text-muted">Buku</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="card shadow-sm border-0 border-start border-info border-5 h-100">
                        <div class="card-body">
                            <h6 class="text-muted text-uppercase small fw-bold">Total Riwayat Pinjam</h6>
                            <div class="d-flex align-items-center mt-2">
                                <h1 class="fw-bold text-info mb-0">{{ $totalRiwayat }}</h1>
                                <span class="ms-2 text-muted">Transaksi</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row g-4 mt-2">
                <div class="col-md-6">
                    <div class="card shadow-sm border-0 h-100 hover-card">
                        <div class="card-body text-center p-4">
                            <div class="bg-success bg-opacity-10 text-success rounded-circle p-3 d-inline-block mb-3">
                                <i class="bi bi-journal-plus fs-3"></i>
                            </div>
                            <h5 class="fw-bold">Peminjaman Buku</h5>
                            <p class="text-muted small mb-4">Temukan buku favoritmu dan lakukan peminjaman mandiri.</p>
                            <a href="{{ route('siswa.peminjaman') }}" class="btn btn-success w-100">
                                Mulai Pinjam
                            </a>
                        </div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="card shadow-sm border-0 h-100 hover-card">
                        <div class="card-body text-center p-4">
                            <div class="bg-success bg-opacity-10 text-success rounded-circle p-3 d-inline-block mb-3">
                                <i class="bi bi-journal-check fs-3"></i>
                            </div>
                            <h5 class="fw-bold">Pengembalian Buku</h5>
                            <p class="text-muted small mb-4">Kembalikan buku yang telah selesai kamu baca.</p>
                            <a href="{{ route('siswa.pengembalian') }}" class="btn btn-success w-100">
                                Selesaikan Pinjaman
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    #sidebar { min-width: 280px; }
    .nav-link:hover { background-color: rgba(255,255,255,0.1); }
    .hover-card { transition: transform 0.2s; }
    .hover-card:hover { transform: translateY(-5px); }
</style>

@endsection