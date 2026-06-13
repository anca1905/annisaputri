<?php

namespace App\Livewire\Pimpinan;

use App\Models\Penempatan;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;

#[Title('Laporan Pengganti Hunian - SIRUKUN')]
class LaporanPengganti extends Component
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
        // Get all penempatan that have ended (tanggal_keluar is not null)
        $query = Penempatan::with(['pengajuan.warga', 'unitRumah'])
            ->whereNotNull('tanggal_keluar')
            ->latest('tanggal_keluar');

        if ($this->search) {
            $query->where(function ($q) {
                $q->whereHas('pengajuan.warga', function ($qw) {
                    $qw->where('nama', 'like', '%' . $this->search . '%')
                       ->orWhere('nik', 'like', '%' . $this->search . '%');
                })->orWhereHas('unitRumah', function ($qu) {
                    $qu->where('nomor', 'like', '%' . $this->search . '%');
                });
            });
        }

        if ($this->filterBlok) {
            $query->whereHas('unitRumah', function ($q) {
                $q->where('blok', $this->filterBlok);
            });
        }

        $mutasiPagination = $query->paginate(15);

        // Map items to include replacement occupants (Penghuni Baru)
        $mutasi = collect($mutasiPagination->items())->map(function ($item) {
            // Find if there is a newer penempatan on the same unit
            $replacement = Penempatan::with('pengajuan.warga')
                ->where('id_unit', $item->id_unit)
                ->where('id_penempatan', '!=', $item->id_penempatan)
                ->where(function($q) use ($item) {
                    $q->whereNull('tanggal_keluar')
                      ->orWhere('tanggal_masuk', '>', $item->tanggal_masuk);
                })
                ->orderBy('tanggal_masuk', 'asc')
                ->first();

            return [
                'id_penempatan' => $item->id_penempatan,
                'unit' => $item->unitRumah,
                'warga_lama' => $item->pengajuan->warga,
                'tanggal_masuk_lama' => $item->tanggal_masuk,
                'tanggal_keluar_lama' => $item->tanggal_keluar,
                'warga_baru' => $replacement ? $replacement->pengajuan->warga : null,
                'tanggal_masuk_baru' => $replacement ? $replacement->tanggal_masuk : null,
            ];
        });

        // Stats
        $totalMutasi = Penempatan::whereNotNull('tanggal_keluar')->count();

        return view('livewire.pimpinan.laporan-pengganti', [
            'mutasi' => $mutasi,
            'paginator' => $mutasiPagination,
            'totalMutasi' => $totalMutasi,
            'pimpinan' => Auth::guard('kepala_dinas')->user(),
        ])->layout('layouts.app', ['title' => 'Laporan Pengganti Hunian']);
    }
}
