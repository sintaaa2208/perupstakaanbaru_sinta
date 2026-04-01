@extends('layouts.app')

@section('content')
<div class="card shadow-sm mb-4" style="border-radius: 15px; border: none;">
    <div class="card-header bg-white fw-bold">
        <i class="bi bi-filter-left"></i> Filter Data Peminjaman
    </div>
    <div class="card-body">
        <form action="{{ route('peminjaman.index') }}" method="GET">
            <div class="row align-items-end">
                <div class="col-md-3 mb-3 mb-md-0">
                    <label class="form-label small text-muted fw-bold">DARI TANGGAL</label>
                    <input type="date" name="dari_tanggal" class="form-control" value="{{ request('dari_tanggal') }}" style="border-radius: 10px;">
                </div>
                <div class="col-md-3 mb-3 mb-md-0">
                    <label class="form-label small text-muted fw-bold">SAMPAI TANGGAL</label>
                    <input type="date" name="sampai_tanggal" class="form-control" value="{{ request('sampai_tanggal') }}" style="border-radius: 10px;">
                </div>
                <div class="col-md-3 mb-3 mb-md-0">
                    <label class="form-label small text-muted fw-bold">STATUS</label>
                    <select name="status" class="form-control" style="border-radius: 10px;">
                        <option value="">Semua Status</option>
                        <option value="dipinjam" {{ request('status') == 'dipinjam' ? 'selected' : '' }}>Dipinjam</option>
                        <option value="kembali" {{ request('status') == 'kembali' ? 'selected' : '' }}>Dikembalikan</option>
                    </select>
                </div>
                <div class="col-md-3 d-flex gap-2">
                    <button type="submit" class="btn btn-primary px-3" style="border-radius: 10px;">Filter</button>
                    <a href="{{ route('peminjaman.index') }}" class="btn btn-danger px-3" style="border-radius: 10px;">Reset</a>
                    {{-- Tombol cetak bisa ditambahkan di sini jika diperlukan --}}
                </div>
            </div>
        </form>
    </div>
</div>

<div class="card shadow" style="border-radius: 15px; border: none; overflow: hidden;">
    <div class="card-header bg-white py-3">
        <h4 class="mb-0 fw-bold text-dark">Daftar Peminjaman Aktif (Admin & Petugas)</h4>
    </div>
    <div class="card-body">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>No</th>
                        <th>Nama Peminjam</th>
                        <th>Judul Buku</th>
                        <th>Tanggal Pinjam</th>
                        <th>Tenggat Kembali</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($peminjaman as $p)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td class="fw-bold">{{ $p->user->nama_lengkap }}</td>
                        <td>{{ $p->buku->judul }}</td>
                        <td>{{ $p->tanggal_peminjaman }}</td>
                        <td>{{ $p->tanggal_pengembalian }}</td>
                        <td>
                            @if($p->status_peminjaman == 'dipinjam')
                                <span class="badge rounded-pill bg-warning text-dark">Dipinjam</span>
                            @else
                                <span class="badge rounded-pill bg-success">Dikembalikan</span>
                            @endif
                        </td>
                        <td>
                            @if($p->status_peminjaman == 'dipinjam')
                            <form action="{{ route('peminjaman.kembalikan', $p->id) }}" method="POST" onsubmit="return confirm('Konfirmasi pengembalian buku dari pengguna ini?')">
                                @csrf
                                @method('PUT')
                                <button type="submit" class="btn btn-success btn-sm px-3" style="border-radius: 8px;">Tandai Kembali</button>
                            </form>
                            @else
                            <span class="text-muted small italic"><i class="bi bi-check2-circle"></i> Selesai</span>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                    
                    @if($peminjaman->isEmpty())
                    <tr>
                        <td colspan="7" class="text-center py-4 text-muted">Saat ini tidak ada data peminjaman yang sesuai filter.</td>
                    </tr>
                    @endif
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection