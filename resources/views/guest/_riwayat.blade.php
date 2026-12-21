{{-- Partial View: riwayat peminjaman milik user --}}
<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary"><i class="fas fa-history mr-2"></i>Riwayat Peminjaman Saya</h6>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered text-sm" width="100%">
                <thead class="thead-light">
                    <tr><th>Lab</th><th>Tanggal</th><th>Keperluan</th><th>Status</th></tr>
                </thead>
                <tbody>
                    @forelse($peminjamans as $p)
                        <tr>
                            <td>{{ $p->lab->nama_lab ?? '-' }}</td>
                            <td>{{ $p->tanggal_pinjam }}</td>
                            <td>{{ $p->keperluan }}</td>
                            <td><x-status-badge :status="$p->status" /></td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="text-center text-muted">Belum ada pengajuan.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $peminjamans->links('pagination::bootstrap-4') }}
    </div>
</div>
