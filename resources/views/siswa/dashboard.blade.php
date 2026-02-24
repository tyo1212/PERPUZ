@extends('layouts.app')

@section('title', 'Dashboard Siswa')

@section('content')

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-success">
    <div class="container-fluid">
        <a class="navbar-brand fw-bold" href="#">Perpustakaan Siswa</a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSiswa">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarSiswa">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('siswa.dashboard') ? 'active fw-semibold' : '' }}"
                       href="{{ route('siswa.dashboard') }}">
                        Dashboard
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('siswa.peminjaman') ? 'active fw-semibold' : '' }}"
                       href="{{ route('siswa.peminjaman') }}">
                        Peminjaman Buku
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('siswa.pengembalian') ? 'active fw-semibold' : '' }}"
                       href="{{ route('siswa.pengembalian') }}">
                        Pengembalian Buku
                    </a>
                </li>
            </ul>

            <div class="d-flex align-items-center">
                <span class="navbar-text text-white me-3 small">
                    {{ $anggota->nama }} 
                    ({{ $anggota->kelas }} - {{ strtoupper($anggota->jurusan) }})
                </span>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="btn btn-light btn-sm">
                        Logout
                    </button>
                </form>
            </div>
        </div>
    </div>
</nav>

<!-- Content -->
<div class="container py-5">

    <div class="mb-4">
        <h3 class="fw-bold">Dashboard Siswa</h3>
        <p class="text-muted mb-0">Ringkasan aktivitas peminjaman buku</p>
    </div>

    <!-- Statistik -->
    <div class="row g-4">
        <div class="col-md-6">
            <div class="card shadow-sm border-0">
                <div class="card-body text-center">
                    <h6 class="text-muted">Buku Sedang Dipinjam</h6>
                    <h1 class="fw-bold text-warning">{{ $totalPinjam }}</h1>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card shadow-sm border-0">
                <div class="card-body text-center">
                    <h6 class="text-muted">Total Riwayat Peminjaman</h6>
                    <h1 class="fw-bold text-info">{{ $totalRiwayat }}</h1>
                </div>
            </div>
        </div>
    </div>

    <!-- Menu Aksi -->
    <div class="row g-4 mt-4">
        <div class="col-md-6">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body text-center d-flex flex-column justify-content-center">
                    <h5 class="fw-semibold">Peminjaman Buku</h5>
                    <p class="text-muted small">
                        Pinjam buku dari koleksi perpustakaan
                    </p>
                    <a href="{{ route('siswa.peminjaman') }}" 
                       class="btn btn-success mt-auto">
                        Pinjam Buku
                    </a>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body text-center d-flex flex-column justify-content-center">
                    <h5 class="fw-semibold">Pengembalian Buku</h5>
                    <p class="text-muted small">
                        Kembalikan buku dan lihat riwayat peminjaman
                    </p>
                    <a href="{{ route('siswa.pengembalian') }}" 
                       class="btn btn-success mt-auto">
                        Kembalikan Buku
                    </a>
                </div>
            </div>
        </div>
    </div>

</div>

@endsection