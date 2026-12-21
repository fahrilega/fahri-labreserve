<?php

namespace App\Http\Controllers;

use App\Models\Lab;
use App\Models\LabImage;
use App\Models\User;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;

class LabController extends Controller
{
    // Dashboard Admin
    public function dashboard()
    {
        $labs = Lab::with('images')->get();
        $users = User::all();

        return view('admin.dashboard', compact('labs', 'users'));
    }

    // Daftar Lab (Search + Pagination)
    public function index(Request $request)
    {
        $labs = Lab::with('images')
            ->when($request->search, function ($query, $search) {
                $query->where('nama_lab', 'like', "%{$search}%")
                      ->orWhere('fasilitas', 'like', "%{$search}%");
            })
            ->latest()
            ->paginate(5)
            ->withQueryString();

        return view('admin.labs', compact('labs'));
    }

    public function create()
    {
        return view('labs.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_lab'  => 'required|min:3',
            'kapasitas' => 'required|numeric',
            'fasilitas' => 'required',
            'images'    => 'nullable|array',
            'images.*'  => 'image|mimes:jpg,jpeg,png,webp|max:10240',
        ], [
            'nama_lab.required'  => 'Nama laboratorium wajib diisi!',
            'nama_lab.min'       => 'Nama lab minimal 3 karakter.',
            'kapasitas.required' => 'Kapasitas wajib diisi!',
            'kapasitas.numeric'  => 'Kapasitas harus berupa angka!',
            'fasilitas.required' => 'Fasilitas wajib diisi!',
            'images.*.image'     => 'Semua file yang diunggah harus berupa gambar!',
            'images.*.max'       => 'Ukuran tiap gambar maksimal 10MB!',
        ]);

        $lab = Lab::create([
            'nama_lab'  => $request->nama_lab,
            'kapasitas' => $request->kapasitas,
            'lokasi'    => 'Gedung Utama',
            'fasilitas' => $request->fasilitas,
        ]);

        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                $path = $image->store('labs', 'public');
                LabImage::create([
                    'lab_id'     => $lab->id,
                    'image_path' => $path,
                ]);
            }
        }

        return redirect()->route('labs.index')->with('success', 'Data Laboratorium dan foto berhasil disimpan!');
    }

    public function edit(Lab $lab)
    {
        $lab->load('images');
        return view('labs.edit', compact('lab'));
    }

    public function update(Request $request, Lab $lab)
    {
        $request->validate([
            'nama_lab'  => 'required|min:3',
            'kapasitas' => 'required|numeric',
            'fasilitas' => 'required',
            'images'    => 'nullable|array',
            'images.*'  => 'image|mimes:jpg,jpeg,png,webp|max:10240',
        ], [
            'nama_lab.required'  => 'Nama laboratorium wajib diisi!',
            'nama_lab.min'       => 'Nama lab minimal 3 karakter.',
            'kapasitas.required' => 'Kapasitas wajib diisi!',
            'kapasitas.numeric'  => 'Kapasitas harus berupa angka!',
            'fasilitas.required' => 'Fasilitas wajib diisi!',
            'images.*.image'     => 'Semua file yang diunggah harus berupa gambar!',
            'images.*.max'       => 'Ukuran tiap gambar maksimal 10MB!',
        ]);

        $lab->update($request->only('nama_lab', 'kapasitas', 'fasilitas'));

        // Tambah foto baru (upload multiple)
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                $lab->images()->create([
                    'image_path' => $image->store('labs', 'public'),
                ]);
            }
        }

        return redirect()->route('labs.index')->with('success', 'Data Laboratorium berhasil diperbarui!');
    }

    public function destroy(Lab $lab)
    {
        // Hapus file foto dari storage, record lab_images ikut terhapus (cascade)
        foreach ($lab->images as $img) {
            Storage::disk('public')->delete($img->image_path);
        }
        $lab->delete();

        return redirect()->route('labs.index')->with('success', 'Data Laboratorium berhasil dihapus!');
    }

    // Hapus satu foto lab
    public function destroyImage(LabImage $image)
    {
        Storage::disk('public')->delete($image->image_path);
        $image->delete();

        return back()->with('success', 'Foto berhasil dihapus!');
    }
}
