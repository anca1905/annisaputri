<?php

namespace App\Http\Controllers\Pimpinan;

use App\Enums\StatusKetersediaan;
use App\Http\Controllers\Controller;
use App\Models\UnitRumah;
use App\Models\Pengajuan;
use App\Models\Penempatan;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LaporanPdfController extends Controller
{
    public function downloadLaporanRumah(Request $request)
    {
        $pimpinan = Auth::guard('kepala_dinas')->user();

        $query = UnitRumah::with(['penempatan.pengajuan.warga'])
            ->orderBy('blok')
            ->orderBy('nomor');

        // Apply filter status
        if ($request->filled('status')) {
            $query->where('status_ketersediaan', $request->status);
        }

        $units = $query->get();

        $totalUnit = $units->count();
        $unitDihuni = $units->where('status_ketersediaan', StatusKetersediaan::DIHUNI)->count();
        $unitTersedia = $units->where('status_ketersediaan', StatusKetersediaan::TERSEDIA)->count();

        // Build filter description
        $filterInfo = [];
        if ($request->filled('status')) {
            $filterInfo[] = 'Status: ' . $request->status;
        }

        $pdf = Pdf::loadView('pdf.laporan-rumah', [
            'units' => $units,
            'totalUnit' => $totalUnit,
            'unitDihuni' => $unitDihuni,
            'unitTersedia' => $unitTersedia,
            'namaPimpinan' => $pimpinan->nama,
            'tanggalCetak' => now()->timezone('Asia/Makassar')->locale('id')->translatedFormat('d F Y, H:i') . ' WITA',
            'filterInfo' => $filterInfo,
        ]);

        $pdf->setPaper('A4', 'landscape');

        return $pdf->download('Laporan_Rumah_Nelayan_'.date('Y-m-d').'.pdf');
    }

    public function downloadLaporanPendaftar(Request $request)
    {
        $pimpinan = Auth::guard('kepala_dinas')->user();

        $query = Pengajuan::with('warga')->latest('created_at');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('warga', function ($q) use ($search) {
                $q->where('nama', 'like', '%' . $search . '%')
                  ->orWhere('nik', 'like', '%' . $search . '%')
                  ->orWhere('nkk', 'like', '%' . $search . '%');
            });
        }

        if ($request->filled('status')) {
            $query->where('status_pengajuan', $request->status);
        }

        if ($request->filled('jenis')) {
            $query->where('jenis_pengajuan', $request->jenis);
        }

        $pendaftar = $query->get();

        $totalPendaftar = Pengajuan::count();
        $menunggu = Pengajuan::where('status_pengajuan', \App\Enums\StatusPengajuan::MENUNGGU)->count();
        $disetujui = Pengajuan::where('status_pengajuan', \App\Enums\StatusPengajuan::DISETUJUI)->count();
        $ditolak = Pengajuan::where('status_pengajuan', \App\Enums\StatusPengajuan::DITOLAK)->count();

        // Build filter description
        $filterInfo = [];
        if ($request->filled('search')) {
            $filterInfo[] = 'Cari: ' . $request->search;
        }
        if ($request->filled('status')) {
            $filterInfo[] = 'Status: ' . $request->status;
        }
        if ($request->filled('jenis')) {
            $filterInfo[] = 'Jenis: ' . $request->jenis;
        }

        $pdf = Pdf::loadView('pdf.laporan-pendaftar', [
            'pendaftar' => $pendaftar,
            'totalPendaftar' => $totalPendaftar,
            'menunggu' => $menunggu,
            'disetujui' => $disetujui,
            'ditolak' => $ditolak,
            'namaPimpinan' => $pimpinan->nama,
            'tanggalCetak' => now()->timezone('Asia/Makassar')->locale('id')->translatedFormat('d F Y, H:i') . ' WITA',
            'filterInfo' => $filterInfo,
        ]);

        $pdf->setPaper('A4', 'landscape');

        return $pdf->download('Laporan_Pendaftar_Nelayan_'.date('Y-m-d').'.pdf');
    }

    public function downloadLaporanPenghuni(Request $request)
    {
        $pimpinan = Auth::guard('kepala_dinas')->user();

        $query = Penempatan::with(['pengajuan.warga.anggotaKeluarga', 'unitRumah'])
            ->whereNull('tanggal_keluar')
            ->latest('tanggal_masuk');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('pengajuan.warga', function ($q) use ($search) {
                $q->where('nama', 'like', '%' . $search . '%')
                  ->orWhere('nik', 'like', '%' . $search . '%')
                  ->orWhere('nkk', 'like', '%' . $search . '%');
            });
        }

        if ($request->filled('blok')) {
            $blok = $request->blok;
            $query->whereHas('unitRumah', function ($q) use ($blok) {
                $q->where('blok', $blok);
            });
        }

        $penghuni = $query->get();

        $totalPenghuni = Penempatan::whereNull('tanggal_keluar')->count();
        $blokA = Penempatan::whereNull('tanggal_keluar')->whereHas('unitRumah', function ($q) {
            $q->where('blok', 'A');
        })->count();
        $blokB = Penempatan::whereNull('tanggal_keluar')->whereHas('unitRumah', function ($q) {
            $q->where('blok', 'B');
        })->count();

        // Build filter description
        $filterInfo = [];
        if ($request->filled('search')) {
            $filterInfo[] = 'Cari: ' . $request->search;
        }
        if ($request->filled('blok')) {
            $filterInfo[] = 'Blok: ' . $request->blok;
        }

        $pdf = Pdf::loadView('pdf.laporan-penghuni', [
            'penghuni' => $penghuni,
            'totalPenghuni' => $totalPenghuni,
            'blokA' => $blokA,
            'blokB' => $blokB,
            'namaPimpinan' => $pimpinan->nama,
            'tanggalCetak' => now()->timezone('Asia/Makassar')->locale('id')->translatedFormat('d F Y, H:i') . ' WITA',
            'filterInfo' => $filterInfo,
        ]);

        $pdf->setPaper('A4', 'landscape');

        return $pdf->download('Laporan_Penghuni_Nelayan_'.date('Y-m-d').'.pdf');
    }

    public function downloadLaporanPengganti(Request $request)
    {
        $pimpinan = Auth::guard('kepala_dinas')->user();

        // Get all penempatan that have ended (tanggal_keluar is not null)
        $query = Penempatan::with(['pengajuan.warga', 'unitRumah'])
            ->whereNotNull('tanggal_keluar')
            ->latest('tanggal_keluar');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->whereHas('pengajuan.warga', function ($qw) use ($search) {
                    $qw->where('nama', 'like', '%' . $search . '%')
                       ->orWhere('nik', 'like', '%' . $search . '%');
                })->orWhereHas('unitRumah', function ($qu) use ($search) {
                    $qu->where('nomor', 'like', '%' . $search . '%');
                });
            });
        }

        if ($request->filled('blok')) {
            $blok = $request->blok;
            $query->whereHas('unitRumah', function ($q) use ($blok) {
                $q->where('blok', $blok);
            });
        }

        $mutasiRaw = $query->get();

        // Map items to include replacement occupants (Penghuni Baru)
        $mutasi = $mutasiRaw->map(function ($item) {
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

        $totalMutasi = Penempatan::whereNotNull('tanggal_keluar')->count();

        // Build filter description
        $filterInfo = [];
        if ($request->filled('search')) {
            $filterInfo[] = 'Cari: ' . $request->search;
        }
        if ($request->filled('blok')) {
            $filterInfo[] = 'Blok: ' . $request->blok;
        }

        $pdf = Pdf::loadView('pdf.laporan-pengganti', [
            'mutasi' => $mutasi,
            'totalMutasi' => $totalMutasi,
            'namaPimpinan' => $pimpinan->nama,
            'tanggalCetak' => now()->timezone('Asia/Makassar')->locale('id')->translatedFormat('d F Y, H:i') . ' WITA',
            'filterInfo' => $filterInfo,
        ]);

        $pdf->setPaper('A4', 'landscape');

        return $pdf->download('Laporan_Pengganti_Hunian_Nelayan_'.date('Y-m-d').'.pdf');
    }
}

