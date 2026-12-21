@extends('layouts.app')

@section('title', 'Form Pengajuan Peminjaman Lab')

@section('content')
<div class="container my-4" style="max-width: 850px;">
    <div class="card shadow mb-4">
        <div class="card-header py-3 bg-primary text-white">
            <h6 class="m-0 font-weight-bold"><i class="fas fa-calendar-plus mr-2"></i>Form Pengajuan Peminjaman Lab</h6>
        </div>
        <div class="card-body">
            <form action="{{ route('guest.peminjaman.store') }}" method="POST">
                @csrf

                <!-- Nama Peminjam -->
                <div class="form-group mb-3">
                    <label class="font-weight-bold">Nama Peminjam</label>
                    <input type="text" name="nama_peminjam" class="form-control @error('nama_peminjam') is-invalid @enderror" value="{{ old('nama_peminjam', Auth::user()->name ?? '') }}" placeholder="Masukkan nama lengkap peminjam">
                    @error('nama_peminjam')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Pilih Laboratorium -->
                <div class="form-group mb-3">
                    <label class="font-weight-bold">Pilih Laboratorium</label>
                    <select name="lab_id" class="form-control @error('lab_id') is-invalid @enderror">
                        <option value="">-- Pilih Lab --</option>
                        @foreach($labs as $lab)
                            <option value="{{ $lab->id }}" {{ old('lab_id') == $lab->id ? 'selected' : '' }}>
                                {{ $lab->nama_lab }} (Kapasitas: {{ $lab->kapasitas }} Orang)
                            </option>
                        @endforeach
                    </select>
                    @error('lab_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Tanggal Pinjam -->
                <div class="form-group mb-3">
                    <label class="font-weight-bold">Tanggal Pinjam</label>
                    <input type="date" name="tanggal_pinjam" class="form-control @error('tanggal_pinjam') is-invalid @enderror" value="{{ old('tanggal_pinjam') }}">
                    @error('tanggal_pinjam')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Keperluan / Tujuan -->
                <div class="form-group mb-3">
                    <label class="font-weight-bold">Keperluan / Tujuan Peminjaman</label>
                    <textarea name="keperluan" class="form-control @error('keperluan') is-invalid @enderror" rows="3" placeholder="Contoh: Praktikum Pemrograman Web">{{ old('keperluan') }}</textarea>
                    @error('keperluan')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Tombol Submit -->
                <button type="submit" class="btn btn-primary btn-block w-100 shadow-sm mt-3">
                    <i class="fas fa-paper-plane mr-1"></i> Kirim Pengajuan
                </button>
            </form>
        </div>
    </div>

    <!-- Galeri Fasilitas Laboratorium (Multiple File Upload Output) -->
    <div class="card shadow mb-4">
        <div class="card-header py-3 bg-white">
            <h6 class="m-0 font-weight-bold text-primary"><i class="fas fa-images mr-2"></i>Galeri Fasilitas Laboratorium</h6>
        </div>
        <div class="card-body">
            <div class="row">
                @forelse($labs as $lab)
                    <div class="col-md-6 mb-3">
                        <div class="border rounded p-3 h-100">
                            <h6 class="font-weight-bold text-dark mb-1">{{ $lab->nama_lab }}</h6>
                            <p class="small text-muted mb-2">Kapasitas: {{ $lab->kapasitas }} Orang | {{ $lab->fasilitas }}</p>
                            <div class="d-flex flex-wrap">
                                @forelse($lab->images as $img)
                                    <img src="{{ asset('storage/' . $img->image_path) }}" alt="{{ $lab->nama_lab }}" class="rounded mr-2 mb-2 border" style="width: 90px; height: 68px; object-fit: cover;">
                                @empty
                                    <span class="text-muted small">Belum ada foto lab.</span>
                                @endforelse
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12 text-center text-muted py-2">Belum ada data laboratorium.</div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@include('guest._riwayat')
@endsection
