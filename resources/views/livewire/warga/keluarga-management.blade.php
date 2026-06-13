<div>
    {{-- Page Header --}}
    <x-page-header title="Kelola Keluarga" subtitle="Kelola data anggota keluarga yang tinggal bersama Anda.">
        <x-slot:actions>
            <x-button variant="primary" icon="fas fa-plus" wire:click="openCreateModal">
                Tambah Anggota
            </x-button>
        </x-slot:actions>
    </x-page-header>

    {{-- Flash Messages --}}
    @if (session('success'))
        <x-alert variant="success" title="Berhasil!" class="mb-4">
            {{ session('success') }}
        </x-alert>
    @endif

    @if (session('error'))
        <x-alert variant="danger" title="Gagal!" class="mb-4">
            {{ session('error') }}
        </x-alert>
    @endif

    <div class="modern-card">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div class="search-wrapper" style="width: 300px;">
                <input type="text" class="form-control" placeholder="Cari Nama, NIK, atau Hubungan..."
                    wire:model.live="search">
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-modern">
                <thead>
                    <tr>
                        <th style="width: 5%">No.</th>
                        <th>NIK</th>
                        <th>Nama Lengkap</th>
                        <th>Hubungan</th>
                        <th>TTL</th>
                        <th>Agama</th>
                        <th>Kontak</th>
                        <th class="text-end" style="width: 15%">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($anggotaKeluarga as $index => $anggota)
                        <tr>
                            <td class="text-muted text-center">{{ $anggotaKeluarga->firstItem() + $index }}</td>
                            <td>
                                <div class="fw-semibold text-dark-secondary">{{ $anggota->nik }}</div>
                            </td>
                            <td>
                                <div class="fw-semibold text-dark-secondary">{{ $anggota->nama }}</div>
                            </td>
                            <td>
                                <span class="badge-modern bg-light text-dark border">{{ $anggota->hubungan }}</span>
                            </td>
                            <td>
                                <div class="text-dark-secondary small">
                                    {{ $anggota->tempat_lahir }}, {{ $anggota->tanggal_lahir?->format('d M Y') }}
                                </div>
                            </td>
                            <td>
                                <div class="text-dark-secondary">{{ $anggota->agama }}</div>
                            </td>
                            <td>
                                <div class="text-dark-secondary">{{ $anggota->telepon ?: '-' }}</div>
                            </td>
                            <td class="text-end">
                                <div class="d-flex gap-1 justify-content-end">
                                    <x-action-btn-edit wire:click="openEditModal({{ $anggota->id_anggota_keluarga }})" />
                                    <x-action-btn-delete wire:click="confirmDelete({{ $anggota->id_anggota_keluarga }})" />
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center py-5">
                                <div class="text-muted">
                                    <i class="fas fa-users mb-2" style="font-size: 2.5rem; opacity: 0.7;"></i>
                                    <p class="mb-0">Belum ada data anggota keluarga yang terdaftar</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($anggotaKeluarga->hasPages())
            <div class="d-flex justify-content-end mt-4">
                {{ $anggotaKeluarga->links() }}
            </div>
        @endif
    </div>

    {{-- Create/Edit Modal --}}
    @if ($showModal)
        <div class="modal-backdrop-custom" wire:click.self="closeModal">
            <div class="modal-content-custom" wire:click.stop style="max-width: 650px;">
                <div class="modal-header-custom">
                    <h5 class="modal-title-custom">
                        <i class="fas fa-user-plus me-2 text-primary"></i>
                        {{ $editingAnggotaId ? 'Edit Anggota Keluarga' : 'Tambah Anggota Keluarga' }}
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
                                placeholder="16 Digit NIK" maxlength="16">
                            @error('nik') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('nama') is-invalid @enderror" wire:model="nama"
                                placeholder="Nama sesuai KTP">
                            @error('nama') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Hubungan Keluarga <span class="text-danger">*</span></label>
                            <select class="form-control @error('hubungan') is-invalid @enderror" wire:model="hubungan">
                                <option value="">Pilih Hubungan</option>
                                <option value="Istri">Istri</option>
                                <option value="Anak">Anak</option>
                                <option value="Suami">Suami</option>
                                <option value="Orang Tua">Orang Tua</option>
                                <option value="Mertua">Mertua</option>
                                <option value="Menantu">Menantu</option>
                                <option value="Cucu">Cucu</option>
                                <option value="Saudara">Saudara</option>
                                <option value="Lainnya">Lainnya</option>
                            </select>
                            @error('hubungan') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Nomor Telepon</label>
                            <input type="text" class="form-control @error('telepon') is-invalid @enderror" wire:model="telepon"
                                placeholder="Nomor HP Aktif (Opsional)">
                            @error('telepon') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Tempat Lahir <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('tempat_lahir') is-invalid @enderror" wire:model="tempat_lahir"
                                placeholder="Kota Kelahiran">
                            @error('tempat_lahir') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Tanggal Lahir <span class="text-danger">*</span></label>
                            <input type="date" class="form-control @error('tanggal_lahir') is-invalid @enderror" wire:model="tanggal_lahir">
                            @error('tanggal_lahir') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <div class="mb-4">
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

                    <div class="d-flex justify-content-end gap-2 pt-2 border-top">
                        <x-button type="button" variant="outline" wire:click="closeModal">Batal</x-button>
                        <x-button type="submit" variant="primary">
                            {{ $editingAnggotaId ? 'Simpan Perubahan' : 'Tambah Anggota' }}
                        </x-button>
                    </div>
                </form>
            </div>
        </div>
    @endif

    {{-- Delete Modal --}}
    <x-confirm-modal :show="$showDeleteModal" title="Konfirmasi Hapus"
        message="Apakah Anda yakin ingin menghapus data anggota keluarga ini? Tindakan ini tidak dapat dibatalkan."
        on-confirm="deleteAnggota" on-cancel="cancelDelete" variant="danger" icon="fas fa-exclamation-triangle">
        <x-slot:confirmButton>
            <i class="fas fa-trash-alt me-2"></i>Hapus Anggota
        </x-slot:confirmButton>
    </x-confirm-modal>
</div>
