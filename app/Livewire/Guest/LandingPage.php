<?php

namespace App\Livewire\Guest;

use App\Enums\StatusKeluhan;
use App\Enums\StatusKetersediaan;
use App\Models\Keluhan;
use App\Models\Penempatan;
use App\Models\UnitRumah;
use App\Models\Warga;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Illuminate\Support\Facades\Auth;
use App\Helpers\FeatureRouteHelper;

#[Layout('layouts.guest')]
#[Title('SIRUKUN - Sistem Informasi Rukun Warga & Perumahan')]
class LandingPage extends Component
{
    public ?int $selectedUnitId = null;

    public function selectUnit(int $id): void
    {
        $this->selectedUnitId = $id;
    }

    public function closeUnitDetail(): void
    {
        $this->selectedUnitId = null;
    }

    public function redirectToFeature(string $feature)
    {
        if (Auth::guard('admin')->check()) {
            return $this->redirect(FeatureRouteHelper::getRoute('admin', $feature), navigate: true);
        } elseif (Auth::guard('warga')->check()) {
            return $this->redirect(FeatureRouteHelper::getRoute('warga', $feature), navigate: true);
        } elseif (Auth::guard('kepala_dinas')->check()) {
            return $this->redirect(FeatureRouteHelper::getRoute('pimpinan', $feature), navigate: true);
        }

        // Simpan ke session untuk di-redirect setelah login
        session(['redirect_feature' => $feature]);

        return $this->redirect(route('login'), navigate: true);
    }

    public function render()
    {
        $totalUnit = UnitRumah::count();
        $unitDihuni = UnitRumah::where('status_ketersediaan', StatusKetersediaan::DIHUNI)->count();
        $unitTersedia = UnitRumah::where('status_ketersediaan', StatusKetersediaan::TERSEDIA)->count();
        $unitRenovasi = UnitRumah::where('status_ketersediaan', StatusKetersediaan::RENOVASI)->count();

        $stats = [
            'total_warga' => Warga::count(),
            'total_unit' => $totalUnit,
            'unit_dihuni' => $unitDihuni,
            'unit_tersedia' => $unitTersedia,
            'unit_renovasi' => $unitRenovasi,
            'keluhan_total' => Keluhan::count(),
            'keluhan_selesai' => Keluhan::where('status', StatusKeluhan::SELESAI)->count(),
            'penempatan_aktif' => Penempatan::whereNull('tanggal_keluar')->count(),
            'persen_dihuni' => $totalUnit > 0 ? round(($unitDihuni / $totalUnit) * 100) : 0,
            'persen_tersedia' => $totalUnit > 0 ? round(($unitTersedia / $totalUnit) * 100) : 0,
            'persen_renovasi' => $totalUnit > 0 ? round(($unitRenovasi / $totalUnit) * 100) : 0,
        ];

        $units = UnitRumah::with(['penempatan.pengajuan.warga'])
            ->whereIn('blok', ['A', 'B'])
            ->get()
            ->groupBy('blok');

        $selectedUnit = $this->selectedUnitId
            ? UnitRumah::with(['penempatan.pengajuan.warga.anggotaKeluarga'])->find($this->selectedUnitId)
            : null;

        return view('livewire.guest.landing-page', compact('stats', 'units', 'selectedUnit'));
    }
}

