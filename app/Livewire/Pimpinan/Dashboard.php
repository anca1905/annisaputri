<?php

namespace App\Livewire\Pimpinan;

use App\Enums\StatusKetersediaan;
use App\Enums\StatusPengajuan;
use App\Models\Pengajuan;
use App\Models\UnitRumah;
use App\Models\Warga;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('Dashboard Pimpinan - SIRUKUN')]
class Dashboard extends Component
{
    public function render()
    {
        $totalWarga = Warga::query()->count();
        $totalUnit = UnitRumah::query()->count();
        $unitDihuni = UnitRumah::query()->where('status_ketersediaan', StatusKetersediaan::DIHUNI)->count();
        $unitTersedia = UnitRumah::query()->where('status_ketersediaan', StatusKetersediaan::TERSEDIA)->count();
        $unitRenovasi = UnitRumah::query()->where('status_ketersediaan', StatusKetersediaan::RENOVASI)->count();
        $pengajuanMenunggu = Pengajuan::query()->where('status_pengajuan', StatusPengajuan::MENUNGGU)->count();
        $pengajuanDisetujui = Pengajuan::query()->where('status_pengajuan', StatusPengajuan::DISETUJUI)->count();
        $pengajuanDitolak = Pengajuan::query()->where('status_pengajuan', StatusPengajuan::DITOLAK)->count();

        return view('livewire.pimpinan.dashboard', [
            'totalWarga' => $totalWarga,
            'totalUnit' => $totalUnit,
            'unitDihuni' => $unitDihuni,
            'unitTersedia' => $unitTersedia,
            'unitRenovasi' => $unitRenovasi,
            'pengajuanMenunggu' => $pengajuanMenunggu,
            'pengajuanDisetujui' => $pengajuanDisetujui,
            'pengajuanDitolak' => $pengajuanDitolak,
            'pimpinan' => Auth::guard('kepala_dinas')->user(),
        ])->layout('layouts.app', ['title' => 'Dashboard Pimpinan']);
    }
}
