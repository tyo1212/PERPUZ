@extends('layouts.app')

@section('title', 'Transaksi')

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
                <h3 class="fw-bold">Kelola Transaksi Peminjaman</h3>
                <p class="text-muted">Catat peminjaman dan pengembalian buku secara real-time.</p>
            </div>

            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if($errors->any())
                <div class="alert alert-danger alert-dismissible fade show shadow-sm" role="alert">
                    <ul class="mb-0">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <div class="card mb-4 shadow-sm border-0">
                <div class="card-body">
                    <h5 class="card-title fw-bold mb-3">Tambah Transaksi Baru</h5>
                    <form method="POST" action="{{ route('admin.transaksi.store') }}">
                        @csrf
                        <div class="row g-3">
                            <div class="col-md-3">
                                <label class="small text-muted">Pilih Anggota</label>
                                <select class="form-select" name="id_anggota" required>
                                    <option value="">-- Cari Anggota --</option>
                                    @foreach($anggota as $a)
                                        <option value="{{ $a->id_anggota }}">{{ $a->nis }} - {{ $a->nama }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label class="small text-muted">Pilih Buku</label>
                                <select class="form-select" name="id_buku" required>
                                    <option value="">-- Cari Buku --</option>
                                    @foreach($buku as $b)
                                        <option value="{{ $b->id_buku }}">{{ $b->judul }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label class="small text-muted">Waktu Pinjam</label>
                                <input type="datetime-local" class="form-control" name="tanggal_pinjam" required>
                            </div>
                            <div class="col-md-3 align-self-end">
                                <button type="submit" class="btn btn-primary w-100">Buat Pinjaman</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <div class="card shadow-sm border-0">
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0 align-middle">
                            <thead class="table-primary">
                                <tr>
                                    <th class="ps-3">ID</th>
                                    <th>Anggota</th>
                                    <th>Info Kelas</th>
                                    <th>Buku</th>
                                    <th>Pinjam</th>
                                    <th>Kembali</th>
                                    <th>Status</th>
                                    <th class="text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($transaksi as $t)
                                <tr>
                                    <td class="ps-3 text-muted">#{{ $t->id_transaksi }}</td>
                                    <td>
                                        <div class="fw-bold">{{ $t->anggota->nama }}</div>
                                        <small class="text-muted">{{ $t->anggota->nis }}</small>
                                    </td>
                                    <td>{{ $t->anggota->kelas }} - {{ strtoupper($t->anggota->jurusan) }}</td>
                                    <td class="text-wrap" style="max-width: 200px;">{{ $t->buku->judul }}</td>
                                    <td>{{ \Carbon\Carbon::parse($t->tanggal_pinjam)->format('d/m/y H:i') }}</td>
                                    <td>
                                        @if($t->tanggal_kembali)
                                           {{ \Carbon\Carbon::parse($t->tanggal_kembali)->format('d/m/y H:i') }}
                                        @else
                                            <span class="text-warning small italic">Belum kembali</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($t->tanggal_kembali)
                                            <span class="badge rounded-pill bg-success">Selesai</span>
                                        @else
                                            <span class="badge rounded-pill bg-danger">Aktif</span>
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        @if(!$t->tanggal_kembali)
                                            <button class="btn btn-sm btn-success shadow-sm" data-bs-toggle="modal" data-bs-target="#kembali{{ $t->id_transaksi }}">
                                                Proses Kembali
                                            </button>
                                        @endif
                                        <form action="{{ route('admin.transaksi.destroy', $t->id_transaksi) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('Hapus riwayat transaksi ini?')">
                                                Hapus
                                            </button>
                                        </form>
                                    </td>
                                </tr>

                                @if(!$t->tanggal_kembali)
                                <div class="modal fade" id="kembali{{ $t->id_transaksi }}" tabindex="-1" aria-hidden="true">
                                    <div class="modal-dialog modal-dialog-centered">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title fw-bold">Konfirmasi Pengembalian</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                            </div>
                                            <form method="POST" action="{{ route('admin.transaksi.update', $t->id_transaksi) }}">
                                                @csrf
                                                @method('PUT')
                                                <div class="modal-body">
                                                    <div class="bg-light p-3 rounded mb-3">
                                                        <p class="mb-1"><strong>Peminjam:</strong> {{ $t->anggota->nama }}</p>
                                                        <p class="mb-1"><strong>Buku:</strong> {{ $t->buku->judul }}</p>
                                                        <p class="mb-0"><strong>Tgl Pinjam:</strong> {{ \Carbon\Carbon::parse($t->tanggal_pinjam)->format('d F Y') }}</p>
                                                    </div>
                                                    <div class="mb-3">
                                                        <label class="form-label fw-bold">Tanggal & Waktu Pengembalian</label>
                                                        <input type="datetime-local" 
                                                               class="form-control" 
                                                               name="tanggal_kembali" 
                                                               value="{{ date('Y-m-d\TH:i') }}" 
                                                               min="{{ \Carbon\Carbon::parse($t->tanggal_pinjam)->format('Y-m-d\TH:i') }}"
                                                               required>
                                                    </div>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                                    <button type="submit" class="btn btn-success">Selesaikan Transaksi</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                                @endif

                                @empty
                                <tr>
                                    <td colspan="8" class="text-center py-5 text-muted">
                                        <div class="mb-2 fs-4">📭</div>
                                        Belum ada transaksi peminjaman.
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>
@endsection