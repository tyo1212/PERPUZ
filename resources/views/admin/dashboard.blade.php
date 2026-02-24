@extends('layouts.app')

@section('title', 'Dashboard Admin')

@section('content')

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
    <div class="container-fluid">
        <a class="navbar-brand fw-bold" href="#">Perpustakaan Admin</a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav me-auto">
                <li class="nav-item">
                    <a class="nav-link active" href="{{ route('admin.dashboard') }}">Dashboard</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('admin.buku') }}">Kelola Buku</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('admin.transaksi') }}">Transaksi</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('admin.anggota') }}">Kelola Anggota</a>
                </li>
            </ul>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn btn-light btn-sm">
                    Logout
                </button>
            </form>
        </div>
    </div>
</nav>

<!-- Content -->
<div class="container mt-5">

    <div class="mb-4">
        <h3 class="fw-bold">Dashboard Admin</h3>
        <p class="text-muted">Ringkasan sistem perpustakaan</p>
    </div>

    <div class="row g-4">

        <!-- Total Buku -->
        <div class="col-md-4">
            <div class="card shadow border-0 text-center">
                <div class="card-body">
                    <h6 class="text-muted">Total Buku</h6>
                    <h2 class="fw-bold text-primary">{{ $totalBuku }}</h2>
                </div>
            </div>
        </div>

        <!-- Total Anggota -->
        <div class="col-md-4">
            <div class="card shadow border-0 text-center">
                <div class="card-body">
                    <h6 class="text-muted">Total Anggota</h6>
                    <h2 class="fw-bold text-success">{{ $totalAnggota }}</h2>
                </div>
            </div>
        </div>

        <!-- Total Transaksi -->
        <div class="col-md-4">
            <div class="card shadow border-0 text-center">
                <div class="card-body">
                    <h6 class="text-muted">Total Transaksi</h6>
                    <h2 class="fw-bold text-info">{{ $totalTransaksi }}</h2>
                </div>
            </div>
        </div>

    </div>
</div>

@endsection