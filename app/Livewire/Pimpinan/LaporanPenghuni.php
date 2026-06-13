<?php

namespace App\Livewire\Pimpinan;

use App\Models\Penempatan;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;

#[Title('Laporan Penghuni - SIRUKUN')]
class LaporanPenghuni extends Component
{
    use WithPagination;

    public $search = '';
    public $filterBlok = '';

    protected $paginationTheme = 'bootstrap';

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatingFilterBlok()
    {
        $this->resetPage();
    }

    public function render()
    {
        $query = Penempatan::with(['pengajuan.warga.anggotaKeluarga', 'unitRumah'])
            ->whereNull('tanggal_keluar')
            ->latest('tanggal_masuk');

        if ($this->search) {
            $query->whereHas('pengajuan.warga', function ($q) {
                $q->where('nama', 'like', '%' . $this->search . '%')
                  ->orWhere('nik', 'like', '%' . $this->search . '%')
                  ->orWhere('nkk', 'like', '%' . $this->search . '%');
            });
        }

        if ($this->filterBlok) {
            $query->whereHas('unitRumah', function ($q) {
                $q->where('blok', $this->filterBlok);
            });
        }

        $penghuni = $query->paginate(15);

        // Stats
        $totalPenghuni = Penempatan::whereNull('tanggal_keluar')->count();
        $blokA = Penempatan::whereNull('tanggal_keluar')->whereHas('unitRumah', function ($q) {
            $q->where('blok', 'A');
        })->count();
        $blokB = Penempatan::whereNull('tanggal_keluar')->whereHas('unitRumah', function ($q) {
            $q->where('blok', 'B');
        })->count();

        return view('livewire.pimpinan.laporan-penghuni', [
            'penghuni' => $penghuni,
            'totalPenghuni' => $totalPenghuni,
            'blokA' => $blokA,
            'blokB' => $blokB,
            'pimpinan' => Auth::guard('kepala_dinas')->user(),
        ])->layout('layouts.app', ['title' => 'Laporan Penghuni']);
    }
}
