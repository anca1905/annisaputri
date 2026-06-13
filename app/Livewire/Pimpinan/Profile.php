<?php

namespace App\Livewire\Pimpinan;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithFileUploads;

#[Title('Profile Pimpinan - SIRUKUN')]
class Profile extends Component
{
    use WithFileUploads;

    public $new_foto_profil;

    public string $nama = '';
    public string $email = '';

    public string $current_password = '';
    public string $password = '';
    public string $password_confirmation = '';

    public bool $showPasswordSection = false;

    public function mount(): void
    {
        $pimpinan = Auth::guard('kepala_dinas')->user();
        $this->nama = $pimpinan->nama;
        $this->email = $pimpinan->email;
    }

    protected function rules(): array
    {
        $pimpinan = Auth::guard('kepala_dinas')->user();

        $rules = [
            'nama' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:kepala_dinas,email,'.$pimpinan->id_kepala_dinas.',id_kepala_dinas'],
        ];

        if ($this->showPasswordSection && $this->password) {
            $rules['password'] = ['required', 'confirmed', Password::defaults()];
        }

        return $rules;
    }

    public function togglePasswordSection(): void
    {
        $this->showPasswordSection = ! $this->showPasswordSection;
        $this->current_password = '';
        $this->password = '';
        $this->password_confirmation = '';
        $this->resetValidation(['current_password', 'password', 'password_confirmation']);
    }

    public function updateProfile(): void
    {
        $validated = $this->validate();

        $pimpinan = Auth::guard('kepala_dinas')->user();
        $pimpinan->nama = $validated['nama'];
        $pimpinan->email = $validated['email'];
        $pimpinan->save();

        session()->flash('success', 'Profile berhasil diperbarui.');
    }

    public function saveFotoProfil(): void
    {
        $this->validate([
            'new_foto_profil' => 'required|image|max:2048',
        ], [
            'new_foto_profil.required' => 'File gambar profil harus dipilih.',
            'new_foto_profil.image' => 'File harus berupa gambar.',
            'new_foto_profil.max' => 'Ukuran gambar maksimal 2MB.',
        ]);

        $pimpinan = Auth::guard('kepala_dinas')->user();

        // Delete old photo if exists
        if ($pimpinan->foto_profil) {
            \Illuminate\Support\Facades\Storage::disk('public')->delete($pimpinan->foto_profil);
        }

        $path = $this->new_foto_profil->store('profile-photos', 'public');
        
        \App\Models\KepalaDinas::where('id_kepala_dinas', $pimpinan->id_kepala_dinas)->update([
            'foto_profil' => $path
        ]);

        $this->new_foto_profil = null;
        session()->flash('success', 'Foto profil berhasil diperbarui.');
    }

    public function cancelFotoProfil(): void
    {
        $this->new_foto_profil = null;
        $this->resetValidation('new_foto_profil');
    }

    public function updatePassword(): void
    {
        $this->validate([
            'current_password' => ['required'],
            'password' => ['required', 'confirmed', Password::defaults()],
        ]);

        $pimpinan = Auth::guard('kepala_dinas')->user();

        if (! Hash::check($this->current_password, $pimpinan->password)) {
            $this->addError('current_password', 'Password saat ini tidak sesuai.');

            return;
        }

        $pimpinan->password = Hash::make($this->password);
        $pimpinan->save();

        $this->current_password = '';
        $this->password = '';
        $this->password_confirmation = '';
        $this->showPasswordSection = false;

        session()->flash('success', 'Password berhasil diperbarui.');
    }

    public function render()
    {
        return view('livewire.pimpinan.profile');
    }
}
