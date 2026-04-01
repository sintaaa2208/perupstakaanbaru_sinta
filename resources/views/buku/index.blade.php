@extends('layouts.app')

@section('content')
<div class="card shadow">
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <h4 class="mb-0">Katalog Buku</h4>
        
        @if(auth()->user()->role == 'administrator' || auth()->user()->role == 'petugas')
        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#tambahBukuModal">
            Tambah Buku Baru
        </button>
        @endif
    </div>
    <div class="card-body">
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <div class="table-responsive">
            <table class="table table-bordered table-striped">
                <thead class="table-dark">
                    <tr>
                        <th>No</th>
                        <th>Judul Buku</th>
                        <th>Kategori</th>
                        <th>Penulis</th>
                        <th>Penerbit</th>
                        <th>Tahun</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($buku as $item)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td><a href="{{ route('buku.show', $item->id) }}" class="text-decoration-none fw-bold">{{ $item->judul }}</a></td>
                        <td>
                            @foreach($item->kategori_relasi as $relasi)
                                <span class="badge bg-info text-dark">{{ $relasi->kategori->nama_kategori }}</span>
                            @endforeach
                        </td>
                        <td>{{ $item->penulis }}</td>
                        <td>{{ $item->penerbit }}</td>
                        <td>{{ $item->tahun_terbit }}</td>
                        <td>
                            @if(auth()->user()->role == 'peminjam')
                            <a href="{{ route('buku.show', $item->id) }}" class="btn btn-success btn-sm">Lihat & Pinjam</a>
                            @endif

                            @if(auth()->user()->role == 'administrator' || auth()->user()->role == 'petugas')
                            <button type="button" class="btn btn-warning btn-sm" data-bs-toggle="modal" data-bs-target="#editBukuModal{{ $item->id }}">Edit</button>
                            <form action="{{ route('buku.destroy', $item->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus buku ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                            </form>
                            @endif
                        </td>
                    </tr>

                    @if(auth()->user()->role == 'administrator' || auth()->user()->role == 'petugas')
                    <div class="modal fade" id="editBukuModal{{ $item->id }}" tabindex="-1" aria-hidden="true">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title">Edit Buku</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>
                                <form action="{{ route('buku.update', $item->id) }}" method="POST">
                                    @csrf
                                    @method('PUT')
                                    <div class="modal-body">
                                        <div class="mb-3">
                                            <label>Judul Buku</label>
                                            <input type="text" name="judul" class="form-control" value="{{ $item->judul }}" required>
                                        </div>
                                        <div class="mb-3">
                                            <label>Kategori Buku (Ubah)</label>
                                            <select name="kategori_id" class="form-select">
                                                <option value="">-- Kosongkan Jika Tidak Diubah --</option>
                                                @foreach($kategori as $kat)
                                                    <option value="{{ $kat->id }}">{{ $kat->nama_kategori }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="mb-3">
                                            <label>Penulis</label>
                                            <input type="text" name="penulis" class="form-control" value="{{ $item->penulis }}" required>
                                        </div>
                                        <div class="mb-3">
                                            <label>Penerbit</label>
                                            <input type="text" name="penerbit" class="form-control" value="{{ $item->penerbit }}" required>
                                        </div>
                                        <div class="mb-3">
                                            <label>Tahun Terbit</label>
                                            <input type="number" name="tahun_terbit" class="form-control" value="{{ $item->tahun_terbit }}" required>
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
                    @endif
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

@if(auth()->user()->role == 'administrator' || auth()->user()->role == 'petugas')
<div class="modal fade" id="tambahBukuModal" tabindex="-1" aria-labelledby="tambahBukuModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="tambahBukuModalLabel">Tambah Buku Baru</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('buku.store') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label>Judul Buku</label>
                        <input type="text" name="judul" class="form-control" placeholder="Masukkan judul buku" required>
                    </div>
                    <div class="mb-3">
                        <label>Kategori Buku</label>
                        <select name="kategori_id" class="form-select" required>
                            <option value="">-- Pilih Kategori --</option>
                            @foreach($kategori as $kat)
                                <option value="{{ $kat->id }}">{{ $kat->nama_kategori }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label>Penulis</label>
                        <input type="text" name="penulis" class="form-control" placeholder="Nama penulis" required>
                    </div>
                    <div class="mb-3">
                        <label>Penerbit</label>
                        <input type="text" name="penerbit" class="form-control" placeholder="Nama penerbit" required>
                    </div>
                    <div class="mb-3">
                        <label>Tahun Terbit</label>
                        <input type="number" name="tahun_terbit" class="form-control" placeholder="Contoh: 2024" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan Buku</button>
                </div>
            </form>
            </div>
    </div>
</div>
@endif
@endsection