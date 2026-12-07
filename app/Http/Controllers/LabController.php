<?php

namespace App\Http\Controllers;

use App\Models\Lab;
use App\Models\LabImage;
use App\Models\Borrower;
use App\Models\User;
use Illuminate\Http\Request;

class LabController extends Controller
{
    public function index()
    {
        $labs = Lab::with('images')->get();
        $borrowers = Borrower::with(['user', 'lab'])->latest()->get();
        $users = User::all();

        return view('admin.dashboard', compact('labs', 'borrowers', 'users'));
    }

    public function labs()
    {
        $labs = Lab::with('images')->get();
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
}
