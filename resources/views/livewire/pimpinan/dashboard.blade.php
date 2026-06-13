<div>
    <x-page-header title="Dashboard Pimpinan"
        subtitle="Selamat datang, {{ $pimpinan->nama }}. Berikut ringkasan data sistem SIRUKUN.">
    </x-page-header>

    <div class="row g-4 mb-4">
        {{-- Total Warga --}}
        <div class="col-sm-6 col-lg-3">
            <x-stat-card label="Total Warga" :value="$totalWarga" icon="fas fa-users" color="primary" />
        </div>

        {{-- Total Unit Rumah --}}
        <div class="col-sm-6 col-lg-3">
            <x-stat-card label="Total Unit Rumah" :value="$totalUnit" icon="fas fa-home" color="info" />
        </div>

        {{-- Unit Dihuni --}}
        <div class="col-sm-6 col-lg-3">
            <x-stat-card label="Unit Dihuni" :value="$unitDihuni" icon="fas fa-door-closed" color="success" />
        </div>

        {{-- Unit Tersedia --}}
        <div class="col-sm-6 col-lg-3">
            <x-stat-card label="Unit Tersedia" :value="$unitTersedia" icon="fas fa-door-open" color="warning" />
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    {{-- Charts Section --}}
    <div class="row g-4 mb-4">
        {{-- Chart 1: Okupansi Unit Rumah --}}
        <div class="col-md-6">
            <div class="modern-card border-0 shadow-sm rounded-4 h-100" style="background: var(--bg-secondary);">
                <h5 class="card-title fw-bold mb-4" style="color: var(--text-primary);">
                    <i class="fas fa-chart-pie me-2 text-primary"></i>Okupansi Unit Rumah Nelayan
                </h5>
                <div style="height: 250px;" x-data="{
                    init() {
                        let ctx = document.getElementById('pimpinanUnitChart').getContext('2d');
                        new Chart(ctx, {
                            type: 'doughnut',
                            data: {
                                labels: ['Dihuni', 'Tersedia', 'Renovasi'],
                                datasets: [{
                                    data: [{{ $unitDihuni }}, {{ $unitTersedia }}, {{ $unitRenovasi }}],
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
                    <canvas id="pimpinanUnitChart"></canvas>
                </div>
            </div>
        </div>

        {{-- Chart 2: Status Pengajuan Warga --}}
        <div class="col-md-6">
            <div class="modern-card border-0 shadow-sm rounded-4 h-100" style="background: var(--bg-secondary);">
                <h5 class="card-title fw-bold mb-4" style="color: var(--text-primary);">
                    <i class="fas fa-chart-bar me-2 text-primary"></i>Statistik Pengajuan Hunian
                </h5>
                <div style="height: 250px;" x-data="{
                    init() {
                        let ctx = document.getElementById('pimpinanPengajuanChart').getContext('2d');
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
                    <canvas id="pimpinanPengajuanChart"></canvas>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        {{-- Pengajuan Menunggu --}}
        <div class="col-sm-6">
            <div class="modern-card">
                <div class="d-flex align-items-center gap-3 mb-3">
                    <div class="icon-wrap"
                        style="width: 50px; height: 50px; border-radius: 14px; background: rgba(212, 148, 58, 0.1); color: var(--warning-color); display: flex; align-items: center; justify-content: center; font-size: 1.3rem;">
                        <i class="fas fa-clock"></i>
                    </div>
                    <div>
                        <h5 class="mb-0" style="color: var(--text-primary); font-weight: 600;">Pengajuan Menunggu</h5>
                        <small class="text-muted">Permohonan yang belum diproses</small>
                    </div>
                </div>
                <h2 style="color: var(--warning-color); font-weight: 700; font-size: 2.5rem;">{{ $pengajuanMenunggu }}
                </h2>
            </div>
        </div>

        {{-- Pengajuan Disetujui --}}
        <div class="col-sm-6">
            <div class="modern-card">
                <div class="d-flex align-items-center gap-3 mb-3">
                    <div class="icon-wrap"
                        style="width: 50px; height: 50px; border-radius: 14px; background: rgba(91, 168, 124, 0.1); color: var(--success-color); display: flex; align-items: center; justify-content: center; font-size: 1.3rem;">
                        <i class="fas fa-check-circle"></i>
                    </div>
                    <div>
                        <h5 class="mb-0" style="color: var(--text-primary); font-weight: 600;">Pengajuan Disetujui</h5>
                        <small class="text-muted">Total permohonan yang telah disetujui</small>
                    </div>
                </div>
                <h2 style="color: var(--success-color); font-weight: 700; font-size: 2.5rem;">{{ $pengajuanDisetujui }}
                </h2>
            </div>
        </div>
    </div>
</div>
