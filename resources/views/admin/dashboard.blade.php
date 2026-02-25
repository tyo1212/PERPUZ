@extends('layouts.app')

@section('title', 'Dashboard Admin')

@section('content')

<div class="d-flex" id="wrapper">
    <nav id="sidebar" class="bg-primary text-white vh-100 p-3 flex-shrink-0" style="width: 250px; position: sticky; top: 0;">
        <a class="navbar-brand fw-bold text-white d-block mb-4 fs-4 text-decoration-none" href="#">
            Perpustakaan Admin
        </a>
        
        <ul class="nav nav-pills flex-column mb-auto">
            <li class="nav-item mb-2">
                <a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active bg-light text-primary' : 'text-white' }}">
                    <i class="bi bi-speedometer2 me-2"></i> Dashboard
                </a>
            </li>
            <li class="nav-item mb-2">
                <a href="{{ route('admin.buku') }}" class="nav-link {{ request()->routeIs('admin.buku') ? 'active bg-light text-primary' : 'text-white' }}">
                    Kelola Buku
                </a>
            </li>
            <li class="nav-item mb-2">
                <a href="{{ route('admin.transaksi') }}" class="nav-link {{ request()->routeIs('admin.transaksi') ? 'active bg-light text-primary' : 'text-white' }}">
                    Transaksi
                </a>
            </li>
            <li class="nav-item mb-2">
                <a href="{{ route('admin.anggota') }}" class="nav-link {{ request()->routeIs('admin.anggota') ? 'active bg-light text-primary' : 'text-white' }}">
                    Kelola Anggota
                </a>
            </li>
        </ul>

        <hr>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="btn btn-light btn-sm w-100">
                Logout
            </button>
        </form>
    </nav>

    <div id="page-content-wrapper" class="flex-grow-1">
        <div class="container-fluid mt-5 px-4">
            
            <div class="mb-4">
                <h3 class="fw-bold">Dashboard Admin</h3>
                <p class="text-muted">Ringkasan sistem perpustakaan</p>
            </div>

            <div class="row g-4">
                <div class="col-md-4">
                    <div class="card shadow border-0 text-center">
                        <div class="card-body">
                            <h6 class="text-muted">Total Buku</h6>
                            <h2 class="fw-bold text-primary">{{ $totalBuku }}</h2>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card shadow border-0 text-center">
                        <div class="card-body">
                            <h6 class="text-muted">Total Anggota</h6>
                            <h2 class="fw-bold text-success">{{ $totalAnggota }}</h2>
                        </div>
                    </div>
                </div>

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
    </div>
</div>

@endsection