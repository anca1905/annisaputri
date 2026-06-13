@props([
    'userName' => 'John Doe',
    'userRole' => 'Administrator',
    'userInitials' => null,
    'notificationCount' => 0,
    'searchPlaceholder' => 'Search anything...',
    'showLogout' => true,
    'showThemeToggle' => false,
    'logoutUrl' => '#'
])

@php
    // Generate initials from user name if not provided
    $initials = $userInitials;
    if (!$initials && $userName) {
        $words = explode(' ', $userName);
        $initials = '';
        foreach ($words as $word) {
            $initials .= strtoupper(substr($word, 0, 1));
        }
        $initials = substr($initials, 0, 2);
    }

    $profileRoute = '#';
    $profilePhoto = null;
    $notifications = [];

    if (Auth::guard('admin')->check()) {
        $profileRoute = route('admin.profile');
        $profilePhoto = Auth::guard('admin')->user()->foto_profil;

        // Fetch pending registrations (last 24 hours)
        $pendingPengajuan = \App\Models\Pengajuan::with('warga')
            ->where('status_pengajuan', \App\Enums\StatusPengajuan::MENUNGGU)
            ->where('created_at', '>=', now()->subDay())
            ->latest('created_at')
            ->take(5)
            ->get();

        foreach ($pendingPengajuan as $item) {
            $notifications[] = [
                'title' => 'Pendaftaran Baru',
                'message' => 'Pengajuan masuk dari ' . ($item->warga->nama ?? 'Warga'),
                'time' => $item->created_at->diffForHumans(),
                'raw_time' => $item->created_at,
                'link' => route('admin.pengajuan'),
                'icon' => 'fas fa-file-signature text-primary'
            ];
        }

        // Fetch pending complaints (last 24 hours)
        $pendingKeluhan = \App\Models\Keluhan::with('warga')
            ->where('status', \App\Enums\StatusKeluhan::MENUNGGU)
            ->where('created_at', '>=', now()->subDay())
            ->latest('created_at')
            ->take(5)
            ->get();

        foreach ($pendingKeluhan as $item) {
            $notifications[] = [
                'title' => 'Keluhan Baru',
                'message' => ($item->warga->nama ?? 'Warga') . ': ' . $item->judul,
                'time' => $item->created_at->diffForHumans(),
                'raw_time' => $item->created_at,
                'link' => route('admin.keluhan'),
                'icon' => 'fas fa-comments text-warning'
            ];
        }

    } elseif (Auth::guard('warga')->check()) {
        $profileRoute = route('warga.profile');
        $profilePhoto = Auth::guard('warga')->user()->foto_profil;
        $wargaId = Auth::guard('warga')->id();

        // Fetch citizen's latest applications (updated within last 24 hours)
        $myPengajuan = \App\Models\Pengajuan::where('id_warga', $wargaId)
            ->where('updated_at', '>=', now()->subDay())
            ->latest('updated_at')
            ->take(3)
            ->get();

        foreach ($myPengajuan as $item) {
            $statusLabel = $item->status_pengajuan->getLabel();
            $icon = 'fas fa-clock text-warning';
            if ($item->status_pengajuan === \App\Enums\StatusPengajuan::DISETUJUI) {
                $icon = 'fas fa-check-circle text-success';
            } elseif ($item->status_pengajuan === \App\Enums\StatusPengajuan::DITOLAK) {
                $icon = 'fas fa-times-circle text-danger';
            }

            $notifications[] = [
                'title' => 'Status Pengajuan ' . $item->jenis_pengajuan->getLabel(),
                'message' => 'Pengajuan Anda berstatus ' . $statusLabel,
                'time' => $item->updated_at->diffForHumans(),
                'raw_time' => $item->updated_at,
                'link' => route('warga.pengajuan'),
                'icon' => $icon
            ];
        }

        // Fetch citizen's latest complaints (updated within last 24 hours)
        $myKeluhan = \App\Models\Keluhan::where('id_warga', $wargaId)
            ->where('updated_at', '>=', now()->subDay())
            ->latest('updated_at')
            ->take(3)
            ->get();

        foreach ($myKeluhan as $item) {
            $statusLabel = $item->status->getLabel();
            $icon = 'fas fa-clock text-warning';
            if ($item->status === \App\Enums\StatusKeluhan::SELESAI) {
                $icon = 'fas fa-check-circle text-success';
            } elseif ($item->status === \App\Enums\StatusKeluhan::DIPROSES) {
                $icon = 'fas fa-spinner fa-spin text-info';
            }

            $notifications[] = [
                'title' => 'Status Keluhan',
                'message' => 'Keluhan "' . $item->judul . '" Anda berstatus ' . $statusLabel,
                'time' => $item->updated_at->diffForHumans(),
                'raw_time' => $item->updated_at,
                'link' => route('warga.keluhan'),
                'icon' => $icon
            ];
        }

    } elseif (Auth::guard('kepala_dinas')->check()) {
        $profileRoute = route('pimpinan.profile');
        $profilePhoto = Auth::guard('kepala_dinas')->user()->foto_profil;

        // Fetch pending applications for pimpinan (last 24 hours)
        $pendingPengajuan = \App\Models\Pengajuan::with('warga')
            ->where('status_pengajuan', \App\Enums\StatusPengajuan::MENUNGGU)
            ->where('created_at', '>=', now()->subDay())
            ->latest('created_at')
            ->take(5)
            ->get();

        foreach ($pendingPengajuan as $item) {
            $notifications[] = [
                'title' => 'Pengajuan Menunggu',
                'message' => 'Pengajuan dari ' . ($item->warga->nama ?? 'Warga') . ' memerlukan persetujuan.',
                'time' => $item->created_at->diffForHumans(),
                'raw_time' => $item->created_at,
                'link' => route('pimpinan.laporan.pendaftar'),
                'icon' => 'fas fa-file-signature text-primary'
            ];
        }

        // Fetch pending complaints for pimpinan (last 24 hours)
        $pendingKeluhan = \App\Models\Keluhan::with('warga')
            ->where('status', \App\Enums\StatusKeluhan::MENUNGGU)
            ->where('created_at', '>=', now()->subDay())
            ->latest('created_at')
            ->take(5)
            ->get();

        foreach ($pendingKeluhan as $item) {
            $notifications[] = [
                'title' => 'Keluhan Baru',
                'message' => 'Keluhan dari ' . ($item->warga->nama ?? 'Warga') . ': ' . $item->judul,
                'time' => $item->created_at->diffForHumans(),
                'raw_time' => $item->created_at,
                'link' => route('pimpinan.laporan.keluhan'),
                'icon' => 'fas fa-comments text-warning'
            ];
        }
    }

    // Sort notifications by timestamp descending (newest first)
    usort($notifications, function ($a, $b) {
        return $b['raw_time']->timestamp <=> $a['raw_time']->timestamp;
    });
