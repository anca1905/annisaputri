<div>
    {{-- Page Header --}}
    <x-page-header title="Laporan Pengganti Hunian" subtitle="Pantau data riwayat penggantian atau mutasi unit rumah nelayan.">
        <x-slot:actions>
            <x-button href="{{ route('pimpinan.laporan.pengganti.pdf', ['search' => $search, 'blok' => $filterBlok]) }}" target="_blank" variant="primary" icon="fas fa-print">
                Cetak PDF
            </x-button>
        </x-slot:actions>
    </x-page-header>

    {{-- Stats Row --}}
    <div class="row g-4 mb-4">
        <div class="col-sm-6 mx-auto">
            <x-stat-card label="Total Mutasi / Pergantian Unit" :value="$totalMutasi" icon="fas fa-exchange-alt" color="primary" />
        </div>
    </div>

    {{-- Data Card --}}
    <div class="modern-card">
        <div class="row g-3 mb-4">
            <div class="col-md-6">
                <input type="text" class="form-control" placeholder="Cari Nama Warga Lama atau Nomor Rumah..." wire:model.live="search">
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
                        <th>Penghuni Lama (Keluar)</th>
                        <th>Masa Menghuni Lama</th>
                        <th>Penghuni Baru (Pengganti)</th>
                        <th>Mulai Menghuni Baru</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($mutasi as $index => $item)
                        <tr>
                            <td class="text-muted text-center">{{ $paginator->firstItem() + $index }}</td>
                            <td>
                                <span class="badge-modern bg-light text-dark border fw-bold">
                                    Blok {{ $item['unit']->blok }} - Nomor {{ $item['unit']->nomor }}
                                </span>
                            </td>
                            <td>
                                <div class="fw-semibold text-danger">{{ $item['warga_lama']->nama }}</div>
                                <small class="text-muted">NIK: {{ $item['warga_lama']->nik }}</small>
                            </td>
                            <td>
                                <div class="text-dark-secondary small">
                                    {{ $item['tanggal_masuk_lama'] ? $item['tanggal_masuk_lama']->format('d M Y') : '-' }} s/d
                                </div>
                                <div class="text-danger small fw-semibold">
                                    {{ $item['tanggal_keluar_lama'] ? $item['tanggal_keluar_lama']->format('d M Y') : '-' }}
                                </div>
                            </td>
                            <td>
                                @if($item['warga_baru'])
                                    <div class="fw-semibold text-success">{{ $item['warga_baru']->nama }}</div>
                                    <small class="text-muted">NIK: {{ $item['warga_baru']->nik }}</small>
                                @else
                                    <span class="text-muted font-italic">Unit Kosong / Belum ada pengganti</span>
                                @endif
                            </td>
                            <td>
                                @if($item['warga_baru'])
                                    <div class="text-success small fw-semibold">
                                        {{ $item['tanggal_masuk_baru'] ? $item['tanggal_masuk_baru']->format('d M Y') : '-' }}
                                    </div>
                                @else
                                    <span class="text-muted">—</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-5">
                                <div class="text-muted">
                                    <i class="fas fa-history mb-2" style="font-size: 2.5rem; opacity: 0.7;"></i>
                                    <p class="mb-0">Tidak ada riwayat mutasi/penggantian unit</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($paginator->hasPages())
            <div class="d-flex justify-content-end mt-4">
                {{ $paginator->links() }}
            </div>
        @endif
    </div>
</div>
