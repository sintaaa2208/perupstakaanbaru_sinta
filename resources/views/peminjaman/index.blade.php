@extends('layouts.app')

@section('content')
<div class="card shadow">
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <h4 class="mb-0">Laporan Seluruh Peminjaman</h4>
        <button onclick="window.print()" class="btn btn-secondary">
            Cetak Laporan
        </button>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-striped">
                <thead class="table-dark">
                    <tr>
                        <th>No</th>
                        <th>Peminjam</th>
                        <th>Buku</th>
                        <th>Tanggal Peminjaman</th>
                        <th>Tanggal Pengembalian</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($laporan as $data)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $data->user->nama_lengkap }}</td>
                        <td>{{ $data->buku->judul }}</td>
                        <td>{{ $data->tanggal_peminjaman }}</td>
                        <td>{{ $data->tanggal_pengembalian }}</td>
                        <td>{{ ucfirst($data->status_peminjaman) }}</td>
                    </tr>
                    @endforeach
                    @if($laporan->isEmpty())
                    <tr>
                        <td colspan="6" class="text-center">Belum ada data laporan.</td>
                    </tr>
                    @endif
                </tbody>
            </table>
        </div>
    </div>
</div>

<style>
    @media print {
        .navbar, .btn, .card-header button {
            display: none !important;
        }
        .card {
            border: none;
            box-shadow: none !important;
        }
    }
</style>
@endsection