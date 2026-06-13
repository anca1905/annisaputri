<div>
    {{-- Page Header --}}
    <x-page-header title="Laporan Penghuni Aktif" subtitle="Pantau data warga yang saat ini menempati unit rumah nelayan.">
        <x-slot:actions>
            <x-button href="{{ route('pimpinan.laporan.penghuni.pdf', ['search' => $search, 'blok' => $filterBlok]) }}" target="_blank" variant="primary" icon="fas fa-print">
                Cetak PDF
            </x-button>
        </x-slot:actions>
    </x-page-header>

    {{-- Stats Row --}}
    <div class="row g-4 mb-4">
        <div class="col-sm-6 col-lg-4">
            <x-stat-card label="Total Penghuni Aktif" :value="$totalPenghuni" icon="fas fa-users" color="primary" />
        </div>
        <div class="col-sm-6 col-lg-4">
            <x-stat-card label="Penghuni Blok A" :value="$blokA" icon="fas fa-home" color="success" />
        </div>
        <div class="col-sm-6 col-lg-4">
            <x-stat-card label="Penghuni Blok B" :value="$blokB" icon="fas fa-home" color="info" />
        </div>
    </div>

    {{-- Data Card --}}
    <div class="modern-card">
        <div class="row g-3 mb-4">
            <div class="col-md-6">
                <input type="text" class="form-control" placeholder="Cari Nama, NIK, atau No. KK..." wire:model.live="search">
            </div>
            <div class="col-md-6">
                <select class="form-control" wire:model.live="filterBlok">
                    <option value="">Semua Blok</option>
                    <option value="A">Blok A</option>
                    <option value="B">Blok B</option>
                </select>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-modern">
                <thead>
                    <tr>
                        <th style="width: 5%">No.</th>
                        <th>Unit Rumah</th>
                        <th>Nama Kepala Keluarga</th>
                        <th>NIK / NKK</th>
                        <th>Tanggal Menempati</th>
                        <th>Jumlah Anggota Keluarga</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($penghuni as $index => $item)
                        @php
                            $warga = $item->pengajuan->warga;
                        @endphp
                        <tr>
                            <td class="text-muted text-center">{{ $penghuni->firstItem() + $index }}</td>
                            <td>
                                <span class="badge-modern bg-light text-dark border fw-bold">
                                    Blok {{ $item->unitRumah->blok }} - Nomor {{ $item->unitRumah->nomor }}
                                </span>
                            </td>
                            <td>
                                <div class="fw-semibold text-dark-secondary">{{ $warga->nama }}</div>
                                <small class="text-muted">{{ $warga->telepon ?: '-' }}</small>
                            </td>
                            <td>
                                <div class="text-dark-secondary">NIK: {{ $warga->nik }}</div>
                                <div class="text-muted small">KK: {{ $warga->nkk }}</div>
                            </td>
                            <td>
                                <div class="text-dark-secondary">{{ $item->tanggal_masuk ? $item->tanggal_masuk->format('d M Y') : '-' }}</div>
                            </td>
                            <td>
                                <span class="badge bg-primary px-3 py-1 rounded-pill" style="font-weight: 600; font-size: 0.85rem;">
                                    {{ $warga->anggotaKeluarga ? $warga->anggotaKeluarga->count() : 0 }} orang
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-5">
                                <div class="text-muted">
                                    <i class="fas fa-users-slash mb-2" style="font-size: 2.5rem; opacity: 0.7;"></i>
                                    <p class="mb-0">Tidak ada penghuni aktif ditemukan</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($penghuni->hasPages())
            <div class="d-flex justify-content-end mt-4">
                {{ $penghuni->links() }}
            </div>
        @endif
    </div>
</div>
