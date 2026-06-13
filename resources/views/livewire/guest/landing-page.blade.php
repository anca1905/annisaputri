<div>
    <!-- Hero Section -->
    <section class="hero" id="beranda">
        <div class="hero-bg">
            <div class="hero-shape shape-1"></div>
            <div class="hero-shape shape-2"></div>
            <div class="hero-shape shape-3"></div>
        </div>
        <div class="container hero-container">
            <div class="hero-content">
                <span class="hero-badge">
                    <i class="fas fa-home"></i>
                    Sistem Terpadu
                </span>
                <h1 class="hero-title">
                    Sistem Informasi
                    <span class="gradient-text">Rukun Warga</span> & Perumahan
                </h1>
                <p class="hero-description">
                    Kelola data warga, pendataan unit rumah, dan pengajuan hunian dengan lebih transparan, mudah, dan
                    efisien dalam satu platform terintegrasi.
                </p>
                <div class="hero-actions">
                    <a href="{{ route('login') }}" class="btn btn-primary btn-lg">
                        <i class="fas fa-sign-in-alt"></i>
                        Masuk Sistem
                    </a>
                    <a href="#layanan" class="btn btn-outline btn-lg">
                        <i class="fas fa-info-circle"></i>
                        Pelajari Lebih Lanjut
                    </a>
                </div>
            </div>
            <div class="hero-image">
                <div class="dashboard-preview">
                    <div class="preview-header">
                        <div class="preview-dots">
                            <span class="dot red"></span>
                            <span class="dot yellow"></span>
                            <span class="dot green"></span>
                        </div>
                    </div>
                    <div class="preview-content">
                        <div class="preview-sidebar">
                            <div class="sidebar-item active"></div>
                            <div class="sidebar-item"></div>
                            <div class="sidebar-item"></div>
                            <div class="sidebar-item"></div>
                        </div>
                        <div class="preview-main">
                            <div class="preview-cards">
                                <div class="preview-card card-1"></div>
                                <div class="preview-card card-2"></div>
                                <div class="preview-card card-3"></div>
                            </div>
                            <div class="preview-chart"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Galeri & Stats Section -->
    <section class="section pt-0" id="galeri" style="position: relative; z-index: 10; margin-top: -2rem;">
        <div class="container">
            <div class="section-header mb-4 animate-on-scroll" style="margin-top: 2rem;">
                <span class="section-badge">Fasilitas</span>
                <h2 class="section-title" style="font-size: 2rem;">Potret Rumah Nelayan</h2>
                <p class="section-description">
                    Lingkungan perumahan yang telah dibangun dan difasilitasi untuk kesejahteraan nelayan.
                </p>
            </div>

            <div class="gallery-grid mb-5">
                <div class="gallery-item animate-on-scroll" style="cursor: pointer;" onclick="openLightbox('{{ asset('images/gallery/rumah1.jpg') }}')">
                    <img src="{{ asset('images/gallery/rumah1.jpg') }}" alt="Rumah Nelayan 1">
                    <div class="gallery-overlay"><i class="fas fa-search-plus"></i></div>
                </div>
                <div class="gallery-item animate-on-scroll delay-100" style="cursor: pointer;" onclick="openLightbox('{{ asset('images/gallery/rumah2.jpg') }}')">
                    <img src="{{ asset('images/gallery/rumah2.jpg') }}" alt="Rumah Nelayan 2">
                    <div class="gallery-overlay"><i class="fas fa-search-plus"></i></div>
                </div>
                <div class="gallery-item animate-on-scroll delay-200" style="cursor: pointer;" onclick="openLightbox('{{ asset('images/gallery/rumah3.jpg') }}')">
                    <img src="{{ asset('images/gallery/rumah3.jpg') }}" alt="Rumah Nelayan 3">
                    <div class="gallery-overlay"><i class="fas fa-search-plus"></i></div>
                </div>
                <div class="gallery-item animate-on-scroll delay-300" style="cursor: pointer;" onclick="openLightbox('{{ asset('images/gallery/rumah4.jpg') }}')">
                    <img src="{{ asset('images/gallery/rumah4.jpg') }}" alt="Rumah Nelayan 4">
                    <div class="gallery-overlay"><i class="fas fa-search-plus"></i></div>
                </div>
            </div>

            <div class="stats-grid">
                <div class="stat-card animate-on-scroll" wire:click="redirectToFeature('unit')">
                    <div class="stat-icon" style="background: linear-gradient(135deg, #0ea5e9, #06b6d4);">
                        <i class="fas fa-building"></i>
                    </div>
                    <div class="stat-info">
                        <h3 class="stat-number">{{ number_format($stats['total_unit']) }}</h3>
                        <p class="stat-label">Total Rumah</p>
                    </div>
                </div>
                <div class="stat-card animate-on-scroll delay-100" wire:click="redirectToFeature('penempatan')">
                    <div class="stat-icon" style="background: linear-gradient(135deg, #ef4444, #f87171);">
                        <i class="fas fa-house-user"></i>
                    </div>
                    <div class="stat-info">
                        <h3 class="stat-number">{{ number_format($stats['unit_dihuni']) }}</h3>
                        <p class="stat-label">Rumah Terisi</p>
                    </div>
                </div>
                <div class="stat-card animate-on-scroll delay-200" wire:click="redirectToFeature('pengajuan')">
                    <div class="stat-icon" style="background: linear-gradient(135deg, #10b981, #34d399);">
                        <i class="fas fa-check-circle"></i>
                    </div>
                    <div class="stat-info">
                        <h3 class="stat-number">{{ number_format($stats['unit_tersedia']) }}</h3>
                        <p class="stat-label">Rumah Tersedia</p>
                    </div>
                </div>
                <div class="stat-card animate-on-scroll delay-300" wire:click="redirectToFeature('warga')">
                    <div class="stat-icon" style="background: linear-gradient(135deg, #6366f1, #8b5cf6);">
                        <i class="fas fa-users"></i>
                    </div>
                    <div class="stat-info">
                        <h3 class="stat-number">{{ number_format($stats['total_warga']) }}</h3>
                        <p class="stat-label">Total Penghuni</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Statistik Section -->
    <section class="section statistik-section" id="statistik">
        <div class="container">
            <div class="section-header animate-on-scroll">
                <span class="section-badge">Data & Statistik</span>
                <h2 class="section-title">Statistik Perumahan</h2>
                <p class="section-description">
                    Pantau data terkini perumahan nelayan secara transparan dan real-time.
                </p>
            </div>

            <div class="statistik-grid animate-on-scroll">
                <!-- Left: Donut Chart Distribusi Unit -->
                <div class="statistik-card statistik-chart-card">
                    <h3 class="statistik-card-title">
                        <i class="fas fa-chart-pie"></i>
                        Distribusi Unit Rumah
                    </h3>
                    <div class="donut-wrapper">
                        <div class="donut-chart" style="--persen-dihuni: {{ $stats['persen_dihuni'] }}; --persen-tersedia: {{ $stats['persen_tersedia'] }}; --persen-renovasi: {{ $stats['persen_renovasi'] }};">
                            <div class="donut-center">
                                <span class="donut-total">{{ number_format($stats['total_unit']) }}</span>
                                <span class="donut-label">Total Unit</span>
                            </div>
                        </div>
                        <div class="donut-legend">
                            <div class="legend-item">
                                <span class="legend-dot" style="background: #ef4444;"></span>
                                <span class="legend-text">Dihuni</span>
                                <span class="legend-value">{{ number_format($stats['unit_dihuni']) }} <small>({{ $stats['persen_dihuni'] }}%)</small></span>
                            </div>
                            <div class="legend-item">
                                <span class="legend-dot" style="background: #10b981;"></span>
                                <span class="legend-text">Tersedia</span>
                                <span class="legend-value">{{ number_format($stats['unit_tersedia']) }} <small>({{ $stats['persen_tersedia'] }}%)</small></span>
                            </div>
                            <div class="legend-item">
                                <span class="legend-dot" style="background: #f59e0b;"></span>
                                <span class="legend-text">Renovasi</span>
                                <span class="legend-value">{{ number_format($stats['unit_renovasi']) }} <small>({{ $stats['persen_renovasi'] }}%)</small></span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </section>

    <!-- Denah Section -->
    <section class="section denah-section" id="denah" x-data="{ is3d: true, zoom: 0.9, rotationZ: 0, rotationX: 50 }">
        <div class="container-fluid px-4">
            <div class="section-header animate-on-scroll">
                <span class="section-badge">Denah Interaktif</span>
                <h2 class="section-title">Denah Lokasi Rumah</h2>
                <p class="section-description">
                    Visualisasi interaktif letak unit rumah serta status hunian (Tersedia, Dihuni, Renovasi) secara real-time.
                </p>
            </div>

            <!-- Scroll Helper & Switcher Controls -->
            <div class="denah-controls mb-4 animate-on-scroll">
                <div class="d-flex justify-content-between align-items-center flex-wrap gap-3" style="max-width: 1200px; margin: 0 auto;">
                    <!-- Legend -->
                    <div class="denah-legend">
                        <div class="legend-item">
                            <span class="legend-color-box bg-success" style="background-color: #10b981 !important;"></span>
                            <span class="legend-text">Tersedia</span>
                        </div>
                        <div class="legend-item">
                            <span class="legend-color-box bg-danger" style="background-color: #ef4444 !important;"></span>
                            <span class="legend-text">Dihuni</span>
                        </div>
                        <div class="legend-item">
                            <span class="legend-color-box bg-warning" style="background-color: #f59e0b !important;"></span>
                            <span class="legend-text">Renovasi</span>
                        </div>
                    </div>

                    <!-- Scroll Guide Badge -->
                    <div class="scroll-helper-badge d-none d-md-flex align-items-center gap-2">
                        <i class="fas fa-arrows-alt-h text-primary animate-pulse"></i>
                        <span>Geser horizontal untuk melihat 100 rumah</span>
                    </div>

                    <!-- View Toggle -->
                    <div class="view-toggle-buttons">
                        <button type="button" class="btn" :class="!is3d ? 'active' : ''" @click="is3d = false">
                            <i class="fas fa-th"></i> 2D Grid
                        </button>
                        <button type="button" class="btn" :class="is3d ? 'active' : ''" @click="is3d = true">
                            <i class="fas fa-cube"></i> 3D Isometric
                        </button>
                    </div>
                </div>
            </div>

            <!-- 3D Navigation Controls -->
            <div x-show="is3d" x-transition class="d-flex justify-content-center align-items-center flex-wrap gap-4 mb-4 p-3 rounded-4 bg-light border animate-on-scroll" style="max-width: 1200px; margin: 0 auto; border: 1px solid var(--border-color) !important; background: var(--bg-white) !important; display: none;">
                <!-- Zoom Control -->
                <div class="d-flex align-items-center gap-2">
                    <span class="fw-bold small text-muted"><i class="fas fa-search-plus me-1"></i> Zoom:</span>
                    <button type="button" class="btn btn-sm btn-outline-secondary px-2 py-1" @click="zoom = Math.max(0.4, (parseFloat(zoom) - 0.1).toFixed(2))">
                        <i class="fas fa-minus fa-xs"></i>
                    </button>
                    <input type="range" min="0.4" max="1.6" step="0.05" x-model="zoom" class="form-range" style="width: 120px; height: 4px; padding: 0;">
                    <button type="button" class="btn btn-sm btn-outline-secondary px-2 py-1" @click="zoom = Math.min(1.6, (parseFloat(zoom) + 0.1).toFixed(2))">
                        <i class="fas fa-plus fa-xs"></i>
                    </button>
                    <span class="small font-monospace text-secondary" style="min-width: 35px;" x-text="Math.round(zoom * 100) + '%'"></span>
                </div>

                <!-- Rotation Z (Direction) Control -->
                <div class="d-flex align-items-center gap-2">
                    <span class="fw-bold small text-muted"><i class="fas fa-sync me-1"></i> Putar (Z):</span>
                    <button type="button" class="btn btn-sm btn-outline-secondary px-2 py-1" @click="rotationZ = 0" :class="rotationZ == 0 ? 'bg-primary text-white border-primary' : ''">
                        <i class="fas fa-arrow-up me-1"></i> Depan (0°)
                    </button>
                    <button type="button" class="btn btn-sm btn-outline-secondary px-2 py-1" @click="rotationZ = 180" :class="rotationZ == 180 ? 'bg-primary text-white border-primary' : ''">
                        <i class="fas fa-arrow-down me-1"></i> Belakang (180°)
                    </button>
                    <input type="range" min="-180" max="180" step="5" x-model="rotationZ" class="form-range" style="width: 120px; height: 4px; padding: 0;">
                    <span class="small font-monospace text-secondary" style="min-width: 45px;" x-text="rotationZ + '°'"></span>
                </div>

                <!-- Pitch X (Tilt) Control -->
                <div class="d-flex align-items-center gap-2">
                    <span class="fw-bold small text-muted"><i class="fas fa-compress-alt me-1"></i> Kemiringan (X):</span>
                    <input type="range" min="20" max="75" step="5" x-model="rotationX" class="form-range" style="width: 100px; height: 4px; padding: 0;">
                    <span class="small font-monospace text-secondary" style="min-width: 35px;" x-text="rotationX + '°'"></span>
                </div>

                <!-- Reset Button -->
                <button type="button" class="btn btn-sm btn-link text-decoration-none text-muted font-bold" @click="zoom = 0.9; rotationZ = 0; rotationX = 50">
                    <i class="fas fa-undo fa-xs me-1"></i> Reset
                </button>
            </div>

            <!-- Map Outer Container (Horizontally Scrollable) -->
            <div class="map-scroll-container animate-on-scroll" :class="is3d ? 'perspective-container' : 'flat-container'">
                <div class="map-viewport" :class="is3d ? 'is-3d' : ''" :style="is3d ? 'transform: rotateX(' + rotationX + 'deg) rotateZ(' + rotationZ + 'deg) scale(' + zoom + ');' : ''">
                    <!-- Road Top -->
                    <div class="road road-top">
                        <div class="road-line"></div>
                        <span class="road-label" :style="is3d ? 'transform: rotateZ(' + (-rotationZ) + 'deg);' : ''">Jalan Utama Utara (Blok A)</span>
                    </div>

                    <!-- Blok Grid Container -->
                    <div class="blocks-wrapper">
                        <!-- Blok A (Top row of houses facing North / up) -->
                        <div class="house-row row-blok-a">
                            @if(isset($units['A']))
                                @foreach($units['A'] as $unit)
                                    <div class="house-wrapper pointer" 
                                         wire:key="unit-a-{{ $unit->id_unit }}"
                                         wire:click="selectUnit({{ $unit->id_unit }})"
                                         title="Blok A No. {{ $unit->nomor }} ({{ $unit->status_ketersediaan->getLabel() }})">
                                        <div class="house-box status-{{ strtolower($unit->status_ketersediaan->value) }} @if($selectedUnitId === $unit->id_unit) selected @endif">
                                            <div class="house-roof"></div>
                                            <div class="house-facade" :style="is3d ? 'transform: translateZ(43px) rotateZ(' + (-rotationZ) + 'deg);' : ''">
                                                <span class="unit-number">A-{{ $unit->nomor }}</span>
                                                <i class="{{ $unit->status_ketersediaan->getIcon() }} status-icon"></i>
                                            </div>
                                            <!-- 3D Sides -->
                                            <div class="side side-left"></div>
                                            <div class="side side-right"></div>
                                            <div class="side side-front">
                                                <div class="house-window-back"></div>
                                            </div>
                                            <div class="side side-back">
                                                <div class="house-door"></div>
                                                <div class="house-window"></div>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            @endif
                        </div>

                        <!-- Spine / Back wall divider representing back-to-back layout -->
                        <div class="back-spine">
                            <div class="spine-line"></div>
                        </div>

                        <!-- Blok B (Bottom row of houses facing South / down) -->
                        <div class="house-row row-blok-b">
                            @if(isset($units['B']))
                                @foreach($units['B'] as $unit)
                                    <div class="house-wrapper pointer" 
                                         wire:key="unit-b-{{ $unit->id_unit }}"
                                         wire:click="selectUnit({{ $unit->id_unit }})"
                                         title="Blok B No. {{ $unit->nomor }} ({{ $unit->status_ketersediaan->getLabel() }})">
                                        <div class="house-box status-{{ strtolower($unit->status_ketersediaan->value) }} @if($selectedUnitId === $unit->id_unit) selected @endif">
                                            <div class="house-roof"></div>
                                            <div class="house-facade" :style="is3d ? 'transform: translateZ(43px) rotateZ(' + (-rotationZ) + 'deg);' : ''">
                                                <span class="unit-number">B-{{ $unit->nomor }}</span>
                                                <i class="{{ $unit->status_ketersediaan->getIcon() }} status-icon"></i>
                                            </div>
                                            <!-- 3D Sides -->
                                            <div class="side side-left"></div>
                                            <div class="side side-right"></div>
                                            <div class="side side-front">
                                                <div class="house-door"></div>
                                                <div class="house-window"></div>
                                            </div>
                                            <div class="side side-back">
                                                <div class="house-window-back"></div>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            @endif
                        </div>
                    </div>

                    <!-- Road Bottom -->
                    <div class="road road-bottom">
                        <div class="road-line"></div>
                        <span class="road-label" :style="is3d ? 'transform: rotateZ(' + (-rotationZ) + 'deg);' : ''">Jalan Utama Selatan (Blok B)</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="section features-section" id="layanan">
        <div class="container">
            <div class="section-header animate-on-scroll">
                <span class="section-badge">Layanan Utama</span>
                <h2 class="section-title">Solusi Terpadu Pengelolaan Perumahan</h2>
                <p class="section-description">
                    Semua fitur yang Anda butuhkan untuk manajemen rukun warga dan pendataan properti.
                </p>
            </div>
            <div class="features-grid">
                <div class="feature-card animate-on-scroll" wire:click="redirectToFeature('warga')">
                    <div class="feature-icon" style="background: linear-gradient(135deg, #6366f1, #8b5cf6);">
                        <i class="fas fa-address-card"></i>
                    </div>
                    <h3>Manajemen Warga</h3>
                    <p>Pendataan warga yang valid terintegrasi dengan NIK dan Kartu Keluarga memudahkan identifikasi
                        demografi perumahan.</p>
                </div>
                <div class="feature-card animate-on-scroll delay-100" wire:click="redirectToFeature('unit')">
                    <div class="feature-icon" style="background: linear-gradient(135deg, #0ea5e9, #06b6d4);">
                        <i class="fas fa-city"></i>
                    </div>
                    <h3>Inventori Unit Rumah</h3>
                    <p>Pemantauan real-time ketersediaan dan status setiap blok serta nomor rumah yang ada pada
                        perumahan.</p>
                </div>
                <div class="feature-card animate-on-scroll delay-200" wire:click="redirectToFeature('pengajuan')">
                    <div class="feature-icon" style="background: linear-gradient(135deg, #10b981, #34d399);">
                        <i class="fas fa-file-contract"></i>
                    </div>
                    <h3>Pengajuan Hunian</h3>
                    <p>Sistem pengajuan otomatis bagi warga yang ingin menempati atau menyewa unit, disertai tracking
                        status approval.</p>
                </div>
                <div class="feature-card animate-on-scroll delay-300" wire:click="redirectToFeature('penempatan')">
                    <div class="feature-icon" style="background: linear-gradient(135deg, #f59e0b, #fbbf24);">
                        <i class="fas fa-house-user"></i>
                    </div>
                    <h3>Riwayat Penempatan</h3>
                    <p>Mencatat secara historis penempatan unit oleh masing-masing kepala keluarga dengan rekam jejak
                        yang jelas.</p>
                </div>
                <div class="feature-card animate-on-scroll delay-400" wire:click="redirectToFeature('keamanan')">
                    <div class="feature-icon" style="background: linear-gradient(135deg, #ef4444, #f87171);">
                        <i class="fas fa-lock"></i>
                    </div>
                    <h3>Keamanan Data</h3>
                    <p>Dibangun menggunakan framework terbaru dengan keamanan tingkat tinggi yang memastikan privasi
                        dari setiap warga.</p>
                </div>
                <div class="feature-card animate-on-scroll delay-500" wire:click="redirectToFeature('akses')">
                    <div class="feature-icon" style="background: linear-gradient(135deg, #8b5cf6, #a78bfa);">
                        <i class="fas fa-mobile-alt"></i>
                    </div>
                    <h3>Akses Responsif</h3>
                    <p>Desain aplikasi yang ramah digunakan di semua perangkat. Mudah diakses melalui Smartphone maupun
                        Desktop.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="section cta-section">
        <div class="container">
            <div class="cta-card animate-on-scroll">
                <div class="cta-content">
                    <h2>Siap Bergabung dengan SIRUKUN?</h2>
                    <p>Optimalkan pengelolaan rukun warga dan perumahan Anda mulai hari ini juga.</p>
                    <div class="cta-actions">
                        <a href="{{ route('login') }}" class="btn btn-white btn-lg">
                            <i class="fas fa-sign-in-alt"></i>
                            Masuk Sekarang
                        </a>
                    </div>
                </div>
                <div class="cta-decoration">
                    <div class="decoration-circle"></div>
                    <div class="decoration-circle small"></div>
                </div>
            </div>
        </div>
    </section>

    <!-- Custom Lightbox -->
    <div id="customLightbox" class="lightbox-overlay" onclick="closeLightbox()" style="display: none;">
        <span class="lightbox-close" onclick="closeLightbox()">&times;</span>
        <div class="lightbox-content-wrapper" onclick="event.stopPropagation();">
            <img class="lightbox-content" id="lightboxImg">
        </div>
    </div>

    <!-- Selected Unit Detail Modal Wrapper -->
    <div wire:key="selected-unit-modal-container">
        @if($selectedUnit)
            <div class="modal-backdrop-custom d-flex align-items-center justify-content-center" 
                 wire:click="closeUnitDetail" 
                 wire:key="selected-unit-backdrop">
                <div class="modal-card-custom animate-modal" 
                     onclick="event.stopPropagation()" 
                     wire:key="selected-unit-card">
                    <div class="modal-card-header d-flex justify-content-between align-items-center">
                        <h4 class="modal-card-title m-0" style="font-weight: 700; color: var(--text-primary);">
                            <i class="fas fa-info-circle text-primary me-2"></i>
                            Detail Unit Rumah
                        </h4>
                        <button type="button" class="btn-close-custom" wire:click="closeUnitDetail">&times;</button>
                    </div>
                    <div class="modal-card-body" style="background: var(--bg-white);">
                        <!-- House Unit Info -->
                        <div class="unit-banner status-bg-{{ strtolower($selectedUnit->status_ketersediaan->value) }} mb-4 text-white p-3 rounded-3 d-flex align-items-center justify-content-between shadow-sm">
                            <div>
                                <span class="d-block text-uppercase font-semibold tracking-wider text-xs opacity-75" style="font-size: 0.75rem; font-weight: 600; text-transform: uppercase;">Nama Unit</span>
                                <h3 class="m-0 font-extrabold text-2xl" style="font-size: 1.5rem; font-weight: 800; margin: 0;">Blok {{ $selectedUnit->blok }} - Nomor {{ $selectedUnit->nomor }}</h3>
                            </div>
                            <div class="text-end">
                                <span class="d-block text-uppercase font-semibold tracking-wider text-xs opacity-75" style="font-size: 0.75rem; font-weight: 600; text-transform: uppercase; display: block; margin-bottom: 4px;">Status Hunian</span>
                                <span class="badge bg-white text-dark font-bold text-sm px-3 py-1 rounded-pill mt-1" style="background-color: white; color: #1e293b; font-weight: 700; padding: 4px 12px; border-radius: 50px; font-size: 0.85rem;">
                                    <i class="{{ $selectedUnit->status_ketersediaan->getIcon() }} me-1"></i>
                                    {{ $selectedUnit->status_ketersediaan->getLabel() }}
                                </span>
                            </div>
                        </div>

                        <!-- Resident Info -->
                        @if($selectedUnit->status_ketersediaan === \App\Enums\StatusKetersediaan::DIHUNI && $selectedUnit->penempatan)
                            @php
                                $warga = null;
                                if ($selectedUnit->penempatan->pengajuan && $selectedUnit->penempatan->pengajuan->warga) {
                                    $warga = $selectedUnit->penempatan->pengajuan->warga;
                                }
                            @endphp
                            @if($warga)
                                <div class="resident-card-wrapper border rounded-3 p-3 shadow-sm bg-light" style="border: 1px solid var(--border-color) !important; background-color: var(--bg-light); border-radius: 12px; padding: 1.25rem;">
                                    <h5 class="text-primary border-bottom pb-2 mb-3" style="color: var(--primary-color); border-bottom: 1px solid var(--border-color); padding-bottom: 8px; margin-bottom: 16px; font-weight: 600;">
                                        <i class="fas fa-user-tie me-2"></i>Informasi Kepala Keluarga / Penghuni
                                    </h5>
                                    <div class="row align-items-center" style="display: flex; flex-wrap: wrap; align-items: center;">
                                        <div class="col-md-4 text-center mb-3 mb-md-0" style="flex: 0 0 33.333%; max-width: 33.333%; text-align: center; padding: 0 10px;">
                                            @if($warga->foto_profil)
                                                <img src="{{ asset('storage/' . $warga->foto_profil) }}" class="img-fluid rounded-circle border shadow-sm" style="width: 110px; height: 110px; object-fit: cover; border-radius: 50%; border: 3px solid white; box-shadow: 0 4px 10px rgba(0,0,0,0.1);">
                                            @else
                                                <div class="rounded-circle border bg-secondary text-white d-flex align-items-center justify-content-center mx-auto shadow-sm" style="width: 110px; height: 110px; font-size: 2.2rem; font-weight: bold; border-radius: 50%; background: linear-gradient(135deg, #6b7280, #4b5563); color: white; display: flex; align-items: center; justify-content: center; margin: 0 auto; box-shadow: 0 4px 10px rgba(0,0,0,0.1);">
                                                    {{ $warga->initials() }}
                                                </div>
                                            @endif
                                        </div>
                                        <div class="col-md-8" style="flex: 0 0 66.666%; max-width: 66.666%; padding: 0 10px;">
                                            <table class="table table-borderless table-sm mb-0" style="width: 100%; border-collapse: collapse;">
                                                <tr>
                                                    <td class="text-muted font-medium py-1" style="width: 35%; color: var(--text-secondary); font-weight: 500; padding: 4px 0; font-size: 0.9rem;">Nama Lengkap</td>
                                                    <td class="font-semibold py-1" style="color: var(--text-primary); font-weight: 600; padding: 4px 0; font-size: 0.9rem;">: {{ $warga->nama }}</td>
                                                </tr>
                                                <tr>
                                                    <td class="text-muted font-medium py-1" style="color: var(--text-secondary); font-weight: 500; padding: 4px 0; font-size: 0.9rem;">NIK</td>
                                                    <td class="font-semibold py-1" style="color: var(--text-primary); font-weight: 600; padding: 4px 0; font-size: 0.9rem;">: {{ $warga->nik }}</td>
                                                </tr>
                                                <tr>
                                                    <td class="text-muted font-medium py-1" style="color: var(--text-secondary); font-weight: 500; padding: 4px 0; font-size: 0.9rem;">No. KK</td>
                                                    <td class="font-semibold py-1" style="color: var(--text-primary); font-weight: 600; padding: 4px 0; font-size: 0.9rem;">: {{ $warga->nkk }}</td>
                                                </tr>
                                                <tr>
                                                    <td class="text-muted font-medium py-1" style="color: var(--text-secondary); font-weight: 500; padding: 4px 0; font-size: 0.9rem;">Telepon</td>
                                                    <td class="font-semibold py-1" style="color: var(--text-primary); font-weight: 600; padding: 4px 0; font-size: 0.9rem;">: {{ $warga->telepon ?: '-' }}</td>
                                                </tr>
                                                <tr>
                                                    <td class="text-muted font-medium py-1" style="color: var(--text-secondary); font-weight: 500; padding: 4px 0; font-size: 0.9rem;">Mulai Menempati</td>
                                                    <td class="font-semibold py-1" style="color: var(--text-primary); font-weight: 600; padding: 4px 0; font-size: 0.9rem;">: {{ $selectedUnit->penempatan->tanggal_masuk ? $selectedUnit->penempatan->tanggal_masuk->format('d M Y') : '-' }}</td>
                                                </tr>
                                            </table>
                                        </div>
                                    </div>

                                    @if($warga->anggotaKeluarga && $warga->anggotaKeluarga->isNotEmpty())
                                        <div class="mt-3 border-top pt-3" style="border-top: 1px solid var(--border-color) !important;">
                                            <span class="d-block text-muted font-semibold mb-2" style="color: var(--text-secondary); font-weight: 600; font-size: 0.85rem; display: block; margin-bottom: 8px;">
                                                <i class="fas fa-users me-1 text-primary"></i> Anggota Keluarga yang Tinggal ({{ $warga->anggotaKeluarga->count() }}):
                                            </span>
                                            <div class="d-flex flex-wrap gap-2" style="display: flex; flex-wrap: wrap; gap: 8px;">
                                                @foreach($warga->anggotaKeluarga as $anggota)
                                                    <span class="badge-modern border px-2 py-1" style="background: rgba(216, 80, 46, 0.06); border: 1px solid rgba(216, 80, 46, 0.15); color: var(--primary-color); border-radius: 6px; font-size: 0.78rem; font-weight: 500; display: inline-flex; align-items: center; gap: 4px;">
                                                        <i class="fas fa-user-friends" style="font-size: 0.7rem; opacity: 0.8;"></i>
                                                        {{ $anggota->nama }} <span class="text-muted" style="font-size: 0.7rem; font-weight: 400;">({{ $anggota->hubungan }})</span>
                                                    </span>
                                                @endforeach
                                            </div>
                                        </div>
                                    @else
                                        <div class="mt-3 border-top pt-2" style="border-top: 1px dashed var(--border-color) !important;">
                                            <span class="text-muted small" style="font-size: 0.8rem; font-style: italic;">
                                                <i class="fas fa-users-slash me-1"></i> Tidak ada anggota keluarga lain terdaftar.
                                            </span>
                                        </div>
                                    @endif
                                </div>
                            @else
                                <div class="alert alert-info d-flex align-items-center" style="background-color: #eff6ff; border: 1px solid #bfdbfe; color: #1e3a8a; padding: 1rem; border-radius: 8px; display: flex; align-items: center; gap: 12px;">
                                    <i class="fas fa-info-circle fa-2x"></i>
                                    <div>
                                        Status unit terdaftar <strong>Dihuni</strong>, namun detail penghuni sedang dalam proses validasi sistem.
                                    </div>
                                </div>
                            @endif
                        @elseif($selectedUnit->status_ketersediaan === \App\Enums\StatusKetersediaan::RENOVASI)
                            <div class="alert alert-warning d-flex align-items-center" style="background-color: #fffbeb; border: 1px solid #fde68a; color: #78350f; padding: 1rem; border-radius: 8px; display: flex; align-items: center; gap: 12px;">
                                <i class="fas fa-tools fa-2x"></i>
                                <div>
                                    Unit ini sedang dalam tahap <strong>Renovasi atau Pemeliharaan</strong> berkala agar siap dihuni kembali.
                                </div>
                            </div>
                        @else
                            <div class="alert alert-success d-flex align-items-center" style="background-color: #ecfdf5; border: 1px solid #a7f3d0; color: #065f46; padding: 1rem; border-radius: 8px; display: flex; align-items: center; gap: 12px;">
                                <i class="fas fa-check-circle fa-2x"></i>
                                <div>
                                    Unit ini <strong>Tersedia</strong> untuk dihuni. Calon penghuni dapat melakukan pengajuan hunian melalui menu Pengajuan setelah masuk ke dalam sistem.
                                </div>
                            </div>
                        @endif
                    </div>
                    <div class="modal-card-footer border-top p-3 text-end bg-light rounded-bottom-3" style="border-top: 1px solid var(--border-color); padding: 1rem; text-align: right; background-color: var(--bg-light);">
                        <button type="button" class="btn btn-secondary" style="background-color: #6b7280; color: white; padding: 8px 20px; border-radius: 8px; font-weight: 600;" wire:click="closeUnitDetail">
                            Tutup
                        </button>
                    </div>
                </div>
            </div>
        @endif
    </div>

    <x-slot:styles>
        <style>
            /* Hero Section */
            .hero {
                min-height: 90vh;
                display: flex;
                align-items: center;
                position: relative;
                overflow: hidden;
                padding-top: 100px;
                padding-bottom: 50px;
            }

            .hero-bg {
                position: absolute;
                top: 0;
                left: 0;
                right: 0;
                bottom: 0;
                z-index: 0;
            }

            .hero-shape {
                position: absolute;
                border-radius: 50%;
                filter: blur(40px);
                opacity: 0.85;
            }

            .shape-1 {
                width: 600px;
                height: 600px;
                background: linear-gradient(135deg, rgba(99, 102, 241, 0.15), rgba(139, 92, 246, 0.15));
                top: -200px;
                right: -200px;
                animation: float-abstract-1 25s ease-in-out infinite alternate;
            }

            .shape-2 {
                width: 400px;
                height: 400px;
                background: linear-gradient(135deg, rgba(14, 165, 233, 0.15), rgba(6, 182, 212, 0.15));
                bottom: -100px;
                left: -100px;
                animation: float-abstract-2 30s ease-in-out infinite alternate;
            }

            .shape-3 {
                width: 300px;
                height: 300px;
                background: linear-gradient(135deg, rgba(16, 185, 129, 0.15), rgba(52, 211, 153, 0.15));
                top: 50%;
                left: 30%;
                animation: float-abstract-3 22s ease-in-out infinite alternate;
            }

            @keyframes float-abstract-1 {
                0% {
                    transform: translate(0, 0) scale(1) rotate(0deg);
                }
                33% {
                    transform: translate(60px, -80px) scale(1.15) rotate(120deg);
                }
                66% {
                    transform: translate(-40px, 40px) scale(0.9) rotate(240deg);
                }
                100% {
                    transform: translate(0, 0) scale(1) rotate(360deg);
                }
            }

            @keyframes float-abstract-2 {
                0% {
                    transform: translate(0, 0) scale(1) rotate(0deg);
                }
                25% {
                    transform: translate(-70px, 60px) scale(0.95) rotate(-90deg);
                }
                50% {
                    transform: translate(40px, -40px) scale(1.12) rotate(-180deg);
                }
                75% {
                    transform: translate(-30px, -70px) scale(0.88) rotate(-270deg);
                }
                100% {
                    transform: translate(0, 0) scale(1) rotate(-360deg);
                }
            }

            @keyframes float-abstract-3 {
                0% {
                    transform: translate(0, 0) scale(1) rotate(0deg);
                }
                50% {
                    transform: translate(80px, 50px) scale(1.2) rotate(180deg);
                }
                100% {
                    transform: translate(0, 0) scale(1) rotate(360deg);
                }
            }

            .hero-container {
                display: grid;
                grid-template-columns: 1fr 1fr;
                gap: 4rem;
                align-items: center;
                position: relative;
                z-index: 1;
            }

            .hero-badge {
                display: inline-flex;
                align-items: center;
                gap: 8px;
                background: linear-gradient(135deg, rgba(99, 102, 241, 0.1), rgba(139, 92, 246, 0.1));
                color: var(--primary-color);
                padding: 0.5rem 1rem;
                border-radius: 50px;
                font-size: 0.9rem;
                font-weight: 600;
                margin-bottom: 1.5rem;
                border: 1px solid rgba(99, 102, 241, 0.2);
            }

            .hero-title {
                font-size: 3.5rem;
                font-weight: 800;
                line-height: 1.1;
                margin-bottom: 1.5rem;
            }

            .gradient-text {
                background: linear-gradient(135deg, var(--primary-color), #8b5cf6);
                -webkit-background-clip: text;
                -webkit-text-fill-color: transparent;
                background-clip: text;
            }

            .hero-description {
                font-size: 1.25rem;
                color: var(--text-secondary);
                margin-bottom: 2rem;
                line-height: 1.7;
            }

            .hero-actions {
                display: flex;
                gap: 1rem;
                margin-bottom: 3rem;
            }

            /* Dashboard Preview styles (same as before) */
            .dashboard-preview {
                background: var(--bg-white);
                border-radius: 20px;
                box-shadow: 0 25px 80px rgba(0, 0, 0, 0.15);
                overflow: hidden;
                border: 1px solid var(--border-color);
            }

            .preview-header {
                background: linear-gradient(135deg, #1e293b, #334155);
                padding: 1rem 1.5rem;
            }

            .preview-dots {
                display: flex;
                gap: 8px;
            }

            .dot {
                width: 12px;
                height: 12px;
                border-radius: 50%;
            }

            .dot.red {
                background: #ef4444;
            }

            .dot.yellow {
                background: #f59e0b;
            }

            .dot.green {
                background: #10b981;
            }

            .preview-content {
                display: flex;
                min-height: 300px;
            }

            .preview-sidebar {
                width: 60px;
                background: #1e293b;
                padding: 1rem;
                display: flex;
                flex-direction: column;
                gap: 0.75rem;
            }

            .sidebar-item {
                height: 8px;
                background: #334155;
                border-radius: 4px;
            }

            .sidebar-item.active {
                background: var(--primary-color);
            }

            .preview-main {
                flex: 1;
                padding: 1.5rem;
                background: #f8fafc;
            }

            [data-theme="dark"] .preview-main {
                background: #0f172a;
            }

            .preview-cards {
                display: grid;
                grid-template-columns: repeat(3, 1fr);
                gap: 1rem;
                margin-bottom: 1.5rem;
            }

            .preview-card {
                height: 60px;
                border-radius: 10px;
            }

            .card-1 {
                background: linear-gradient(135deg, #6366f1, #8b5cf6);
            }

            .card-2 {
                background: linear-gradient(135deg, #0ea5e9, #06b6d4);
            }

            .card-3 {
                background: linear-gradient(135deg, #10b981, #34d399);
            }

            .preview-chart {
                height: 120px;
                background: var(--bg-white);
                border-radius: 10px;
                border: 1px solid var(--border-color);
            }

            /* Stats Grid */
            .stats-grid {
                display: grid;
                grid-template-columns: repeat(4, 1fr);
                gap: 1.5rem;
                position: relative;
                z-index: 10;
                margin-top: -2rem;
            }

            .stat-card {
                background: var(--bg-white);
                padding: 1.5rem;
                border-radius: 16px;
                box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
                border: 1px solid var(--border-color);
                display: flex;
                align-items: center;
                gap: 1.2rem;
                cursor: pointer;
                transition: transform 0.4s cubic-bezier(0.16, 1, 0.3, 1), box-shadow 0.4s cubic-bezier(0.16, 1, 0.3, 1), border-color 0.4s cubic-bezier(0.16, 1, 0.3, 1);
            }

            .stat-card:hover {
                transform: translateY(-8px) scale(1.02);
                border-color: var(--primary-color);
                box-shadow: 0 20px 40px rgba(216, 80, 46, 0.12);
            }

            .stat-icon {
                width: 50px;
                height: 50px;
                border-radius: 12px;
                display: flex;
                align-items: center;
                justify-content: center;
                color: white;
                font-size: 1.3rem;
                flex-shrink: 0;
            }

            .stat-info {
                display: flex;
                flex-direction: column;
            }

            .stat-number {
                font-size: 1.5rem;
                font-weight: 700;
                color: var(--text-primary);
                line-height: 1.2;
            }

            .stat-label {
                font-size: 0.85rem;
                color: var(--text-secondary);
                margin: 0;
            }

            /* Gallery Grid */
            .gallery-grid {
                display: grid;
                grid-template-columns: repeat(4, 1fr);
                gap: 1.5rem;
                margin-bottom: 3rem;
            }

            .gallery-item {
                position: relative;
                border-radius: 16px;
                overflow: hidden;
                aspect-ratio: 4 / 3;
                box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
                border: 2px solid white;
            }

            .gallery-item img {
                width: 100%;
                height: 100%;
                object-fit: cover;
                transition: transform 0.5s ease;
            }

            .gallery-item .gallery-overlay {
                position: absolute;
                top: 0;
                left: 0;
                right: 0;
                bottom: 0;
                background: rgba(0, 0, 0, 0.4);
                display: flex;
                align-items: center;
                justify-content: center;
                opacity: 0;
                transition: opacity 0.3s ease;
                z-index: 2;
            }

            .gallery-item .gallery-overlay i {
                color: white;
                font-size: 2.5rem;
                transform: scale(0.5);
                transition: transform 0.3s ease;
            }

            .gallery-item:hover img {
                transform: scale(1.05);
            }

            .gallery-item:hover .gallery-overlay {
                opacity: 1;
            }

            .gallery-item:hover .gallery-overlay i {
                transform: scale(1);
            }

            /* Section Header */
            .section-header {
                text-align: center;
                max-width: 700px;
                margin: 0 auto 4rem;
            }

            .section-badge {
                display: inline-block;
                background: linear-gradient(135deg, rgba(99, 102, 241, 0.1), rgba(139, 92, 246, 0.1));
                color: var(--primary-color);
                padding: 0.5rem 1.25rem;
                border-radius: 50px;
                font-size: 0.85rem;
                font-weight: 600;
                margin-bottom: 1rem;
                text-transform: uppercase;
                letter-spacing: 1px;
            }

            .section-title {
                font-size: 2.5rem;
                font-weight: 700;
                margin-bottom: 1rem;
            }

            .section-description {
                font-size: 1.15rem;
                color: var(--text-secondary);
            }

            /* ===== Statistik Section ===== */
            .statistik-section {
                background: var(--bg-light);
                position: relative;
                overflow: hidden;
            }

            .statistik-section::before {
                content: '';
                position: absolute;
                width: 500px;
                height: 500px;
                background: radial-gradient(circle, rgba(99, 102, 241, 0.06) 0%, transparent 70%);
                top: -150px;
                right: -150px;
                border-radius: 50%;
                pointer-events: none;
            }

            .statistik-grid {
                display: grid;
                grid-template-columns: 1fr;
                gap: 2rem;
                margin-bottom: 2rem;
                max-width: 600px;
                margin-left: auto;
                margin-right: auto;
            }

            .statistik-card {
                background: var(--bg-white);
                border-radius: 20px;
                padding: 2rem;
                border: 1px solid var(--border-color);
                box-shadow: 0 10px 40px rgba(0, 0, 0, 0.04);
                transition: all 0.3s ease;
            }

            .statistik-card:hover {
                box-shadow: 0 20px 60px rgba(0, 0, 0, 0.08);
                transform: translateY(-4px);
            }

            .statistik-card-title {
                font-size: 1.1rem;
                font-weight: 700;
                color: var(--text-primary);
                margin-bottom: 1.5rem;
                display: flex;
                align-items: center;
                gap: 0.6rem;
            }

            .statistik-card-title i {
                color: var(--primary-color);
                font-size: 1rem;
            }

            /* Donut Chart */
            .donut-wrapper {
                display: flex;
                align-items: center;
                gap: 2rem;
            }

            .donut-chart {
                width: 180px;
                height: 180px;
                border-radius: 50%;
                background: conic-gradient(
                    #ef4444 0deg calc(var(--persen-dihuni) * 3.6deg),
                    #10b981 calc(var(--persen-dihuni) * 3.6deg) calc((var(--persen-dihuni) + var(--persen-tersedia)) * 3.6deg),
                    #f59e0b calc((var(--persen-dihuni) + var(--persen-tersedia)) * 3.6deg) calc((var(--persen-dihuni) + var(--persen-tersedia) + var(--persen-renovasi)) * 3.6deg),
                    var(--border-color) calc((var(--persen-dihuni) + var(--persen-tersedia) + var(--persen-renovasi)) * 3.6deg) 360deg
                );
                position: relative;
                flex-shrink: 0;
                box-shadow: 0 8px 30px rgba(239, 68, 68, 0.15);
                animation: donutAppear 0.8s ease-out;
            }

            @keyframes donutAppear {
                from {
                    transform: scale(0.7) rotate(-90deg);
                    opacity: 0;
                }
                to {
                    transform: scale(1) rotate(0deg);
                    opacity: 1;
                }
            }

            .donut-center {
                position: absolute;
                top: 50%;
                left: 50%;
                transform: translate(-50%, -50%);
                width: 120px;
                height: 120px;
                border-radius: 50%;
                background: var(--bg-white);
                display: flex;
                flex-direction: column;
                align-items: center;
                justify-content: center;
                box-shadow: inset 0 2px 10px rgba(0, 0, 0, 0.05);
            }

            .donut-total {
                font-size: 2rem;
                font-weight: 800;
                color: var(--text-primary);
                line-height: 1;
            }

            .donut-label {
                font-size: 0.75rem;
                color: var(--text-secondary);
                font-weight: 500;
                margin-top: 2px;
            }

            .donut-legend {
                display: flex;
                flex-direction: column;
                gap: 1rem;
                flex: 1;
            }

            .legend-item {
                display: flex;
                align-items: center;
                gap: 0.75rem;
            }

            .legend-dot {
                width: 12px;
                height: 12px;
                border-radius: 4px;
                flex-shrink: 0;
            }

            .legend-text {
                font-size: 0.9rem;
                color: var(--text-secondary);
                flex: 1;
            }

            .legend-value {
                font-size: 0.95rem;
                font-weight: 700;
                color: var(--text-primary);
            }

            .legend-value small {
                font-weight: 500;
                color: var(--text-secondary);
                font-size: 0.8rem;
            }

            /* Quick Cards */
            .statistik-quick-grid {
                display: grid;
                grid-template-columns: repeat(3, 1fr);
                gap: 1.5rem;
            }

            .quick-card {
                background: var(--bg-white);
                border-radius: 16px;
                padding: 1.5rem;
                border: 1px solid var(--border-color);
                display: flex;
                align-items: center;
                gap: 1rem;
                position: relative;
                overflow: hidden;
                transition: all 0.3s ease;
                box-shadow: 0 4px 20px rgba(0, 0, 0, 0.03);
            }

            .quick-card:hover {
                transform: translateY(-4px);
                box-shadow: 0 12px 40px rgba(0, 0, 0, 0.08);
            }

            .quick-card-icon {
                width: 48px;
                height: 48px;
                border-radius: 12px;
                display: flex;
                align-items: center;
                justify-content: center;
                color: white;
                font-size: 1.2rem;
                flex-shrink: 0;
            }

            .quick-card-info {
                display: flex;
                flex-direction: column;
                z-index: 1;
            }

            .quick-card-number {
                font-size: 1.5rem;
                font-weight: 800;
                color: var(--text-primary);
                line-height: 1.2;
            }

            .quick-card-label {
                font-size: 0.82rem;
                color: var(--text-secondary);
                font-weight: 500;
            }

            .quick-card-accent {
                position: absolute;
                top: -30px;
                right: -30px;
                width: 90px;
                height: 90px;
                border-radius: 50%;
                opacity: 0.08;
            }

            /* Features Grid */
            .features-section {
                background: var(--bg-light);
            }

            .features-grid {
                display: grid;
                grid-template-columns: repeat(3, 1fr);
                gap: 2rem;
            }

            .feature-card {
                background: var(--bg-white);
                padding: 2.5rem;
                border-radius: 16px;
                transition: all 0.3s ease;
                border: 1px solid var(--border-color);
            }

            .feature-card:hover {
                transform: translateY(-5px);
                box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
            }

            .feature-icon {
                width: 60px;
                height: 60px;
                border-radius: 14px;
                display: flex;
                align-items: center;
                justify-content: center;
                margin-bottom: 1.5rem;
            }

            .feature-icon i {
                font-size: 1.5rem;
                color: white;
            }

            .feature-card h3 {
                font-size: 1.25rem;
                font-weight: 600;
                margin-bottom: 0.75rem;
                color: var(--text-primary);
            }

            .feature-card p {
                color: var(--text-secondary);
                font-size: 0.95rem;
                line-height: 1.6;
            }

            /* CTA Section */
            .cta-section {
                background: var(--bg-white);
                padding-bottom: 8rem;
            }

            .cta-card {
                background: linear-gradient(135deg, #6366f1, #8b5cf6);
                border-radius: 24px;
                padding: 4rem;
                position: relative;
                overflow: hidden;
            }

            .cta-content {
                position: relative;
                z-index: 1;
                text-align: center;
                max-width: 600px;
                margin: 0 auto;
            }

            .cta-content h2 {
                font-size: 2.5rem;
                font-weight: 700;
                color: white;
                margin-bottom: 1rem;
            }

            .cta-content p {
                font-size: 1.15rem;
                color: rgba(255, 255, 255, 0.8);
                margin-bottom: 2rem;
            }

            .cta-actions {
                display: flex;
                justify-content: center;
                gap: 1rem;
            }

            .btn-white {
                background: white;
                color: #6366f1;
            }

            .btn-white:hover {
                background: #f8fafc;
                transform: translateY(-2px);
                box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
            }

            .cta-decoration {
                position: absolute;
                top: 0;
                right: 0;
                bottom: 0;
                width: 50%;
            }

            .decoration-circle {
                position: absolute;
                border-radius: 50%;
                background: rgba(255, 255, 255, 0.1);
            }

            .decoration-circle:first-child {
                width: 400px;
                height: 400px;
                right: -100px;
                top: -100px;
            }

            .decoration-circle.small {
                width: 200px;
                height: 200px;
                right: 50px;
                bottom: -50px;
            }

            /* Responsive */
            @media (max-width: 1024px) {
                .hero-container {
                    grid-template-columns: 1fr;
                    text-align: center;
                }

                .hero-actions {
                    justify-content: center;
                }

                .hero-image {
                    max-width: 600px;
                    margin: 0 auto;
                }

                .stats-grid {
                    grid-template-columns: repeat(2, 1fr);
                }

                .gallery-grid {
                    grid-template-columns: repeat(2, 1fr);
                }

                .features-grid {
                    grid-template-columns: repeat(2, 1fr);
                }

                .statistik-grid {
                    grid-template-columns: 1fr;
                }

                .donut-wrapper {
                    flex-direction: column;
                    align-items: center;
                    text-align: center;
                }

                .donut-legend {
                    flex-direction: row;
                    flex-wrap: wrap;
                    justify-content: center;
                    gap: 1rem 2rem;
                }
            }

            @media (max-width: 768px) {
                .hero-title {
                    font-size: 2.5rem;
                }

                .stats-grid {
                    grid-template-columns: 1fr;
                }

                .gallery-grid {
                    grid-template-columns: 1fr;
                }

                .features-grid {
                    grid-template-columns: 1fr;
                }

                .cta-card {
                    padding: 3rem 2rem;
                }

                .cta-content h2 {
                    font-size: 2rem;
                }

                .lightbox-content {
                    width: 95%;
                }

                .statistik-quick-grid {
                    grid-template-columns: 1fr;
                }

                .donut-chart {
                    width: 150px;
                    height: 150px;
                }

                .donut-center {
                    width: 100px;
                    height: 100px;
                }

                .donut-total {
                    font-size: 1.5rem;
                }
            }

            /* Custom Lightbox Styles */
            .lightbox-overlay {
                position: fixed;
                z-index: 2000;
                top: 0;
                left: 0;
                width: 100%;
                height: 100%;
                background-color: rgba(0, 0, 0, 0.85);
                display: flex;
                align-items: center;
                justify-content: center;
                backdrop-filter: blur(5px);
            }

            .lightbox-content-wrapper {
                position: relative;
                max-width: 90%;
                max-height: 90vh;
                display: flex;
                justify-content: center;
                align-items: center;
            }

            .lightbox-content {
                max-width: 100%;
                max-height: 90vh;
                border-radius: 8px;
                box-shadow: 0 10px 40px rgba(0,0,0,0.5);
                object-fit: contain;
                animation: zoomIn 0.3s ease;
            }

            @keyframes zoomIn {
                from { transform: scale(0.9); opacity: 0; }
                to { transform: scale(1); opacity: 1; }
            }

            .lightbox-close {
                position: absolute;
                top: 20px;
                right: 30px;
                color: #f1f1f1;
                font-size: 40px;
                font-weight: bold;
                cursor: pointer;
                transition: 0.2s;
                z-index: 2001;
            }

            .lightbox-close:hover,
            .lightbox-close:focus {
                color: var(--primary-color);
                text-decoration: none;
                cursor: pointer;
            }

            /* Scroll Animation Styles */
            .animate-on-scroll {
                opacity: 0;
                transform: translateY(30px);
                transition: opacity 0.8s cubic-bezier(0.16, 1, 0.3, 1), transform 0.8s cubic-bezier(0.16, 1, 0.3, 1);
            }

            .animate-on-scroll.animated {
                opacity: 1;
                transform: translateY(0);
            }

            /* Staggered Delay for Grid Items */
            .delay-100 { transition-delay: 100ms; }
            .delay-200 { transition-delay: 200ms; }
            .delay-300 { transition-delay: 300ms; }
            .delay-400 { transition-delay: 400ms; }
            .delay-500 { transition-delay: 500ms; }
            .delay-600 { transition-delay: 600ms; }

            /* Enhanced Hover Effects for Clickable Feature Cards */
            .feature-card {
                cursor: pointer;
                transition: transform 0.4s cubic-bezier(0.16, 1, 0.3, 1), box-shadow 0.4s cubic-bezier(0.16, 1, 0.3, 1), border-color 0.4s cubic-bezier(0.16, 1, 0.3, 1);
            }

            .feature-card:hover {
                transform: translateY(-8px) scale(1.02);
                border-color: var(--primary-color);
                box-shadow: 0 20px 40px rgba(216, 80, 46, 0.12);
            }

            /* ===== Denah Section Styles ===== */
            .denah-section {
                background: var(--bg-white);
                padding: 6rem 0;
                position: relative;
                overflow: hidden;
                border-top: 1px solid var(--border-color);
            }

            [data-theme="dark"] .denah-section {
                background: #251810;
            }

            .denah-legend {
                display: flex;
                gap: 1.5rem;
                align-items: center;
            }

            .legend-item {
                display: flex;
                align-items: center;
                gap: 8px;
            }

            .legend-color-box {
                width: 16px;
                height: 16px;
                border-radius: 4px;
                display: inline-block;
            }

            .legend-text {
                font-size: 0.9rem;
                font-weight: 600;
                color: var(--text-secondary);
            }

            .scroll-helper-badge {
                background: var(--bg-light);
                border: 1px solid var(--border-color);
                padding: 6px 14px;
                border-radius: 50px;
                font-size: 0.82rem;
                font-weight: 600;
                color: var(--text-secondary);
            }

            .animate-pulse {
                animation: pulse 2s cubic-bezier(0.4, 0, 0.6, 1) infinite;
            }

            @keyframes pulse {
                0%, 100% { opacity: 1; }
                50% { opacity: .5; }
            }

            .view-toggle-buttons {
                background: var(--bg-light);
                padding: 4px;
                border-radius: 12px;
                display: flex;
                gap: 4px;
                border: 1px solid var(--border-color);
            }

            .view-toggle-buttons .btn {
                border: none;
                border-radius: 8px;
                padding: 8px 18px;
                font-size: 0.85rem;
                font-weight: 700;
                transition: all 0.2s ease;
                color: var(--text-secondary);
                background: transparent;
                cursor: pointer;
                display: inline-flex;
                align-items: center;
                gap: 6px;
            }

            .view-toggle-buttons .btn.active {
                background: var(--primary-color);
                color: white;
                box-shadow: 0 4px 12px rgba(216, 80, 46, 0.2);
            }

            /* Map Scroll Container */
            .map-scroll-container {
                width: 100%;
                overflow-x: auto;
                overflow-y: hidden;
                padding: 4rem 1.5rem;
                border-radius: 20px;
                scroll-behavior: smooth;
                margin-top: 1.5rem;
            }

            .map-scroll-container::-webkit-scrollbar {
                height: 8px;
            }

            .map-scroll-container::-webkit-scrollbar-track {
                background: var(--bg-light);
                border-radius: 10px;
            }

            .map-scroll-container::-webkit-scrollbar-thumb {
                background: rgba(216, 80, 46, 0.3);
                border-radius: 10px;
            }

            .map-scroll-container::-webkit-scrollbar-thumb:hover {
                background: var(--primary-color);
            }

            /* Flat & Perspective Containers */
            .flat-container {
                perspective: none;
            }

            .perspective-container {
                perspective: 2500px;
            }

            /* Map Viewport */
            .map-viewport {
                width: 5450px;
                background: linear-gradient(135deg, #dcfce7 0%, #bbf7d0 100%);
                border-radius: 24px;
                padding: 80px 40px;
                position: relative;
                transition: transform 0.6s cubic-bezier(0.16, 1, 0.3, 1), background-color 0.6s;
                border: 2px dashed rgba(216, 80, 46, 0.25);
            }

            [data-theme="dark"] .map-viewport {
                background: linear-gradient(135deg, #1b2c1f 0%, #0d1e12 100%);
                border-color: rgba(216, 80, 46, 0.2);
            }

            /* 3D Viewport transformation */
            .map-viewport.is-3d {
                transform: rotateX(50deg) rotateZ(-12deg) scale(0.9);
                box-shadow: 0 45px 100px rgba(0, 0, 0, 0.15);
                background-color: #f0fdf4;
                background-image: 
                    radial-gradient(#bbf7d0 1.5px, transparent 1.5px), 
                    radial-gradient(#bbf7d0 1.5px, transparent 1.5px);
                background-size: 24px 24px;
                background-position: 0 0, 12px 12px;
                transform-style: preserve-3d;
                border: 2px solid #bbf7d0;
            }

            [data-theme="dark"] .map-viewport.is-3d {
                background-color: #064e3b;
                background-image: 
                    radial-gradient(#15803d 1.5px, transparent 1.5px), 
                    radial-gradient(#15803d 1.5px, transparent 1.5px);
                background-size: 24px 24px;
                background-position: 0 0, 12px 12px;
                box-shadow: 0 45px 100px rgba(0, 0, 0, 0.45);
                border-color: #15803d;
            }

            /* Road Styles */
            .road {
                background: #334155;
                height: 56px;
                border-radius: 14px;
                position: relative;
                display: flex;
                align-items: center;
                justify-content: center;
                box-shadow: inset 0 2px 10px rgba(0,0,0,0.4), 0 4px 15px rgba(0,0,0,0.1);
                border: 1px solid #475569;
            }

            [data-theme="dark"] .road {
                background: #0f172a;
                border-color: #1e293b;
            }

            .road-line {
                position: absolute;
                left: 0;
                right: 0;
                height: 2px;
                border-top: 3px dashed #fbbf24; /* yellow center line */
                opacity: 0.65;
            }

            .road-label {
                color: #f8fafc;
                font-size: 0.85rem;
                font-weight: 800;
                text-transform: uppercase;
                letter-spacing: 2px;
                z-index: 1;
                background: rgba(30, 41, 59, 0.85);
                padding: 4px 16px;
                border-radius: 6px;
                box-shadow: 0 4px 10px rgba(0,0,0,0.2);
                border: 1px solid rgba(255, 255, 255, 0.1);
            }

            /* Wrapper for Rows and Spine */
            .blocks-wrapper {
                margin: 60px 0;
                display: flex;
                flex-direction: column;
                gap: 0px;
                position: relative;
            }

            .is-3d .blocks-wrapper,
            .is-3d .house-row,
            .is-3d .house-wrapper {
                transform-style: preserve-3d;
            }

            /* House Rows */
            .house-row {
                display: flex;
                gap: 20px;
                justify-content: space-between;
                padding: 20px 0;
                position: relative;
                z-index: 10;
            }

            /* Central spine wall representing back-to-back layout */
            .back-spine {
                height: 16px;
                position: relative;
                display: flex;
                align-items: center;
                margin: 4px 0;
            }

            .spine-line {
                position: absolute;
                left: 0;
                right: 0;
                height: 12px;
                background: linear-gradient(to bottom, #059669, #047857); /* Lush green hedge */
                border-radius: 6px;
                box-shadow: 0 4px 8px rgba(0,0,0,0.15);
                border: 1px solid #064e3b;
                z-index: 5;
            }

            [data-theme="dark"] .spine-line {
                background: linear-gradient(to bottom, #065f46, #064e3b);
                border-color: #022c22;
            }

            /* House Wrapper */
            .house-wrapper {
                flex: 1;
                min-width: 80px;
                max-width: 86px;
                height: 86px;
                position: relative;
            }

            /* Ground Shadow in 3D */
            .is-3d .house-wrapper::before {
                content: '';
                position: absolute;
                bottom: -12px;
                left: 8px;
                width: 80%;
                height: 22px;
                background: rgba(0, 0, 0, 0.18);
                border-radius: 50%;
                filter: blur(5px);
                transition: all 0.4s cubic-bezier(0.16, 1, 0.3, 1);
                z-index: 1;
                pointer-events: none;
            }

            .is-3d .house-wrapper:hover::before {
                transform: scale(1.15) translate3d(-3px, 3px, 0);
                background: rgba(0, 0, 0, 0.08);
                filter: blur(8px);
            }

            .is-3d .house-wrapper:has(.selected)::before {
                transform: scale(1.25) translate3d(-5px, 5px, 0);
                background: rgba(0, 0, 0, 0.05);
                filter: blur(10px);
            }

            /* House Box */
            .house-box {
                width: 100%;
                height: 100%;
                border-radius: 14px;
                position: relative;
                transition: all 0.4s cubic-bezier(0.16, 1, 0.3, 1);
                cursor: pointer;
                box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
                background: #ffffff;
                border: 2px solid transparent;
                z-index: 2;
            }

            /* 2D / flat styles */
            .house-facade {
                position: absolute;
                top: 0;
                left: 0;
                right: 0;
                bottom: 0;
                display: flex;
                flex-direction: column;
                align-items: center;
                justify-content: center;
                gap: 6px;
                z-index: 10;
                transition: all 0.4s ease;
            }

            .unit-number {
                font-size: 0.85rem;
                font-weight: 800;
                letter-spacing: 0.5px;
            }

            .status-icon {
                font-size: 1.15rem;
                transition: transform 0.3s;
            }

            /* Color Status Themes */
            .status-tersedia {
                background: #ecfdf5;
                border-color: #10b981;
                color: #065f46;
            }
            .status-tersedia .status-icon { color: #10b981; }

            .status-dihuni {
                background: #fef2f2;
                border-color: #fca5a5;
                color: #991b1b;
            }
            .status-dihuni .status-icon { color: #ef4444; }

            .status-renovasi {
                background: #fffbeb;
                border-color: #f59e0b;
                color: #78350f;
            }
            .status-renovasi .status-icon { color: #f59e0b; }

            /* 2D Hover and Select */
            .house-box:hover {
                transform: translateY(-6px);
                box-shadow: 0 10px 24px rgba(0, 0, 0, 0.1);
            }

            .house-box:hover .status-icon {
                transform: scale(1.15);
            }

            .house-box.selected {
                transform: scale(1.06);
                border-color: var(--primary-color) !important;
                box-shadow: 0 0 0 4px rgba(216, 80, 46, 0.2), 0 10px 24px rgba(216, 80, 46, 0.15) !important;
            }

            /* ================= 3D Mode Styles ================= */
            .is-3d .house-box {
                transform-style: preserve-3d;
                background: transparent;
                border: none;
                box-shadow: none;
            }

            /* Roof/Top Face with Overhang */
            .is-3d .house-roof {
                position: absolute;
                top: -3px;
                left: -3px;
                width: calc(100% + 6px);
                height: calc(100% + 6px);
                border-radius: 8px;
                z-index: 5;
                transform: translateZ(42px);
                transition: all 0.4s cubic-bezier(0.16, 1, 0.3, 1);
                box-shadow: 0 4px 10px rgba(0, 0, 0, 0.15), inset 0 1px 1px rgba(255, 255, 255, 0.2);
            }

            /* 3D Gable Roof Slope Shading Overlay */
            .is-3d .house-roof::after {
                content: '';
                position: absolute;
                top: 0;
                left: 0;
                width: 100%;
                height: 100%;
                border-radius: inherit;
                background: linear-gradient(to bottom, 
                    rgba(0, 0, 0, 0.25) 0%, 
                    rgba(255, 255, 255, 0.2) 47%, 
                    rgba(255, 255, 255, 0.35) 50%, 
                    rgba(255, 255, 255, 0.2) 53%, 
                    rgba(0, 0, 0, 0.3) 100%);
                pointer-events: none;
            }

            .is-3d .status-tersedia .house-roof {
                background: linear-gradient(135deg, #10b981 0%, #059669 100%);
                border: 1px solid #047857;
            }
            .is-3d .status-dihuni .house-roof {
                background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
                border: 1px solid #b91c1c;
            }
            .is-3d .status-renovasi .house-roof {
                background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
                border: 1px solid #b45309;
            }

            /* Roof Label / Inside Top Face */
            .is-3d .house-facade {
                transform: translateZ(43px);
                color: white !important;
                width: calc(100% + 6px);
                height: calc(100% + 6px);
                left: -3px;
                top: -3px;
            }
            .is-3d .house-facade .status-icon {
                color: white !important;
            }

            /* Left & Right 3D Sides */
            .is-3d .side {
                display: block !important;
                position: absolute;
                transition: all 0.4s cubic-bezier(0.16, 1, 0.3, 1);
            }

            /* Set up sides default */
            .house-box .side {
                display: none;
            }

            /* 3D Extrusion Heights and Angles (42px) */
            /* Left Face (in shade) */
            .is-3d .side-left {
                width: 42px;
                height: 100%;
                left: 0;
                top: 0;
                transform: rotateY(-90deg);
                transform-origin: left;
                background: #cbd5e1;
            }
            [data-theme="dark"] .is-3d .side-left {
                background: #1e293b;
            }

            /* Right Face (deep shade) */
            .is-3d .side-right {
                width: 42px;
                height: 100%;
                right: 0;
                top: 0;
                transform: rotateY(90deg);
                transform-origin: right;
                background: #94a3b8;
            }
            [data-theme="dark"] .is-3d .side-right {
                background: #0f172a;
            }

            /* Front Face (faces light) */
            .is-3d .side-front {
                width: 100%;
                height: 42px;
                left: 0;
                bottom: 0;
                transform: rotateX(-90deg);
                transform-origin: bottom;
                background: #f8fafc;
            }
            [data-theme="dark"] .is-3d .side-front {
                background: #334155;
            }

            /* Accent Base Trim / Foundation on Front Wall */
            .is-3d .status-tersedia .side-front {
                border-bottom: 4px solid #10b981;
            }
            .is-3d .status-dihuni .side-front {
                border-bottom: 4px solid #ef4444;
            }
            .is-3d .status-renovasi .side-front {
                border-bottom: 4px solid #f59e0b;
            }

            /* Doors & Windows in 3D Facades */
            .is-3d .house-door {
                display: block;
                position: absolute;
                bottom: 0;
                left: 18%;
                width: 14px;
                height: 24px;
                background: linear-gradient(to bottom, #78350f, #451a03); /* Wood gradient */
                border-top-left-radius: 4px;
                border-top-right-radius: 4px;
                border: 1px solid #292524;
                z-index: 12;
                box-shadow: 1px 1px 3px rgba(0,0,0,0.2);
            }
            
            /* Brass door handle */
            .is-3d .house-door::after {
                content: '';
                position: absolute;
                left: 2px;
                top: 50%;
                width: 2px;
                height: 4px;
                background: #fbbf24;
                border-radius: 1px;
            }

            .is-3d .house-window {
                display: block;
                position: absolute;
                bottom: 8px;
                right: 18%;
                width: 18px;
                height: 14px;
                background: linear-gradient(135deg, #e0f2fe 0%, #bae6fd 100%); /* Blue glass reflection */
                border: 2px solid #475569; /* Window frame */
                border-radius: 3px;
                z-index: 12;
                box-shadow: inset 0 2px 4px rgba(0,0,0,0.15), 1px 1px 3px rgba(0,0,0,0.2);
                position: relative;
            }

            /* Window dividers (cross grid) */
            .is-3d .house-window::before {
                content: '';
                position: absolute;
                top: 0;
                left: calc(50% - 0.5px);
                width: 1px;
                height: 100%;
                background: #475569;
            }
            .is-3d .house-window::after {
                content: '';
                position: absolute;
                left: 0;
                top: calc(50% - 0.5px);
                width: 100%;
                height: 1px;
                background: #475569;
            }

            /* Hide doors & windows in 2D mode */
            .house-door, .house-window {
                display: none;
            }

            /* 3D Hover & Select Transforms */
            .is-3d .house-wrapper:hover .house-box {
                transform: translate3d(0, 0, 16px);
            }

            .is-3d .house-box.selected {
                transform: translate3d(0, 0, 24px);
            }

            /* Make selected roof have glowing border in 3D */
            .is-3d .house-box.selected .house-roof {
                box-shadow: 0 0 0 3px var(--primary-color), 0 15px 30px rgba(216, 80, 46, 0.4);
            }

            /* Back Face (faces north / away from camera in default) */
            .is-3d .side-back {
                width: 100%;
                height: 42px;
                left: 0;
                top: 0;
                transform: rotateX(90deg);
                transform-origin: top;
                background: #cbd5e1;
            }
            [data-theme="dark"] .is-3d .side-back {
                background: #1e293b;
            }

            /* Accent Base Trim / Foundation on Back Wall */
            .is-3d .status-tersedia .side-back {
                border-bottom: 4px solid #10b981;
            }
            .is-3d .status-dihuni .side-back {
                border-bottom: 4px solid #ef4444;
            }
            .is-3d .status-renovasi .side-back {
                border-bottom: 4px solid #f59e0b;
            }

            /* Back Window details */
            .is-3d .house-window-back {
                display: block;
                position: absolute;
                bottom: 12px;
                left: calc(50% - 7px);
                width: 14px;
                height: 12px;
                background: linear-gradient(135deg, #e0f2fe 0%, #bae6fd 100%);
                border: 2px solid #475569;
                border-radius: 2px;
                z-index: 12;
                box-shadow: inset 0 2px 4px rgba(0,0,0,0.15), 1px 1px 3px rgba(0,0,0,0.2);
            }

            /* Hide back window in 2D mode */
            .house-window-back {
                display: none;
            }

            /* ================= Custom Modal Backdrop & Card ================= */
            .modal-backdrop-custom {
                position: fixed;
                top: 0;
                left: 0;
                right: 0;
                bottom: 0;
                background: rgba(15, 23, 42, 0.75);
                backdrop-filter: blur(8px);
                z-index: 3000;
                padding: 1.5rem;
                display: flex;
                align-items: center;
                justify-content: center;
            }

            .modal-card-custom {
                background: var(--bg-white);
                border-radius: 24px;
                width: 100%;
                max-width: 600px;
                box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
                border: 1px solid var(--border-color);
                overflow: hidden;
            }

            [data-theme="dark"] .modal-card-custom {
                background: #3d2c1e;
                border-color: #5c4b3d;
            }

            .modal-card-header {
                padding: 1.25rem 1.5rem;
                border-bottom: 1px solid var(--border-color);
            }

            .btn-close-custom {
                background: none;
                border: none;
                font-size: 1.75rem;
                line-height: 1;
                color: var(--text-secondary);
                cursor: pointer;
                transition: color 0.2s;
            }

            .btn-close-custom:hover {
                color: var(--text-primary);
            }

            .modal-card-body {
                padding: 1.5rem;
            }

            /* Status Banner Colors */
            .status-bg-tersedia {
                background: linear-gradient(135deg, #10b981, #059669);
            }
            .status-bg-dihuni {
                background: linear-gradient(135deg, #ef4444, #dc2626);
            }
            .status-bg-renovasi {
                background: linear-gradient(135deg, #f59e0b, #d97706);
            }

            /* Modal animation */
            .animate-modal {
                animation: slideUpFade 0.4s cubic-bezier(0.16, 1, 0.3, 1);
            }

            @keyframes slideUpFade {
                from {
                    opacity: 0;
                    transform: translateY(20px) scale(0.98);
                }
                to {
                    opacity: 1;
                    transform: translateY(0) scale(1);
                }
            }

            @media (max-width: 768px) {
                .denah-legend {
                    justify-content: center;
                    width: 100%;
                }
                .view-toggle-buttons {
                    width: 100%;
                    justify-content: center;
                }
            }
        </style>
    </x-slot:styles>

    <x-slot:scripts>
        <script>
            function openLightbox(imgSrc) {
                const lightbox = document.getElementById('customLightbox');
                const lightboxImg = document.getElementById('lightboxImg');
                lightboxImg.src = imgSrc;
                lightbox.style.display = 'flex';
                document.body.style.overflow = 'hidden'; // Prevent scrolling
            }

            function closeLightbox() {
                const lightbox = document.getElementById('customLightbox');
                lightbox.style.display = 'none';
                document.body.style.overflow = 'auto'; // Restore scrolling
            }

            // Close with Escape key
            document.addEventListener('keydown', function(event) {
                if (event.key === "Escape") {
                    closeLightbox();
                }
            });

            // IntersectionObserver for Scroll Animations
            let animObserver = null;
            let debounceTimer = null;

            function isElementInViewport(el) {
                const rect = el.getBoundingClientRect();
                if (rect.width === 0 || rect.height === 0) return false;
                return (
                    rect.top <= (window.innerHeight || document.documentElement.clientHeight) &&
                    rect.bottom >= 0
                );
            }

            function setupScrollAnimations() {
                if (!animObserver) {
                    animObserver = new IntersectionObserver((entries) => {
                        entries.forEach(entry => {
                            if (entry.isIntersecting) {
                                entry.target.classList.add('animated');
                                animObserver.unobserve(entry.target);
                            }
                        });
                    }, {
                        root: null,
                        rootMargin: '0px',
                        threshold: 0.10
                    });
                }

                document.querySelectorAll('.animate-on-scroll').forEach(el => {
                    // Check if it's already observed and has the animated class
                    if (el.getAttribute('data-observed') === 'true' && el.classList.contains('animated')) {
                        return;
                    }

                    // Check if it's already in viewport to avoid async flicker
                    if (isElementInViewport(el)) {
                        el.classList.add('animated');
                        el.setAttribute('data-observed', 'true');
                    } else {
                        el.setAttribute('data-observed', 'true');
                        animObserver.observe(el);
                    }
                });
            }

            let mutationObserver = null;
            function initMutationObserver() {
                if (mutationObserver) {
                    mutationObserver.disconnect();
                }
                mutationObserver = new MutationObserver(() => {
                    clearTimeout(debounceTimer);
                    debounceTimer = setTimeout(setupScrollAnimations, 20);
                });
                mutationObserver.observe(document.body, {
                    childList: true,
                    subtree: true
                });
            }

            document.addEventListener('DOMContentLoaded', () => {
                setupScrollAnimations();
                initMutationObserver();
            });

            document.addEventListener('livewire:navigated', () => {
                setupScrollAnimations();
                initMutationObserver();
            });

            // Re-run whenever a livewire component finishes updating
            function registerLivewireHook() {
                if (window.Livewire) {
                    Livewire.hook('morph.updated', () => {
                        clearTimeout(debounceTimer);
                        debounceTimer = setTimeout(setupScrollAnimations, 10);
                    });
                } else {
                    document.addEventListener('livewire:init', () => {
                        Livewire.hook('morph.updated', () => {
                            clearTimeout(debounceTimer);
                            debounceTimer = setTimeout(setupScrollAnimations, 10);
                        });
                    });
                }
            }
            registerLivewireHook();
        </script>
    </x-slot:scripts>
</div>
