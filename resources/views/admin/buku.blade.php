@extends('layouts.app')

@section('title', 'Kelola Buku')

@section('content')
<div class="d-flex" id="wrapper">
    <nav id="sidebar" class="bg-primary text-white vh-100 p-3 flex-shrink-0 sticky-top" style="width: 250px;">
        <a class="navbar-brand fw-bold text-white d-block mb-4 fs-4 text-decoration-none" href="#">
            Perpustakaan Admin
        </a>
        
        <ul class="nav nav-pills flex-column mb-auto">
            <li class="nav-item mb-2">
                <a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active bg-light text-primary' : 'text-white' }}">
                    Dashboard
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

    <div id="page-content-wrapper" class="flex-grow-1 p-4">
        <div class="container-fluid">
            
            <div class="mb-4">
                <h3 class="fw-bold">Kelola Data Buku</h3>
                <p class="text-muted">Tambah, edit, atau hapus koleksi buku perpustakaan.</p>
            </div>

            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <div class="card mb-4 shadow-sm border-0">
                <div class="card-body">
                    <h5 class="card-title fw-bold mb-3">Tambah Buku Baru</h5>
                    <form method="POST" action="{{ route('admin.buku.store') }}">
                        @csrf
                        <div class="row g-3">
                            <div class="col-md-3">
                                <input type="text" class="form-control" name="judul" placeholder="Judul Buku" required>
                            </div>
                            <div class="col-md-2">
                                <input type="text" class="form-control" name="pengarang" placeholder="Pengarang" required>
                            </div>
                            <div class="col-md-2">
                                <input type="text" class="form-control" name="penerbit" placeholder="Penerbit" required>
                            </div>
                            <div class="col-md-2">
                                <input type="number" class="form-control" name="tahun" placeholder="Tahun" required>
                            </div>
                            <div class="col-md-3">
                                <button type="submit" class="btn btn-primary w-100">Simpan Buku</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <div class="card shadow-sm border-0">
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="table-primary">
                                <tr>
                                    <th class="ps-3">ID</th>
                                    <th>Judul Buku</th>
                                    <th>Pengarang</th>
                                    <th>Penerbit</th>
                                    <th>Tahun</th>
                                    <th class="text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($buku as $b)
                                <tr class="align-middle">
                                    <td class="ps-3 text-muted">{{ $b->id_buku }}</td>
                                    <td class="fw-bold">{{ $b->judul }}</td>
                                    <td>{{ $b->pengarang }}</td>
                                    <td>{{ $b->penerbit }}</td>
                                    <td>{{ $b->tahun }}</td>
                                    <td class="text-center">
                                        <button class="btn btn-sm btn-warning" data-bs-toggle="modal" data-bs-target="#edit{{ $b->id_buku }}">
                                            Edit
                                        </button>
                                        <form action="{{ route('admin.buku.destroy', $b->id_buku) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('Yakin hapus buku ini?')">
                                                Hapus
                                            </button>
                                        </form>
                                    </td>
                                </tr>

                                <div class="modal fade" id="edit{{ $b->id_buku }}" tabindex="-1" aria-hidden="true">
                                    <div class="modal-dialog modal-dialog-centered">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title fw-bold">Edit Informasi Buku</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                            </div>
                                            <form method="POST" action="{{ route('admin.buku.update', $b->id_buku) }}">
                                                @csrf
                                                @method('PUT')
                                                <div class="modal-body">
                                                    <div class="mb-3">
                                                        <label class="form-label">Judul Buku</label>
                                                        <input type="text" class="form-control" name="judul" value="{{ $b->judul }}" required>
                                                    </div>
                                                    <div class="mb-3">
                                                        <label class="form-label">Pengarang</label>
                                                        <input type="text" class="form-control" name="pengarang" value="{{ $b->pengarang }}" required>
                                                    </div>
                                                    <div class="mb-3">
                                                        <label class="form-label">Penerbit</label>
                                                        <input type="text" class="form-control" name="penerbit" value="{{ $b->penerbit }}" required>
                                                    </div>
                                                    <div class="mb-3">
                                                        <label class="form-label">Tahun Terbit</label>
                                                        <input type="number" class="form-control" name="tahun" value="{{ $b->tahun }}" required>
                                                    </div>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                                    <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div> </div> </div> </div>
@endsection