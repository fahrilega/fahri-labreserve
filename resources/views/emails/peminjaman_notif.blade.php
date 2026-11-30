<x-mail::message>
# Pengajuan Peminjaman Lab Berhasil Dikirim

Halo **{{ $peminjaman->nama_peminjam }}**,

Pengajuan peminjaman laboratorium Anda telah masuk ke dalam sistem kami dengan rincian berikut:

- **Laboratorium:** {{ $peminjaman->lab->nama_lab ?? 'Lab Terpilih' }}
- **Tanggal Pinjam:** {{ $peminjaman->tanggal_pinjam }}
- **Keperluan:** {{ $peminjaman->keperluan }}
- **Status Saat Ini:** {{ $peminjaman->status }}

Admin akan segera memverifikasi jadwal peminjaman Anda.

Terima kasih,<br>
{{ config('app.name') }}
</x-mail::message>
