@extends('layouts.app')

@section('title', 'Kelola Anggota')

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
                <h3 class="fw-bold">Kelola Data Anggota</h3>
                <p class="text-muted">Manajemen data siswa dan akun akses perpustakaan.</p>
            </div>

            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @if($errors->any())
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <ul class="mb-0">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <div class="card mb-4 shadow-sm border-0">
                <div class="card-body">
                    <h5 class="card-title fw-bold mb-3">Tambah Anggota Baru</h5>
                    <form method="POST" action="{{ route('admin.anggota.store') }}">
                        @csrf
                        <div class="row g-3 mb-3">
                            <div class="col-md-2">
                                <label class="small text-muted">NIS</label>
                                <input type="number" class="form-control" name="nis" placeholder="NIS" required>
                            </div>
                            <div class="col-md-4">
                                <label class="small text-muted">Nama Lengkap</label>
                                <input type="text" class="form-control" name="nama" placeholder="Nama Lengkap" required>
                            </div>
                            <div class="col-md-2">
                                <label class="small text-muted">Kelas</label>
                                <input type="text" class="form-control" name="kelas" placeholder="X / XI / XII" required>
                            </div>
                            <div class="col-md-4">
                                <label class="small text-muted">Jurusan</label>
                                <select class="form-select" name="jurusan" required>
                                    <option value="">Pilih Jurusan</option>
                                    <option value="rpl">RPL</option>
                                    <option value="tkj">TKJ</option>
                                    <option value="tr">TR</option>
                                    <option value="tja">TJA</option>
                                </select>
                            </div>
                        </div>
                        <div class="row g-3 align-items-end">
                            <div class="col-md-5">
                                <label class="small text-muted">Username Akun</label>
                                <input type="text" class="form-control" name="username" placeholder="Username" required>
                            </div>
                            <div class="col-md-5">
                                <label class="small text-muted">Password</label>
                                <input type="password" class="form-control" name="password" placeholder="Password" required>
                            </div>
                            <div class="col-md-2">
                                <button type="submit" class="btn btn-primary w-100 shadow-sm">Simpan</button>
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
                                    <th class="ps-3">NIS</th>
                                    <th>Nama Anggota</th>
                                    <th>Kelas & Jurusan</th>
                                    <th>Username</th>
                                    <th class="text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($anggota as $a)
                                <tr class="align-middle">
                                    <td class="ps-3">{{ $a->nis }}</td>
                                    <td>
                                        <div class="fw-bold">{{ $a->nama }}</div>
                                        <small class="text-muted">ID: {{ $a->id_anggota }}</small>
                                    </td>
                                    <td>{{ $a->kelas }} {{ strtoupper($a->jurusan) }}</td>
                                    <td><span class="badge bg-light text-dark border">{{ $a->user->username }}</span></td>
                                    <td class="text-center">
                                        <button class="btn btn-sm btn-warning" data-bs-toggle="modal" data-bs-target="#edit{{ $a->id_anggota }}">Edit</button>
                                        <form action="{{ route('admin.anggota.destroy', $a->id_anggota) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('Yakin hapus anggota ini?')">Hapus</button>
                                        </form>
                                    </td>
                                </tr>

                                <div class="modal fade" id="edit{{ $a->id_anggota }}" tabindex="-1" aria-hidden="true">
                                    <div class="modal-dialog modal-dialog-centered">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title fw-bold">Edit Data Anggota</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                            </div>
                                            <form method="POST" action="{{ route('admin.anggota.update', $a->id_anggota) }}">
                                                @csrf
                                                @method('PUT')
                                                <div class="modal-body">
                                                    <div class="mb-3">
                                                        <label class="form-label">NIS</label>
                                                        <input type="number" class="form-control" name="nis" value="{{ $a->nis }}" required>
                                                    </div>
                                                    <div class="mb-3">
                                                        <label class="form-label">Nama Lengkap</label>
                                                        <input type="text" class="form-control" name="nama" value="{{ $a->nama }}" required>
                                                    </div>
                                                    <div class="row mb-3">
                                                        <div class="col-md-6">
                                                            <label class="form-label">Kelas</label>
                                                            <input type="text" class="form-control" name="kelas" value="{{ $a->kelas }}" required>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <label class="form-label">Jurusan</label>
                                                            <select class="form-select" name="jurusan" required>
                                                                <option value="rpl" {{ $a->jurusan == 'rpl' ? 'selected' : '' }}>RPL</option>
                                                                <option value="tkj" {{ $a->jurusan == 'tkj' ? 'selected' : '' }}>TKJ</option>
                                                                <option value="tr" {{ $a->jurusan == 'tr' ? 'selected' : '' }}>TR</option>
                                                                <option value="tja" {{ $a->jurusan == 'tja' ? 'selected' : '' }}>TJA</option>
                                                            </select>
                                                        </div>
                                                    </div>
                                                    <div class="mb-3">
                                                        <label class="form-label">Username</label>
                                                        <input type="text" class="form-control" name="username" value="{{ $a->user->username }}" required>
                                                    </div>
                                                    <div class="mb-0">
                                                        <label class="form-label">Password Baru</label>
                                                        <input type="password" class="form-control" name="password" placeholder="Kosongkan jika tidak diganti">
                                                        <small class="text-info">*Isi hanya jika ingin mengubah password anggota.</small>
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
                                @empty
                                <tr>
                                    <td colspan="5" class="text-center py-4 text-muted">Belum ada anggota terdaftar</td>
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