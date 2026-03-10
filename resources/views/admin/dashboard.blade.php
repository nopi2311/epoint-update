@extends('layouts.admin')

@section('content')

<h4 class="mb-4">Dashboard</h4>

<div class="row g-4 mb-5">

    <!-- Card Jumlah Siswa -->
    <div class="col-md-6">
        <div class="card shadow-sm border-0">
            <div class="card-body text-center">
                <h3 class="fw-bold">{{ $jmlSiswas }}</h3>
                <p class="text-muted mb-0">Jumlah Siswa</p>
            </div>
        </div>
    </div>

    <!-- Card Jumlah Pelanggar -->
    <div class="col-md-6">
        <div class="card shadow-sm border-0">
            <div class="card-body text-center">
                <h3 class="fw-bold">{{ $jmlPelanggars }}</h3>
                <p class="text-muted mb-0">Jumlah Pelanggaran</p>
            </div>
        </div>
    </div>

</div>

{{-- ================= TABEL TOP SISWA ================= --}}
<h5 class="mb-3">Top 10 Siswa Dengan Poin Tertinggi</h5>

<div class="table-responsive mb-5">
    <table class="table table-bordered table-hover bg-white">
        <thead class="table-light">
            <tr>
                <th>Foto</th>
                <th>NIS</th>
                <th>Nama</th>
                <th>Kelas</th>
                <th>No HP</th>
                <th>Poin</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($pelanggars as $pelanggar)
            <tr>
                <td>
                    <img src="{{ asset('storage/siswas/'.$pelanggar->image) }}"
                         width="60"
                         class="rounded">
                </td>
                <td>{{ $pelanggar->nis }}</td>
                <td>{{ $pelanggar->name }}</td>
                <td>{{ $pelanggar->tingkatan }} {{ $pelanggar->jurusan }} {{ $pelanggar->kelas }}</td>
                <td>{{ $pelanggar->hp }}</td>
                <td>
                    <span class="badge bg-danger">
                        {{ $pelanggar->poin_pelanggar }}
                    </span>
                </td>
                <td>
                    <a href="{{ route('pelanggar.show', $pelanggar->id) }}"
                       class="btn btn-sm btn-dark">
                       Detail
                    </a>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="7" class="text-center text-muted">
                    Data tidak ditemukan
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

{{-- ================= TABEL PELANGGARAN TERBANYAK ================= --}}
<h5 class="mb-3">Top 10 Pelanggaran Yang Sering Dilakukan</h5>

<div class="table-responsive">
    <table class="table table-bordered table-hover bg-white">
        <thead class="table-light">
            <tr>
                <th>Nama Pelanggaran</th>
                <th>Konsekuensi</th>
                <th>Poin</th>
                <th>Total</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($hitung as $hit)
            <tr>
                <td>{{ $hit->jenis }}</td>
                <td>{{ $hit->konsekuensi }}</td>
                <td>{{ $hit->poin }}</td>
                <td>
                    <span class="badge bg-primary">
                        {{ $hit->totals }}
                    </span>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="4" class="text-center text-muted">
                    Data tidak ditemukan
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

@endsection