@endphp

<div class="topbar">
    <div class="d-flex align-items-center">
        <button class="btn btn-link mobile-toggle me-3" onclick="toggleSidebar()" style="color: var(--text-secondary);">
            <i class="fas fa-bars"></i>
        </button>
    </div>
    <div class="d-flex align-items-center gap-3">

        {{-- Notification Dropdown --}}
        <div class="dropdown me-2">
            <button class="btn btn-link position-relative" type="button" id="notificationDropdown" data-bs-toggle="dropdown" aria-expanded="false" style="color: var(--text-secondary); border: none; background: none; padding: 0;">
                <i class="fas fa-bell" style="font-size: 1.15rem;"></i>
                @if(count($notifications) > 0)
                    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="font-size: 0.55rem; padding: 0.25em 0.4em;">
                        {{ count($notifications) }}
                    </span>
                @endif
            </button>
            <ul class="dropdown-menu dropdown-menu-end py-0 shadow-lg border-0 rounded-4 mt-2" aria-labelledby="notificationDropdown" style="width: 320px; max-height: 400px; overflow-y: auto; z-index: 1050;">
                <li class="p-3 border-bottom d-flex justify-content-between align-items-center bg-light rounded-top-4">
                    <span class="fw-bold text-dark" style="font-size: 0.9rem;">Notifikasi</span>
                    <span class="badge bg-primary-subtle text-primary rounded-pill font-semibold" style="font-size: 0.75rem;">
                        {{ count($notifications) }} Baru
                    </span>
                </li>
                @forelse($notifications as $notif)
                    <li>
                        <a class="dropdown-item d-flex align-items-start gap-3 p-3 border-bottom text-wrap" href="{{ $notif['link'] }}">
                            <div class="flex-shrink-0 mt-1">
                                <i class="{{ $notif['icon'] }}" style="font-size: 1.1rem;"></i>
                            </div>
                            <div class="flex-grow-1">
                                <div class="fw-bold text-dark" style="font-size: 0.825rem; line-height: 1.2;">{{ $notif['title'] }}</div>
                                <div class="text-secondary mt-1" style="font-size: 0.75rem; line-height: 1.3;">{{ $notif['message'] }}</div>
                                <small class="text-muted d-block mt-1" style="font-size: 0.7rem;">{{ $notif['time'] }}</small>
                            </div>
                        </a>
                    </li>
                @empty
                    <li class="p-4 text-center">
                        <div class="text-muted">
                            <i class="fas fa-bell-slash mb-2" style="font-size: 1.5rem; opacity: 0.5;"></i>
                            <p class="mb-0 small">Tidak ada notifikasi baru</p>
                        </div>
                    </li>
                @endforelse
            </ul>
        </div>

        <a href="{{ $profileRoute }}" class="d-flex align-items-center gap-2 text-decoration-none" title="Go to Profile">
            @if($profilePhoto)
                <img src="{{ asset('storage/' . $profilePhoto) }}" class="rounded-circle" style="width: 40px; height: 40px; object-fit: cover;">
            @else
                <div class="user-avatar">{{ $initials }}</div>
            @endif
            <div class="d-none d-md-block">
                <div class="user-name">{{ $userName }}</div>
                <small class="user-role">{{ $userRole }}</small>
            </div>
        </a>
        @if($showLogout)
            <form id="logout-form" method="POST" action="{{ $logoutUrl }}" class="d-inline" onsubmit="event.preventDefault(); confirmLogout();">
                @csrf
                <button type="button" onclick="confirmLogout()" class="btn btn-link" title="Logout" style="color: var(--text-secondary); border: none; background: none; padding: 0;">
                    <i class="fas fa-sign-out-alt" style="font-size: 1.15rem;"></i>
                </button>
            </form>

            <!-- SweetAlert2 CDN -->
            <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
            <script>
                function confirmLogout() {
                    const isDark = document.documentElement.getAttribute('data-theme') === 'dark';
                    Swal.fire({
                        title: 'Apakah Anda yakin ingin keluar?',
                        text: "Anda harus login kembali untuk mengakses sistem.",
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#FF7043',
                        cancelButtonColor: '#6b7280',
                        confirmButtonText: 'Ya, Keluar',
                        cancelButtonText: 'Batal',
                        background: isDark ? '#3D2C1E' : '#ffffff',
                        color: isDark ? '#F5F0E8' : '#1f2937',
                        iconColor: '#FF7043'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            document.getElementById('logout-form').submit();
                        }
                    });
                }
            </script>
        @endif
        {{ $actions ?? '' }}
    </div>
</div>

