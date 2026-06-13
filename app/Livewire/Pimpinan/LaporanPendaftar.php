<?php

namespace App\Livewire\Pimpinan;

use App\Models\Pengajuan;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;

#[Title('Laporan Pendaftar - SIRUKUN')]
class LaporanPendaftar extends Component
{
    use WithPagination;

    public $search = '';
    public $filterStatus = '';
    public $filterJenis = '';

    protected $paginationTheme = 'bootstrap';

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatingFilterStatus()
    {
        $this->resetPage();
    }

    public function updatingFilterJenis()
    {
        $this->resetPage();
    }

    public function render()
    {
        $query = Pengajuan::with('warga')->latest('created_at');

        if ($this->search) {
            $query->whereHas('warga', function ($q) {
                $q->where('nama', 'like', '%' . $this->search . '%')
                  ->orWhere('nik', 'like', '%' . $this->search . '%')
                  ->orWhere('nkk', 'like', '%' . $this->search . '%');
            });
        }

        if ($this->filterStatus) {
            $query->where('status_pengajuan', $this->filterStatus);
        }

        if ($this->filterJenis) {
            $query->where('jenis_pengajuan', $this->filterJenis);
        }

        $pendaftar = $query->paginate(15);

        // Stats
        $totalPendaftar = Pengajuan::count();
        $menunggu = Pengajuan::where('status_pengajuan', \App\Enums\StatusPengajuan::MENUNGGU)->count();
        $disetujui = Pengajuan::where('status_pengajuan', \App\Enums\StatusPengajuan::DISETUJUI)->count();
        $ditolak = Pengajuan::where('status_pengajuan', \App\Enums\StatusPengajuan::DITOLAK)->count();

        return view('livewire.pimpinan.laporan-pendaftar', [
            'pendaftar' => $pendaftar,
            'totalPendaftar' => $totalPendaftar,
            'menunggu' => $menunggu,
            'disetujui' => $disetujui,
            'ditolak' => $ditolak,
            'pimpinan' => Auth::guard('kepala_dinas')->user(),
        ])->layout('layouts.app', ['title' => 'Laporan Pendaftar']);
    }
}
