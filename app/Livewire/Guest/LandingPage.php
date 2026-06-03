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

#[Layout('layouts.guest')]
#[Title('SIRUKUN - Sistem Informasi Rukun Warga & Perumahan')]
class LandingPage extends Component
{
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

        return view('livewire.guest.landing-page', compact('stats'));
    }
}

