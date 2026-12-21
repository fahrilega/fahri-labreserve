<?php

namespace App\Http\Controllers;

use App\Mail\PeminjamanNotifMail;
use App\Models\Lab;
use App\Models\Peminjaman;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;

class PeminjamanController extends Controller
{
    // Menampilkan daftar peminjaman di Halaman Admin
    // Search + Filter status + Pagination
    public function index(Request $request)
    {
        $peminjamans = Peminjaman::with('lab')
            ->when($request->search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('nama_peminjam', 'like', "%{$search}%")
                      ->orWhere('keperluan', 'like', "%{$search}%");
                });
            })
            ->when($request->status, fn ($query, $status) => $query->where('status', $status))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.peminjaman.index', compact('peminjamans'));
    }

    // ACC / Tolak peminjaman (Admin)
    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:Pending,Disetujui,Ditolak',
        ]);

        $peminjaman = Peminjaman::findOrFail($id);
        $peminjaman->update(['status' => $request->status]);

        return redirect()->route('peminjaman.index')
            ->with('success', "Status peminjaman diubah menjadi {$request->status}.");
    }

    // Menampilkan daftar peminjaman di Halaman Guest (Kebutuhan Partial View)
   public function guestIndex()
{
    // User hanya melihat peminjamannya sendiri
    $peminjamans = Peminjaman::with('lab')
        ->where('user_id', Auth::id())
        ->latest()
        ->paginate(5);
    $labs = Lab::with('images')->get();

    return view('guest.peminjaman', compact('peminjamans', 'labs'));
}

    public function create()
    {
        $labs = Lab::all();
        return view('admin.peminjaman.create', compact('labs'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'lab_id'         => 'required|exists:labs,id',
            'nama_peminjam'  => 'required|string|max:255',
            'tanggal_pinjam' => 'required|date',
            'keperluan'      => 'required|string',
        ], [
            'lab_id.required'         => 'Laboratorium wajib dipilih!',
            'nama_peminjam.required'  => 'Nama peminjam wajib diisi!',
            'tanggal_pinjam.required' => 'Tanggal pinjam wajib diisi!',
            'keperluan.required'      => 'Keperluan wajib diisi!',
        ]);

        $peminjaman = Peminjaman::create([
            'lab_id'         => $request->lab_id,
            'user_id'        => Auth::id(),
            'nama_peminjam'  => $request->nama_peminjam,
            'tanggal_pinjam' => $request->tanggal_pinjam,
            'keperluan'      => $request->keperluan,
            'status'         => 'Pending',
        ]);

        $peminjaman->load('lab');

        // Kirim Email Notifikasi Pengajuan Peminjaman Lab (Kondisi Custom)
        if (Auth::check() && Auth::user()->email) {
            Mail::to(Auth::user()->email)->send(new PeminjamanNotifMail($peminjaman));
        }

        if (Auth::check() && Auth::user()->role === 'User') {
            return redirect()->route('guest.peminjaman')->with('success', 'Pengajuan peminjaman berhasil dikirim dan notifikasi telah dikirim ke email Anda!');
        }

        return redirect()->route('peminjaman.index')->with('success', 'Data peminjaman berhasil ditambahkan!');
    }

    public function destroy($id)
    {
        $peminjaman = Peminjaman::findOrFail($id);
        $peminjaman->delete();

        return redirect()->route('peminjaman.index')->with('success', 'Data peminjaman berhasil dihapus!');
    }
}
