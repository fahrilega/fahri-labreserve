@extends('layouts.app')

@section('title', 'Data Laboratorium')

@section('content')
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Halaman Data Laboratorium</h1>
</div>

<div class="card shadow mb-4">
    <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
        <h6 class="m-0 font-weight-bold text-primary">
            <i class="fas fa-flask mr-2"></i>Daftar Laboratorium
        </h6>
        <a href="{{ route('labs.create') }}" class="btn btn-sm btn-primary shadow-sm">
            <i class="fas fa-plus fa-sm text-white-50 mr-1"></i> Tambah Lab Baru
        </a>
    </div>
    <div class="card-body">
        <x-search-form placeholder="Cari nama lab / fasilitas" />
        <div class="table-responsive">
            <table class="table table-bordered text-sm" width="100%" cellspacing="0">
                <thead class="thead-light">
                    <tr>
                        <th width="5%">No</th>
                        <th>Nama Lab</th>
                        <th>Kapasitas</th>
                        <th>Lokasi</th>
                        <th>Fasilitas</th>
                        <th>Foto Lab</th>
                        <th width="15%">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($labs as $lab)
                        <tr>
                            <td>{{ $labs->firstItem() + $loop->index }}</td>
                            <td>{{ $lab->nama_lab }}</td>
                            <td>{{ $lab->kapasitas }} Orang</td>
                            <td>{{ $lab->lokasi ?? 'Gedung Utama' }}</td>
                            <td>{{ $lab->fasilitas }}</td>
                            <td>
                                @forelse($lab->images as $img)
                                    <img src="{{ asset('storage/' . $img->image_path) }}" alt="Foto Lab" class="rounded mr-1 mb-1 border" style="width: 60px; height: 60px; object-fit: cover;">
                                @empty
                                    <span class="text-muted small">Belum ada foto</span>
                                @endforelse
                            </td>
                            <td>
                                <a href="{{ route('labs.edit', $lab->id) }}" class="btn btn-sm btn-warning" title="Edit"><i class="fas fa-edit"></i></a>
                                <form action="{{ route('labs.destroy', $lab->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus lab ini beserta fotonya?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-danger" title="Hapus"><i class="fas fa-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-3">Belum ada data laboratorium.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $labs->links('pagination::bootstrap-4') }}
    </div>
</div>
@endsection
