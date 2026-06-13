<div>
    {{-- Page Header --}}
    <x-page-header title="Dashboard Overview"
        subtitle="Selamat datang kembali! Berikut ringkasan data SIRUKUN hari ini.">
        <x-slot:actions>

            <x-button href="{{ route('admin.pengajuan') }}" variant="primary" icon="fas fa-arrow-right">
            Lihat Pengajuan
            </x-button>
        </x-slot:actions>
    </x-page-header>

    {{-- Stats Cards --}}
    <div class="row g-4 mb-4">
        <div class="col-md-6 col-lg-3">
            <x-stat-card icon="fas fa-users" label="Total Warga" value="{{ number_format($totalWarga) }}"
                variant="primary" />
        </div>
        <div class="col-md-6 col-lg-3">
            <x-stat-card icon="fas fa-home" label="Unit Rumah Dihuni" value="{{ number_format($unitRumahDihuni) }}"
                trend-value="Dari {{ number_format($totalUnitRumah) }} Total Unit" trend-direction="up"
                variant="success" />
        </div>
        <div class="col-md-6 col-lg-3">
            <x-stat-card icon="fas fa-door-open" label="Unit Rumah Tersedia"
                value="{{ number_format($unitRumahTersedia) }}" variant="info" />
        </div>
        <div class="col-md-6 col-lg-3">
            <x-stat-card icon="fas fa-clock" label="Pengajuan Menunggu" value="{{ number_format($pengajuanMenunggu) }}"
                variant="warning" />
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    {{-- Charts Section --}}
    <div class="row g-4 mb-4">
        {{-- Chart 1: Distribusi Unit Rumah --}}
        <div class="col-md-6">
            <div class="modern-card border-0 shadow-sm rounded-4 h-100" style="background: var(--bg-secondary);">
                <h5 class="card-title fw-bold mb-4" style="color: var(--text-primary);">
                    <i class="fas fa-chart-pie me-2 text-primary"></i>Distribusi Unit Rumah
                </h5>
                <div style="height: 250px;" x-data="{
                    init() {
                        let ctx = document.getElementById('adminUnitChart').getContext('2d');
                        new Chart(ctx, {
                            type: 'doughnut',
                            data: {
                                labels: ['Dihuni', 'Tersedia', 'Renovasi'],
                                datasets: [{
                                    data: [{{ $unitRumahDihuni }}, {{ $unitRumahTersedia }}, {{ $unitRumahRenovasi }}],
                                    backgroundColor: ['#ef4444', '#10b981', '#f59e0b'],
                                    borderWidth: 0
                                }]
                            },
                            options: {
                                responsive: true,
                                maintainAspectRatio: false,
                                plugins: {
                                    legend: {
                                        position: 'bottom',
                                        labels: {
                                            color: '#3D2C1E',
                                            font: {
                                                family: 'Poppins',
                                                weight: '500'
                                            }
                                        }
                                    }
                                }
                            }
                        });
                    }
                }" wire:ignore>
                    <canvas id="adminUnitChart"></canvas>
                </div>
            </div>
        </div>

        {{-- Chart 2: Status Pengajuan Warga --}}
        <div class="col-md-6">
            <div class="modern-card border-0 shadow-sm rounded-4 h-100" style="background: var(--bg-secondary);">
                <h5 class="card-title fw-bold mb-4" style="color: var(--text-primary);">
                    <i class="fas fa-chart-bar me-2 text-primary"></i>Status Pengajuan Warga
                </h5>
                <div style="height: 250px;" x-data="{
                    init() {
                        let ctx = document.getElementById('adminPengajuanChart').getContext('2d');
                        new Chart(ctx, {
                            type: 'bar',
                            data: {
                                labels: ['Menunggu', 'Disetujui', 'Ditolak'],
                                datasets: [{
                                    label: 'Jumlah Pengajuan',
                                    data: [{{ $pengajuanMenunggu }}, {{ $pengajuanDisetujui }}, {{ $pengajuanDitolak }}],
                                    backgroundColor: ['#f59e0b', '#10b981', '#ef4444'],
                                    borderRadius: 6
                                }]
                            },
                            options: {
                                responsive: true,
                                maintainAspectRatio: false,
                                plugins: {
                                    legend: {
                                        display: false
                                    }
                                },
                                scales: {
                                    y: {
                                        beginAtZero: true,
                                        ticks: {
                                            stepSize: 1,
                                            color: '#7A6B5D'
                                        },
                                        grid: {
                                            color: '#E8DFD3'
                                        }
                                    },
                                    x: {
                                        ticks: {
                                            color: '#7A6B5D'
                                        },
                                        grid: {
                                            display: false
                                        }
                                    }
                                }
                            }
                        });
                    }
                }" wire:ignore>
                    <canvas id="adminPengajuanChart"></canvas>
                </div>
            </div>
        </div>
    </div>

    {{-- Recent Pengajuan Table --}}
    <x-table-card title="Pengajuan Terbaru" view-all-href="{{ route('admin.pengajuan') }}" :headers="['Warga', 'Jenis Pengajuan', 'Status', 'Tanggal']">
        @forelse($recentPengajuan as $pengajuan)
            <tr>
                <td>
                    <div class="d-flex align-items-center">
                        @if($pengajuan->warga->foto_profil)
                            <img src="{{ asset('storage/' . $pengajuan->warga->foto_profil) }}" class="rounded-3 me-3" style="width: 36px; height: 36px; object-fit: cover;">
                        @else
                            <div class="avatar avatar-sm me-3"
                                style="background: rgba(216, 80, 46, 0.1); color: var(--primary-color); display: flex; align-items: center; justify-content: center; border-radius: 8px; width: 36px; height: 36px; font-weight: bold;">
                                {{ $pengajuan->warga->initials() }}
                            </div>
                        @endif
                        <div>
                            <strong style="color: var(--text-primary);">{{ $pengajuan->warga->nama }}</strong>
                            <div class="text-muted small" style="font-size: 0.8rem;">NIK: {{ $pengajuan->warga->nik }}</div>
                        </div>
                    </div>
                </td>
                <td>
                    <x-badge :variant="$pengajuan->jenis_pengajuan->getColor()"
                        :icon="$pengajuan->jenis_pengajuan->getIcon()">
                        {{ $pengajuan->jenis_pengajuan->getLabel() }}
                    </x-badge>
                </td>
                <td>
                    <x-badge :variant="$pengajuan->status_pengajuan->getColor()"
                        :icon="$pengajuan->status_pengajuan->getIcon()">
                        {{ $pengajuan->status_pengajuan->getLabel() }}
                    </x-badge>
                </td>
                <td class="text-muted">{{ $pengajuan->created_at->format('d M Y, H:i') }}</td>
            </tr>
        @empty
            <tr>
                <td colspan="4" class="text-center py-4 text-muted">Belum ada data pengajuan terbaru.</td>
            </tr>
        @endforelse
    </x-table-card>

    <div class="row g-4 mt-1">
        <div class="col-md-6">
            <div class="card border-0 shadow-sm rounded-4 h-100" style="background: var(--bg-secondary);">
                <div class="card-body p-4">
                    <h5 class="card-title fw-bold mb-4" style="color: var(--text-primary);">Informasi Perumahan</h5>
                    <div class="d-flex justify-content-between align-items-center mb-3 p-3 rounded-3 border"
                        style="background: var(--bg-white); border-color: var(--border-color) !important;">
                        <span class="text-muted"><i class="fas fa-building me-3"></i>Total Unit Rumah</span>
                        <span class="fw-bold fs-5" style="color: var(--text-primary);">{{ $totalUnitRumah }}</span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center mb-3 p-3 rounded-3 border"
                        style="background: var(--bg-white); border-color: var(--border-color) !important;">
                        <span class="text-muted"><i class="fas fa-check-circle text-success me-3"></i>Unit Dihuni</span>
                        <span class="fw-bold" style="color: var(--text-primary);">{{ $unitRumahDihuni }}</span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center mb-3 p-3 rounded-3 border"
                        style="background: var(--bg-white); border-color: var(--border-color) !important;">
                        <span class="text-muted"><i class="fas fa-door-open text-primary me-3"></i>Unit Tersedia</span>
                        <span class="fw-bold" style="color: var(--text-primary);">{{ $unitRumahTersedia }}</span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center p-3 rounded-3 border"
                        style="background: var(--bg-white); border-color: var(--border-color) !important;">
                        <span class="text-muted"><i class="fas fa-tools text-warning me-3"></i>Sedang Renovasi</span>
                        <span class="fw-bold" style="color: var(--text-primary);">{{ $unitRumahRenovasi }}</span>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card border-0 shadow-sm rounded-4 h-100" style="background: var(--bg-secondary);">
                <div class="card-body p-4">
                    <h5 class="card-title fw-bold mb-4" style="color: var(--text-primary);">Pintasan Admin</h5>
                    <div class="d-grid gap-3">
                        <a href="{{ route('admin.warga') }}" wire:navigate
                            class="btn text-start p-3 rounded-3 d-flex align-items-center justify-content-between border transition-all"
                            style="background: var(--bg-white); border-color: var(--border-color) !important; text-decoration: none;">
                            <div class="d-flex align-items-center">
                                <i class="fas fa-users-cog text-primary me-3 fs-5"></i>
                                <span class="fw-medium" style="color: var(--text-primary);">Kelola Data Warga</span>
                            </div>
                            <i class="fas fa-chevron-right text-muted small"></i>
                        </a>
                        <a href="{{ route('admin.unitrumah') }}" wire:navigate
                            class="btn text-start p-3 rounded-3 d-flex align-items-center justify-content-between border transition-all"
                            style="background: var(--bg-white); border-color: var(--border-color) !important; text-decoration: none;">
                            <div class="d-flex align-items-center">
                                <i class="fas fa-home text-success me-3 fs-5"></i>
                                <span class="fw-medium" style="color: var(--text-primary);">Manajemen Unit Rumah</span>
                            </div>
                            <i class="fas fa-chevron-right text-muted small"></i>
                        </a>
                        <a href="{{ route('admin.pengajuan') }}" wire:navigate
                            class="btn text-start p-3 rounded-3 d-flex align-items-center justify-content-between border transition-all"
                            style="background: var(--bg-white); border-color: var(--border-color) !important; text-decoration: none;">
                            <div class="d-flex align-items-center">
                                <i class="fas fa-file-signature text-warning me-3 fs-5"></i>
                                <span class="fw-medium" style="color: var(--text-primary);">Tinjau Pengajuan
                                    Masuk</span>
                            </div>
                            <i class="fas fa-chevron-right text-muted small"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
