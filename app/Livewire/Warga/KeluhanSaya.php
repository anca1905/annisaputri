<?php

namespace App\Livewire\Warga;

use App\Enums\StatusKeluhan;
use App\Models\Keluhan;
use App\Models\Penempatan;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\WithFileUploads;
use App\Services\WhatsAppService;

#[Title('Keluhan Saya - SIRUKUN')]
class KeluhanSaya extends Component
{
    use WithPagination, WithFileUploads;

    protected $paginationTheme = 'bootstrap';

    public bool $showFormModal = false;
    public bool $showDetailModal = false;
    public bool $sudahDitempatkan = false;

    public string $judul = '';
    public string $isi = '';
    public ?int $viewingKeluhanId = null;

    // Renovation photos
    public $foto_sebelum_renovasi;
    public $foto_sesudah_renovasi;
    public $existing_foto_sebelum;
    public $existing_foto_sesudah;

    public function openFormModal(): void
    {
        $this->resetValidation();
        $this->judul = '';
        $this->isi = '';
        $this->foto_sebelum_renovasi = null;
        $this->showFormModal = true;
    }

    public function closeFormModal(): void
    {
        $this->showFormModal = false;
        $this->foto_sebelum_renovasi = null;
    }

    public function openDetailModal(int $id): void
    {
        $this->viewingKeluhanId = $id;
        $keluhan = Keluhan::findOrFail($id);
        $this->existing_foto_sebelum = $keluhan->foto_sebelum_renovasi;
        $this->existing_foto_sesudah = $keluhan->foto_sesudah_renovasi;
        $this->foto_sesudah_renovasi = null;
        $this->showDetailModal = true;
        $this->resetValidation();
    }

    public function closeDetailModal(): void
    {
        $this->showDetailModal = false;
        $this->viewingKeluhanId = null;
        $this->foto_sesudah_renovasi = null;
        $this->existing_foto_sebelum = null;
        $this->existing_foto_sesudah = null;
    }

    public function unggahFotoSesudah(): void
    {
        $this->validate([
            'foto_sesudah_renovasi' => 'required|image|max:2048',
        ], [
            'foto_sesudah_renovasi.required' => 'Gambar sesudah renovasi harus dipilih.',
            'foto_sesudah_renovasi.image' => 'File harus berupa gambar.',
            'foto_sesudah_renovasi.max' => 'Ukuran gambar maksimal 2MB.',
        ]);

        $keluhan = Keluhan::with('warga')->findOrFail($this->viewingKeluhanId);
        $path = $this->foto_sesudah_renovasi->store('keluhan/sesudah', 'public');
        
        $keluhan->update([
            'foto_sesudah_renovasi' => $path,
        ]);

        $this->existing_foto_sesudah = $path;
        $this->foto_sesudah_renovasi = null;

        // Send WhatsApp notification to Admin
        $admin = \App\Models\Admin::first();
        $adminPhone = ($admin && !empty($admin->telepon)) ? $admin->telepon : '081241557417';
        $wargaNama = $keluhan->warga->nama ?? 'Warga';
        
        $adminMessage = "Halo Admin SIRUKUN,\n\nSaya telah mengunggah foto sesudah renovasi:\n" .
            "Nama: {$wargaNama}\n" .
            "Judul Keluhan: {$keluhan->judul}\n\n" .
            "Mohon diverifikasi. Terima kasih.";
        
        $formattedAdminPhone = WhatsAppService::formatNumber($adminPhone);
        $whatsappUrl = "https://api.whatsapp.com/send?phone=" . urlencode($formattedAdminPhone) . "&text=" . urlencode($adminMessage);
        $this->dispatch('open-whatsapp', url: $whatsappUrl);
        
        session()->flash('success_upload', 'Foto sesudah renovasi berhasil diunggah.');
    }

    public function kirim(): void
    {
        if (! $this->sudahDitempatkan) {
            session()->flash('error', 'Anda belum ditempatkan di unit manapun. Keluhan tidak dapat dikirim.');
            return;
        }

        $this->validate([
            'judul' => 'required|string|min:5|max:150',
            'isi' => 'required|string|min:10',
            'foto_sebelum_renovasi' => 'nullable|image|max:2048',
        ], [
            'judul.required' => 'Judul keluhan wajib diisi.',
            'judul.min' => 'Judul minimal 5 karakter.',
            'isi.required' => 'Isi keluhan wajib diisi.',
            'isi.min' => 'Isi keluhan minimal 10 karakter.',
            'foto_sebelum_renovasi.image' => 'File harus berupa gambar.',
            'foto_sebelum_renovasi.max' => 'Ukuran gambar maksimal 2MB.',
        ]);

        $warga = Auth::guard('warga')->user();

        // Store before photo if uploaded
        $fotoSebelumPath = $this->foto_sebelum_renovasi 
            ? $this->foto_sebelum_renovasi->store('keluhan/sebelum', 'public') 
            : null;

        Keluhan::create([
            'id_warga' => $warga->id_warga,
            'judul' => $this->judul,
            'isi' => $this->isi,
            'status' => StatusKeluhan::MENUNGGU,
            'foto_sebelum_renovasi' => $fotoSebelumPath,
        ]);

        // Send WhatsApp notification to Admin (via redirection from citizen's browser)
        $admin = \App\Models\Admin::first();
        $adminPhone = ($admin && !empty($admin->telepon)) ? $admin->telepon : '081241557417';
        
        $adminMessage = "Halo Admin SIRUKUN,\n\nSaya ingin melaporkan keluhan baru:\n" .
            "Nama: {$warga->nama}\n" .
            "NIK: {$warga->nik}\n" .
            "Judul: {$this->judul}\n" .
            "Isi Keluhan: {$this->isi}";
        
        $formattedAdminPhone = WhatsAppService::formatNumber($adminPhone);
        $whatsappUrl = "https://api.whatsapp.com/send?phone=" . urlencode($formattedAdminPhone) . "&text=" . urlencode($adminMessage);
        $this->dispatch('open-whatsapp', url: $whatsappUrl);

        // Send WhatsApp confirmation to Warga
        if (!empty($warga->telepon)) {
            $wargaMessage = "Halo {$warga->nama},\n\nKeluhan Anda dengan judul '{$this->judul}' telah berhasil dikirim ke sistem.\n" .
                "Status: MENUNGGU\n\n" .
                "Admin akan segera menindaklanjuti laporan Anda. Terima kasih.";
            
            WhatsAppService::send($warga->telepon, $wargaMessage);
        }

        $this->closeFormModal();
        session()->flash('success', 'Keluhan berhasil dikirim. Admin akan segera menindaklanjuti.');
        $this->resetPage();
    }

    public function render()
    {
        $warga = Auth::guard('warga')->user();

        // Cek apakah warga sudah ditempatkan di unit (penempatan aktif)
        $this->sudahDitempatkan = Penempatan::whereNull('tanggal_keluar')
            ->whereHas('pengajuan', function ($q) use ($warga) {
                $q->where('id_warga', $warga->id_warga);
            })->exists();

        $keluhans = Keluhan::where('id_warga', $warga->id_warga)
            ->latest()
            ->paginate(8);

        $viewingKeluhan = $this->viewingKeluhanId
            ? Keluhan::find($this->viewingKeluhanId)
            : null;

        return view('livewire.warga.keluhan-saya', compact('keluhans', 'viewingKeluhan'));
    }
}
