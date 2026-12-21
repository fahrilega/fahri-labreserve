@extends('layouts.app')

@section('title', 'Edit Laboratorium')

@section('content')
<div class="container my-4" style="max-width: 650px;">
    <div class="card shadow mb-4">
        <div class="card-header py-3 bg-primary text-white">
            <h6 class="m-0 font-weight-bold"><i class="fas fa-flask mr-2"></i>Edit Data Lab</h6>
        </div>
        <div class="card-body">
            <form action="{{ route('labs.update', $lab->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="form-group mb-3">
                    <label class="font-weight-bold">Nama Laboratorium</label>
                    <input type="text" name="nama_lab" class="form-control @error('nama_lab') is-invalid @enderror" value="{{ old('nama_lab', $lab->nama_lab) }}" placeholder="Contoh: Lab Jaringan">
                    @error('nama_lab')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group mb-3">
                    <label class="font-weight-bold">Kapasitas (Unit / Orang)</label>
                    <input type="number" name="kapasitas" class="form-control @error('kapasitas') is-invalid @enderror" value="{{ old('kapasitas', $lab->kapasitas) }}" placeholder="Contoh: 30">
                    @error('kapasitas')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group mb-3">
                    <label class="font-weight-bold">Fasilitas</label>
                    <textarea name="fasilitas" class="form-control @error('fasilitas') is-invalid @enderror" rows="3" placeholder="Contoh: PC Spec Tinggi, AC, Proyektor">{{ old('fasilitas', $lab->fasilitas) }}</textarea>
                    @error('fasilitas')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group mb-4">
                    <label class="font-weight-bold">Tambah Foto Lab (Bisa Lebih dari 1 Gambar)</label>
                    <input type="file" name="images[]" class="form-control-file @error('images.*') is-invalid @enderror" multiple accept="image/*">
                    <small class="form-text text-muted">Tahan tombol Ctrl saat memilih gambar untuk mengunggah beberapa foto sekaligus.</small>
                    @error('images.*')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    @foreach($lab->images as $img)
                        <div class="d-inline-block text-center mr-2 mb-2">
                            <img src="{{ asset('storage/' . $img->image_path) }}" class="rounded border" style="width:70px;height:70px;object-fit:cover;"><br>
                            <button type="submit" form="del-img-{{ $img->id }}" class="btn btn-sm btn-link text-danger p-0">Hapus</button>
                        </div>
                    @endforeach
                </div>

                <button type="submit" class="btn btn-primary btn-block">
                    <i class="fas fa-save mr-1"></i> Simpan Perubahan
                </button>
            </form>
            @foreach($lab->images as $img)
                <form id="del-img-{{ $img->id }}" action="{{ route('labs.images.destroy', $img->id) }}" method="POST" class="d-none">
                    @csrf
                    @method('DELETE')
                </form>
            @endforeach
        </div>
    </div>
</div>
@endsection
