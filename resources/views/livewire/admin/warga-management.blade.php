<div>

    {{-- Page Header --}}
    <x-page-header title="Data Warga" subtitle="Kelola informasi warga, NIK, dan akun sistem.">
        <x-slot:actions>
            <x-button variant="primary" icon="fas fa-plus" wire:click="openCreateModal">
                Tambah Warga
            </x-button>
        </x-slot:actions>
    </x-page-header>

    {{-- Flash Messages --}}
    @if (session('success'))
        <x-alert variant="success" title="Success!" class="mb-4">
            {{ session('success') }}
        </x-alert>
    @endif

    @if (session('error'))
        <x-alert variant="danger" title="Error!" class="mb-4">
            {{ session('error') }}
        </x-alert>
    @endif

    <div class="modern-card">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div class="search-wrapper" style="width: 300px;">
                <input type="text" class="form-control" placeholder="Cari NIK, NKK, atau Nama..."
                    wire:model.live="search">
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-modern">
                <thead>
                    <tr>
                        <th style="width: 5%">No.</th>
                        <th>NIK</th>
                        <th>Nama Warga</th>
                        <th>Kontak</th>
                        <th>Agama</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($wargas as $index => $warga)
                        <tr>
                            <td class="text-muted text-center">{{ $wargas->firstItem() + $index }}</td>
                            <td>
                                <div class="fw-semibold text-dark-secondary">{{ $warga->nik }}</div>
                            </td>
                            <td>
                                <div class="fw-semibold text-dark-secondary">{{ $warga->nama }}</div>
                            </td>
                            <td>
                                <div class="fw-semibold text-dark-secondary">{{ $warga->telepon }}</div>
                            </td>
                            <td>
                                <div class="fw-semibold text-dark-secondary">{{ $warga->agama }}</div>
                            </td>
                            <td class="text-end">
                                <div class="d-flex gap-1 justify-content-end">
                                    <x-action-btn-view wire:click="showDetail({{ $warga->id_warga }})" />

                                    <x-action-btn-edit wire:click="openEditModal({{ $warga->id_warga }})" />

                                    <x-action-btn-delete wire:click="confirmDelete({{ $warga->id_warga }})" />
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-4">
                                <div class="text-muted">
                                    <i class="fas fa-users mb-2" style="font-size: 2rem;"></i>
                                    <p class="mb-0">Tidak ada data warga ditemukan</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($wargas->hasPages())
            <div class="d-flex justify-content-end mt-4">
                {{ $wargas->links() }}
            </div>
        @endif
    </div>

    {{-- Create/Edit Modal --}}
    @if ($showModal)
        <div class="modal-backdrop-custom" wire:click.self="closeModal">
            <div class="modal-content-custom" wire:click.stop style="max-width: 700px;">
                <div class="modal-header-custom">
                    <h5 class="modal-title-custom">
                        {{ $editingWargaId ? 'Edit Data Warga' : 'Tambah Warga Baru' }}
                    </h5>
                    <button type="button" class="modal-close-btn" wire:click="closeModal">
                        <i class="fas fa-times"></i>
                    </button>
                </div>

                <form wire:submit="save">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">NIK <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('nik') is-invalid @enderror" wire:model="nik"
                                placeholder="16 Digit NIK">
                            @error('nik') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">NKK <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('nkk') is-invalid @enderror" wire:model="nkk"
                                placeholder="16 Digit NKK">
                            @error('nkk') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('nama') is-invalid @enderror" wire:model="nama"
                            placeholder="Nama sesuai KTP">
                        @error('nama') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Tempat Lahir <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('tempat_lahir') is-invalid @enderror"
                                wire:model="tempat_lahir" placeholder="Kota Kelahiran">
                            @error('tempat_lahir') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Tanggal Lahir <span class="text-danger">*</span></label>
                            <input type="date" class="form-control @error('tanggal_lahir') is-invalid @enderror"
                                wire:model="tanggal_lahir">
                            @error('tanggal_lahir') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Nomor Telepon <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('telepon') is-invalid @enderror"
                                wire:model="telepon" placeholder="Nomor HP/WA Aktif">
                            @error('telepon') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Agama <span class="text-danger">*</span></label>
                            <select class="form-control @error('agama') is-invalid @enderror" wire:model="agama">
                                <option value="">Pilih Agama</option>
                                <option value="Islam">Islam</option>
                                <option value="Kristen">Kristen</option>
                                <option value="Katolik">Katolik</option>
                                <option value="Hindu">Hindu</option>
                                <option value="Buddha">Buddha</option>
                                <option value="Konghucu">Konghucu</option>
                            </select>
                            @error('agama') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Alamat Lengkap <span class="text-danger">*</span></label>
                        <textarea class="form-control @error('alamat') is-invalid @enderror" wire:model="alamat" rows="2"
                            placeholder="Alamat Domisili"></textarea>
                        @error('alamat') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-4">
                        <label class="form-label">Password Akses Sistem
                            @if(!$editingWargaId) <span class="text-danger">*</span> @else <small
                            class="text-muted">(Kosongkan jika tidak ingin mengubah)</small> @endif
                        </label>
                        <input type="password" class="form-control @error('password') is-invalid @enderror"
                            wire:model="password" placeholder="Minimal 6 karakter">
                        @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <x-button type="button" variant="outline" wire:click="closeModal">Batal</x-button>
                        <x-button type="submit" variant="primary">
                            {{ $editingWargaId ? 'Simpan Perubahan' : 'Tambah Warga' }}
                        </x-button>
                    </div>
                </form>
            </div>
        </div>
    @endif

    {{-- Delete Modal --}}
    <x-confirm-modal :show="$showDeleteModal" title="Konfirmasi Hapus"
        message="Apakah Anda yakin ingin menghapus data warga ini? Semua data pengajuan dan penempatan yang terhubung juga akan terhapus secara permanen."
        on-confirm="deleteWarga" on-cancel="cancelDelete" variant="danger" icon="fas fa-exclamation-triangle">
        <x-slot:confirmButton>
            <i class="fas fa-trash-alt me-2"></i>Hapus Warga
        </x-slot:confirmButton>
    </x-confirm-modal>

    {{-- Detail Warga & Anggota Keluarga Modal --}}
    @if ($showDetailModal && $viewingWarga)
        <div class="modal-backdrop-custom" wire:click.self="closeDetailModal">
            <div class="modal-content-custom" wire:click.stop style="max-width: 850px;">
                <div class="modal-header-custom">
                    <h5 class="modal-title-custom">
                        <i class="fas fa-user-tag me-2 text-primary"></i>
                        Detail Warga & Anggota Keluarga
                    </h5>
                    <button type="button" class="modal-close-btn" wire:click="closeDetailModal">
                        <i class="fas fa-times"></i>
                    </button>
                </div>

                <div class="row g-4 mb-4">
                    {{-- Profil Warga --}}
                    <div class="col-md-5 border-end">
                        <h6 class="fw-bold mb-3 text-primary"><i class="fas fa-id-card me-2"></i>Profil Kepala Keluarga</h6>
                        <table class="table table-sm table-borderless">
                            <tr>
                                <td class="text-muted py-1" style="width: 35%">Nama</td>
                                <td class="fw-semibold py-1 text-dark-secondary">: {{ $viewingWarga->nama }}</td>
                            </tr>
                            <tr>
                                <td class="text-muted py-1">NIK</td>
                                <td class="fw-semibold py-1 text-dark-secondary">: {{ $viewingWarga->nik }}</td>
                            </tr>
                            <tr>
                                <td class="text-muted py-1">NKK</td>
                                <td class="fw-semibold py-1 text-dark-secondary">: {{ $viewingWarga->nkk }}</td>
                            </tr>
                            <tr>
                                <td class="text-muted py-1">TTL</td>
                                <td class="fw-semibold py-1 text-dark-secondary">: {{ $viewingWarga->tempat_lahir }}, {{ $viewingWarga->tanggal_lahir?->format('d M Y') }}</td>
                            </tr>
                            <tr>
                                <td class="text-muted py-1">Agama</td>
                                <td class="fw-semibold py-1 text-dark-secondary">: {{ $viewingWarga->agama }}</td>
                            </tr>
                            <tr>
                                <td class="text-muted py-1">Telepon</td>
                                <td class="fw-semibold py-1 text-dark-secondary">: {{ $viewingWarga->telepon }}</td>
                            </tr>
                            <tr>
                                <td class="text-muted py-1">Alamat</td>
                                <td class="fw-semibold py-1 text-dark-secondary">: {{ $viewingWarga->alamat }}</td>
                            </tr>
                        </table>
                    </div>

                    {{-- Anggota Keluarga --}}
                    <div class="col-md-7">
                        <h6 class="fw-bold mb-3 text-primary"><i class="fas fa-users me-2"></i>Anggota Keluarga yang Tinggal</h6>
                        <div class="table-responsive" style="max-height: 250px; overflow-y: auto;">
                            <table class="table table-sm table-modern align-middle" style="font-size: 0.85rem;">
                                <thead class="sticky-top bg-light">
                                    <tr>
                                        <th>Nama</th>
                                        <th>NIK</th>
                                        <th>Hubungan</th>
                                        <th>TTL</th>
                                        <th>Agama</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($viewingWarga->anggotaKeluarga as $anggota)
                                        <tr>
                                            <td class="fw-semibold text-dark-secondary">{{ $anggota->nama }}</td>
                                            <td>{{ $anggota->nik }}</td>
                                            <td><span class="badge-modern bg-light text-dark border">{{ $anggota->hubungan }}</span></td>
                                            <td>{{ $anggota->tempat_lahir }}, {{ $anggota->tanggal_lahir?->format('d/m/Y') }}</td>
                                            <td>{{ $anggota->agama }}</td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="5" class="text-center text-muted py-4">
                                                <i class="fas fa-users-slash d-block mb-2 text-muted" style="font-size: 1.5rem;"></i>
                                                Belum ada anggota keluarga terdaftar.
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <div class="d-flex justify-content-end pt-3 border-top">
                    <x-button type="button" variant="outline" wire:click="closeDetailModal">Tutup</x-button>
                </div>
            </div>
        </div>
    @endif
</div>
