<div>
    {{-- Page Header --}}
    <x-page-header title="Profile" subtitle="Kelola informasi akun Anda">
        <x-slot:actions>
            <x-badge variant="primary" icon="fas fa-user-shield">Administrator</x-badge>
        </x-slot:actions>
    </x-page-header>

    {{-- Flash Messages --}}
    @if (session('success'))
        <x-alert variant="success" title="Berhasil!" class="mb-4">
            {{ session('success') }}
        </x-alert>
    @endif

    @if (session('error'))
        <x-alert variant="danger" title="Error!" class="mb-4">
            {{ session('error') }}
        </x-alert>
    @endif

    <div class="row g-4">
        {{-- Profile Info Card --}}
        <div class="col-lg-4">
            <div class="modern-card text-center">
                <div class="position-relative d-inline-block mb-3">
                    @if($new_foto_profil)
                        <img src="{{ $new_foto_profil->temporaryUrl() }}" class="rounded-circle mx-auto border" style="width: 120px; height: 120px; object-fit: cover; display: block;">
                    @elseif(Auth::guard('admin')->user()->foto_profil)
                        <img src="{{ asset('storage/' . Auth::guard('admin')->user()->foto_profil) }}" class="rounded-circle mx-auto border" style="width: 120px; height: 120px; object-fit: cover; display: block;">
                    @else
                        <div class="user-avatar mx-auto"
                            style="width: 120px; height: 120px; font-size: 3rem; background-color: var(--primary-color); border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white;">
                            {{ Auth::guard('admin')->user()->initials() }}
                        </div>
                    @endif
                    
                    {{-- Camera Edit Button --}}
                    <label for="foto_profil_input" class="position-absolute bottom-0 end-0 rounded-circle d-flex align-items-center justify-content-center shadow-sm" style="width: 34px; height: 34px; border: 2px solid var(--bg-secondary); background: var(--primary-color); color: white; cursor: pointer; transition: background 0.2s;">
                        <i class="fas fa-camera" style="font-size: 0.85rem;"></i>
                    </label>
                    <input type="file" id="foto_profil_input" class="d-none" wire:model.live="new_foto_profil" accept="image/*">
                </div>
                @error('new_foto_profil')
                    <div class="text-danger small mt-1 mb-2">{{ $message }}</div>
                @enderror
                @if($new_foto_profil)
                    <div class="mb-3 d-flex justify-content-center gap-2">
                        <button type="button" class="btn btn-sm btn-success py-1 px-3 rounded-pill" wire:click="saveFotoProfil" wire:loading.attr="disabled">
                            <span wire:loading.remove><i class="fas fa-check me-1"></i>Simpan</span>
                            <span wire:loading><i class="fas fa-spinner fa-spin"></i></span>
                        </button>
                        <button type="button" class="btn btn-sm btn-outline-danger py-1 px-3 rounded-pill" wire:click="cancelFotoProfil" wire:loading.attr="disabled">Batal</button>
                    </div>
                @endif

                <h4 style="color: var(--text-primary); font-weight: 600;">{{ Auth::guard('admin')->user()->email }}</h4>
                <x-badge variant="primary" icon="fas fa-user-shield">Administrator</x-badge>

                <hr style="border-color: var(--border-color); margin: 1.5rem 0;">

                <div class="text-start">
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted">Bergabung</span>
                        <span
                            style="color: var(--text-primary);">{{ Auth::guard('admin')->user()->created_at->format('d M Y') }}</span>
                    </div>
                    <div class="d-flex justify-content-between">
                        <span class="text-muted">Terakhir diperbarui</span>
                        <span
                            style="color: var(--text-primary);">{{ Auth::guard('admin')->user()->updated_at->diffForHumans() }}</span>
                    </div>
                </div>
            </div>
        </div>

        {{-- Edit Profile Card --}}
        <div class="col-lg-8">
            {{-- Profile Information --}}
            <div class="modern-card mb-4">
                <div class="preview-title d-flex align-items-center gap-2">
                    <i class="fas fa-user-edit" style="color: var(--primary-color);"></i>
                    Informasi Profile
                </div>

                <form wire:submit="updateProfile">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="email" class="form-label">Email <span
                                    style="color: var(--danger-color);">*</span></label>
                            <input type="email" class="form-control @error('email') is-invalid @enderror" id="email"
                                wire:model="email" placeholder="Masukkan email">
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label for="telepon" class="form-label">Nomor WhatsApp</label>
                            <input type="text" class="form-control @error('telepon') is-invalid @enderror" id="telepon"
                                wire:model="telepon" placeholder="Masukkan nomor WhatsApp">
                            @error('telepon')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="d-flex justify-content-end mt-4">
                        <x-button type="submit" variant="primary" icon="fas fa-save">
                            Simpan Perubahan
                        </x-button>
                    </div>
                </form>
            </div>

            {{-- Change Password --}}
            <div class="modern-card">
                <div class="preview-title d-flex align-items-center justify-content-between">
                    <div class="d-flex align-items-center gap-2">
                        <i class="fas fa-lock" style="color: var(--warning-color);"></i>
                        Ubah Password
                    </div>
                    <x-button type="button" variant="{{ $showPasswordSection ? 'danger' : 'outline' }}" size="sm"
                        wire:click="togglePasswordSection">
                        {{ $showPasswordSection ? 'Batal' : 'Ubah Password' }}
                    </x-button>
                </div>

                @if($showPasswordSection)
                    <form wire:submit="updatePassword" class="mt-3">
                        <div class="row g-3">
                            <div class="col-12">
                                <label for="current_password" class="form-label">Password Saat Ini <span
                                        style="color: var(--danger-color);">*</span></label>
                                <input type="password" class="form-control @error('current_password') is-invalid @enderror"
                                    id="current_password" wire:model="current_password"
                                    placeholder="Masukkan password saat ini">
                                @error('current_password')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="password" class="form-label">Password Baru <span
                                        style="color: var(--danger-color);">*</span></label>
                                <input type="password" class="form-control @error('password') is-invalid @enderror"
                                    id="password" wire:model="password" placeholder="Masukkan password baru">
                                @error('password')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="password_confirmation" class="form-label">Konfirmasi Password <span
                                        style="color: var(--danger-color);">*</span></label>
                                <input type="password" class="form-control" id="password_confirmation"
                                    wire:model="password_confirmation" placeholder="Konfirmasi password baru">
                            </div>
                        </div>

                        <x-alert variant="info" class="mt-3">
                            <i class="fas fa-info-circle me-2"></i>
                            Password harus minimal 8 karakter dan mengandung huruf dan angka.
                        </x-alert>

                        <div class="d-flex justify-content-end mt-4">
                            <x-button type="submit" variant="warning" icon="fas fa-key">
                                Perbarui Password
                            </x-button>
                        </div>
                    </form>
                @else
                    <p class="text-muted mb-0">
                        <i class="fas fa-shield-alt me-2"></i>
                        Klik tombol "Ubah Password" untuk memperbarui password Anda.
                    </p>
                @endif
            </div>

            {{-- WhatsApp Gateway Integration --}}
            <div class="modern-card mt-4">
                <div class="preview-title d-flex align-items-center justify-content-between flex-wrap gap-2">
                    <div class="d-flex align-items-center gap-2">
                        <i class="fab fa-whatsapp" style="color: #25D366; font-size: 1.35rem;"></i>
                        Koneksi WhatsApp Gateway
                    </div>
                    <button type="button" class="btn btn-sm btn-outline-secondary py-1 px-3 rounded-pill" style="font-size: 0.8rem; border-color: var(--border-color);" wire:click="checkWhatsAppStatus">
                        <i class="fas fa-sync me-1"></i> Perbarui Status
                    </button>
                </div>

                <div class="mt-3" wire:poll.5s="checkWhatsAppStatus">
                    @if($waStatus === 'connected')
                        <div class="alert alert-success d-flex align-items-center gap-3 border-0 rounded-4 p-3" style="background-color: rgba(46, 125, 50, 0.08); color: #2E7D32;">
                            <div class="rounded-circle d-flex align-items-center justify-content-center" style="width: 45px; height: 45px; background: rgba(46, 125, 50, 0.15); flex-shrink: 0;">
                                <i class="fas fa-check-circle fa-lg"></i>
                            </div>
                            <div>
                                <h6 class="fw-bold mb-1" style="color: #2E7D32;">Terhubung dengan Sukses!</h6>
                                <p class="mb-0 small opacity-90">WhatsApp Gateway aktif dan siap digunakan untuk mengirim notifikasi keluhan warga.</p>
                            </div>
                        </div>
                        <div class="mt-3 border p-3 rounded-3 bg-light" style="border-color: var(--border-color) !important; background-color: var(--bg-light) !important;">
                            <span class="text-muted small d-block">Nomor Admin Penerima Notifikasi:</span>
                            <strong class="d-block mt-1" style="color: var(--text-primary);">{{ $telepon ?: 'Belum diatur (Silakan isi Nomor WhatsApp di atas)' }}</strong>
                        </div>
                        <div class="mt-3 d-flex justify-content-end">
                            <button type="button" class="btn btn-sm btn-danger py-2 px-4 rounded-pill" onclick="confirm('Apakah Anda yakin ingin memutuskan koneksi WhatsApp?') || event.stopImmediatePropagation()" wire:click="disconnectWhatsApp" wire:loading.attr="disabled">
                                <span wire:loading.remove><i class="fas fa-unlink me-1"></i> Putuskan Koneksi</span>
                                <span wire:loading><i class="fas fa-spinner fa-spin me-1"></i> Memproses...</span>
                            </button>
                        </div>
                    @elseif($waStatus === 'disconnected')
                        <div class="alert alert-warning d-flex align-items-center gap-3 border-0 rounded-4 p-3 mb-3" style="background-color: rgba(249, 168, 37, 0.08); color: #B27000;">
                            <div class="rounded-circle d-flex align-items-center justify-content-center" style="width: 45px; height: 45px; background: rgba(249, 168, 37, 0.15); flex-shrink: 0;">
                                <i class="fas fa-qrcode fa-lg"></i>
                            </div>
                            <div>
                                <h6 class="fw-bold mb-1" style="color: #B27000;">Menunggu Pemindaian QR Code</h6>
                                <p class="mb-0 small opacity-90">Silakan pindai QR Code di bawah dengan aplikasi WhatsApp Anda di handphone (menu Perangkat Tertaut).</p>
                            </div>
                        </div>
                        
                        @if($hasQrCode)
                            <div class="text-center p-4 border rounded-4 bg-white shadow-sm mx-auto" style="max-width: 320px; border-color: var(--border-color) !important;">
                                <img src="{{ asset('qr.png') }}?t={{ $waQrTimestamp }}" alt="WhatsApp QR Code" class="img-fluid rounded-3" style="max-width: 250px;">
                                <div class="mt-3 text-muted small">
                                    <i class="fas fa-info-circle me-1"></i> QR Code diperbarui secara real-time.
                                </div>
                            </div>
                        @else
                            <div class="text-center p-5 border border-dashed rounded-4 bg-light" style="border-color: var(--border-color) !important; background-color: var(--bg-light) !important;">
                                <div class="spinner-border text-primary mb-3" role="status" style="width: 2rem; height: 2rem;">
                                    <span class="visually-hidden">Loading...</span>
                                </div>
                                <h6 class="fw-bold text-muted mb-1">Mempersiapkan QR Code...</h6>
                                <p class="text-muted small mb-0">Pastikan WhatsApp Server sedang berjalan di backend.</p>
                            </div>
                        @endif
                    @elseif($waStatus === 'offline')
                        <div class="alert alert-danger d-flex align-items-center gap-3 border-0 rounded-4 p-3" style="background-color: rgba(198, 40, 40, 0.08); color: #C62828;">
                            <div class="rounded-circle d-flex align-items-center justify-content-center" style="width: 45px; height: 45px; background: rgba(198, 40, 40, 0.15); flex-shrink: 0;">
                                <i class="fas fa-exclamation-triangle fa-lg"></i>
                            </div>
                            <div>
                                <h6 class="fw-bold mb-1" style="color: #C62828;">WhatsApp Gateway Offline</h6>
                                <p class="mb-0 small opacity-90">Server lokal WhatsApp Gateway belum dijalankan di port 3000.</p>
                            </div>
                        </div>
                        <div class="mt-3 border p-3 rounded-3 bg-light" style="border-color: var(--border-color) !important; background-color: var(--bg-light) !important;">
                            <h6 class="fw-bold small mb-2 text-dark"><i class="fas fa-terminal me-1 text-secondary"></i> Cara Mengaktifkan Server:</h6>
                            <ol class="small mb-0 text-muted ps-3">
                                <li>Buka terminal/command prompt pada server hosting Anda.</li>
                                <li>Jalankan perintah: <code>npm run dev</code> atau <code>npm run whatsapp</code>.</li>
                                <li>Setelah server berjalan, kembali ke halaman ini dan klik <strong>Perbarui Status</strong>.</li>
                            </ol>
                        </div>
                    @else
                        <div class="text-center py-4">
                            <div class="spinner-border text-secondary" role="status" style="width: 1.5rem; height: 1.5rem;">
                                <span class="visually-hidden">Memeriksa status...</span>
                            </div>
                            <p class="text-muted small mt-2 mb-0">Memeriksa status koneksi WhatsApp Gateway...</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>