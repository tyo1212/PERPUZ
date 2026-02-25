@extends('layouts.app')

@section('title', 'Pengembalian Buku')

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
                <h3 class="fw-bold text-dark">Status & Riwayat Buku</h3>
                <p class="text-muted">Kelola pengembalian buku dan lihat riwayat membacamu.</p>
            </div>

            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show shadow-sm border-0" role="alert">
                    <strong>Berhasil!</strong> {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <div class="card shadow-sm border-0 mb-5">
                <div class="card-header bg-white py-3">
                    <h5 class="fw-bold mb-0 text-success">📖 Pinjaman Aktif</h5>
                </div>
                <div class="card-body p-0">
                    @if($sedangDipinjam->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="bg-light">
                                <tr>
                                    <th class="ps-4">Judul Buku</th>
                                    <th>Pengarang</th>
                                    <th>Tanggal Pinjam</th>
                                    <th class="text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($sedangDipinjam as $pinjam)
                                <tr>
                                    <td class="ps-4">
                                        <div class="fw-bold">{{ $pinjam->buku->judul }}</div>
                                    </td>
                                    <td>{{ $pinjam->buku->pengarang }}</td>
                                    <td>
                                        <span class="badge bg-info bg-opacity-10 text-info px-3 py-2">
                                            {{ \Carbon\Carbon::parse($pinjam->tanggal_pinjam)->format('d M Y') }}
                                        </span>
                                    </td>
                                    <td class="text-center">
                                        <form method="POST" action="{{ route('siswa.pengembalian.store', $pinjam->id_transaksi) }}">
                                            @csrf
                                            <button type="submit" class="btn btn-success btn-sm px-4 shadow-sm" onclick="return confirm('Apakah kamu ingin mengembalikan buku ini?')">
                                                Kembalikan
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    @else
                    <div class="text-center py-5">
                        <p class="text-muted mb-0">Kamu tidak memiliki pinjaman buku yang aktif.</p>
                    </div>
                    @endif
                </div>
            </div>

            <div class="card shadow-sm border-0">
                <div class="card-header bg-white py-3">
                    <h5 class="fw-bold mb-0 text-muted">📜 Riwayat Peminjaman</h5>
                </div>
                <div class="card-body p-0">
                    @if($riwayat->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-sm table-hover align-middle mb-0">
                            <thead class="bg-light">
                                <tr>
                                    <th class="ps-4 py-3">Judul Buku</th>
                                    <th>Pengarang</th>
                                    <th>Tgl Pinjam</th>
                                    <th>Tgl Kembali</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($riwayat as $r)
                                <tr>
                                    <td class="ps-4 py-3 text-dark">{{ $r->buku->judul }}</td>
                                    <td class="text-muted small">{{ $r->buku->pengarang }}</td>
                                    <td class="small">{{ \Carbon\Carbon::parse($r->tanggal_pinjam)->format('d/m/Y') }}</td>
                                    <td class="small">{{ \Carbon\Carbon::parse($r->tanggal_kembali)->format('d/m/Y') }}</td>
                                    <td>
                                        <span class="badge bg-secondary bg-opacity-10 text-secondary">Dikembalikan</span>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    @else
                    <div class="text-center py-5">
                        <p class="text-muted mb-0">Belum ada riwayat peminjaman buku.</p>
                    </div>
                    @endif
                </div>
            </div>

        </div>
    </div>
</div>
@endsection