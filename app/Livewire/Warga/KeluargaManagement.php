<?php

namespace App\Livewire\Warga;

use App\Models\AnggotaKeluarga;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;

#[Title('Kelola Keluarga - SIRUKUN')]
class KeluargaManagement extends Component
{
    use WithPagination;

    public $search = '';

    public $showModal = false;

    public $showDeleteModal = false;

    public $editingAnggotaId = null;

    // Form fields
    public $nik;

    public $nama;

    public $hubungan;

    public $telepon;

    public $tempat_lahir;

    public $tanggal_lahir;

    public $agama;

    protected $paginationTheme = 'bootstrap';

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function rules()
    {
        return [
            'nik' => 'required|string|size:16|unique:anggota_keluarga,nik,' . $this->editingAnggotaId . ',id_anggota_keluarga|unique:warga,nik',
            'nama' => 'required|string|max:255',
            'hubungan' => 'required|string|max:100',
            'telepon' => 'nullable|string|max:20',
            'tempat_lahir' => 'required|string|max:100',
            'tanggal_lahir' => 'required|date',
            'agama' => 'required|string|max:50',
        ];
    }

    protected $messages = [
        'nik.required' => 'NIK wajib diisi.',
        'nik.size' => 'NIK harus 16 digit.',
        'nik.unique' => 'NIK sudah terdaftar.',
        'nama.required' => 'Nama lengkap wajib diisi.',
        'hubungan.required' => 'Hubungan keluarga wajib diisi.',
        'tempat_lahir.required' => 'Tempat lahir wajib diisi.',
        'tanggal_lahir.required' => 'Tanggal lahir wajib diisi.',
        'agama.required' => 'Agama wajib diisi.',
    ];

    public function openCreateModal()
    {
        $this->resetValidation();
        $this->resetForm();
        $this->showModal = true;
    }

    public function openEditModal($id)
    {
        $this->resetValidation();
        $this->resetForm();

        $wargaId = Auth::guard('warga')->id();
        $anggota = AnggotaKeluarga::where('id_warga', $wargaId)->findOrFail($id);
        $this->editingAnggotaId = $anggota->id_anggota_keluarga;

        $this->nik = $anggota->nik;
        $this->nama = $anggota->nama;
        $this->hubungan = $anggota->hubungan;
        $this->telepon = $anggota->telepon;
        $this->tempat_lahir = $anggota->tempat_lahir;
        $this->tanggal_lahir = $anggota->tanggal_lahir ? $anggota->tanggal_lahir->format('Y-m-d') : null;
        $this->agama = $anggota->agama;

        $this->showModal = true;
    }

    public function closeModal()
    {
        $this->showModal = false;
        $this->resetForm();
    }

    public function resetForm()
    {
        $this->editingAnggotaId = null;
        $this->nik = null;
        $this->nama = null;
        $this->hubungan = null;
        $this->telepon = null;
        $this->tempat_lahir = null;
        $this->tanggal_lahir = null;
        $this->agama = null;
    }

    public function save()
    {
        $validatedData = $this->validate();
        $wargaId = Auth::guard('warga')->id();

        if ($this->editingAnggotaId) {
            $anggota = AnggotaKeluarga::where('id_warga', $wargaId)->findOrFail($this->editingAnggotaId);
            $anggota->update($validatedData);
            session()->flash('success', 'Data anggota keluarga berhasil diperbarui.');
        } else {
            $validatedData['id_warga'] = $wargaId;
            AnggotaKeluarga::create($validatedData);
            session()->flash('success', 'Anggota keluarga baru berhasil ditambahkan.');
        }

        $this->closeModal();
    }

    public function confirmDelete($id)
    {
        $wargaId = Auth::guard('warga')->id();
        // Pastikan data yang dihapus adalah milik warga bersangkutan
        $anggota = AnggotaKeluarga::where('id_warga', $wargaId)->findOrFail($id);
        
        $this->editingAnggotaId = $anggota->id_anggota_keluarga;
        $this->showDeleteModal = true;
    }

    public function cancelDelete()
    {
        $this->showDeleteModal = false;
        $this->editingAnggotaId = null;
    }

    public function deleteAnggota()
    {
        if ($this->editingAnggotaId) {
            $wargaId = Auth::guard('warga')->id();
            $anggota = AnggotaKeluarga::where('id_warga', $wargaId)->findOrFail($this->editingAnggotaId);
            $anggota->delete();

            $this->showDeleteModal = false;
            $this->editingAnggotaId = null;
            session()->flash('success', 'Anggota keluarga berhasil dihapus.');
        }
    }

    public function render()
    {
        $wargaId = Auth::guard('warga')->id();

        $anggotaQuery = AnggotaKeluarga::where('id_warga', $wargaId)
            ->when($this->search, function ($query) {
                $query->where(function ($q) {
                    $q->where('nama', 'like', '%'.$this->search.'%')
                      ->orWhere('nik', 'like', '%'.$this->search.'%')
                      ->orWhere('hubungan', 'like', '%'.$this->search.'%');
                });
            })
            ->latest()
            ->paginate(10);

        return view('livewire.warga.keluarga-management', [
            'anggotaKeluarga' => $anggotaQuery,
        ])->layout('layouts.app', ['title' => 'Kelola Keluarga']);
    }
}
