<div>
    {{-- Page Header --}}
    <x-page-header title="Laporan Pendaftar" subtitle="Pantau data pendaftar dan pengajuan hunian rumah nelayan.">
        <x-slot:actions>
            <x-button href="{{ route('pimpinan.laporan.pendaftar.pdf', ['search' => $search, 'status' => $filterStatus, 'jenis' => $filterJenis]) }}" target="_blank" variant="primary" icon="fas fa-print">
                Cetak PDF
            </x-button>
        </x-slot:actions>
    </x-page-header>

    {{-- Stats Row --}}
    <div class="row g-4 mb-4">
        <div class="col-sm-6 col-lg-3">
            <x-stat-card label="Total Pendaftaran" :value="$totalPendaftar" icon="fas fa-file-alt" color="primary" />
        </div>
        <div class="col-sm-6 col-lg-3">
            <x-stat-card label="Menunggu" :value="$menunggu" icon="fas fa-clock" color="warning" />
        </div>
        <div class="col-sm-6 col-lg-3">
            <x-stat-card label="Disetujui" :value="$disetujui" icon="fas fa-check-circle" color="success" />
        </div>
        <div class="col-sm-6 col-lg-3">
            <x-stat-card label="Ditolak" :value="$ditolak" icon="fas fa-times-circle" color="danger" />
        </div>
    </div>

    {{-- Data Card --}}
    <div class="modern-card">
        <div class="row g-3 mb-4">
            <div class="col-md-4">
                <input type="text" class="form-control" placeholder="Cari Nama atau NIK..." wire:model.live="search">
            </div>
            <div class="col-md-4">
                <select class="form-control" wire:model.live="filterStatus">
                    <option value="">Semua Status</option>
                    <option value="Menunggu">Menunggu</option>
                    <option value="Disetujui">Disetujui</option>
                    <option value="Ditolak">Ditolak</option>
                </select>
            </div>
            <div class="col-md-4">
                <select class="form-control" wire:model.live="filterJenis">
                    <option value="">Semua Jenis Pengajuan</option>
                    <option value="Masuk">Masuk</option>
                    <option value="Keluar">Keluar</option>
                </select>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-modern">
                <thead>
                    <tr>
                        <th style="width: 5%">No.</th>
                        <th>NIK</th>
                        <th>Nama Pendaftar</th>
                        <th>Jenis Pengajuan</th>
                        <th>Status</th>
                        <th>Tanggal Pengajuan</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pendaftar as $index => $item)
                        <tr>
                            <td class="text-muted text-center">{{ $pendaftar->firstItem() + $index }}</td>
                            <td><span class="fw-semibold text-dark-secondary">{{ $item->warga->nik }}</span></td>
                            <td>
                                <div class="fw-semibold text-dark-secondary">{{ $item->warga->nama }}</div>
                                <small class="text-muted">{{ $item->warga->telepon }}</small>
                            </td>
                            <td>
                                <x-badge :variant="$item->jenis_pengajuan->getColor()" :icon="$item->jenis_pengajuan->getIcon()">
                                    {{ $item->jenis_pengajuan->getLabel() }}
                                </x-badge>
                            </td>
                            <td>
                                <x-badge :variant="$item->status_pengajuan->getColor()" :icon="$item->status_pengajuan->getIcon()">
                                    {{ $item->status_pengajuan->getLabel() }}
                                </x-badge>
                            </td>
                            <td>
                                <div class="text-dark-secondary small">{{ $item->created_at->format('d M Y, H:i') }}</div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-5">
                                <div class="text-muted">
                                    <i class="fas fa-folder-open mb-2" style="font-size: 2.5rem; opacity: 0.7;"></i>
                                    <p class="mb-0">Tidak ada data pendaftaran ditemukan</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($pendaftar->hasPages())
            <div class="d-flex justify-content-end mt-4">
                {{ $pendaftar->links() }}
            </div>
        @endif
    </div>
</div>
