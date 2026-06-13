<?php

namespace App\Livewire\Admin;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Livewire\WithFileUploads;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('Profile - SIRUKUN')]
class Profile extends Component
{
    use WithFileUploads;

    public $new_foto_profil;

    public string $email = '';

    public string $telepon = '';

    public string $current_password = '';

    public string $password = '';

    public string $password_confirmation = '';

    public bool $showPasswordSection = false;

    public string $waStatus = 'checking';

    public bool $hasQrCode = false;

    public ?string $waQrTimestamp = null;

    public function mount(): void
    {
        $admin = Auth::guard('admin')->user();
        $this->email = $admin->email;
        $this->telepon = $admin->telepon ?? '';
        $this->checkWhatsAppStatus();
    }

    protected function rules(): array
    {
        $admin = Auth::guard('admin')->user();

        $rules = [
            'email' => ['required', 'email', 'max:255', 'unique:admin,email,'.$admin->id_admin.',id_admin'],
            'telepon' => ['nullable', 'string', 'max:20'],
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

        $admin = Auth::guard('admin')->user();
        $admin->email = $validated['email'];
        $admin->telepon = $validated['telepon'];
        $admin->save();

        session()->flash('success', 'Profile berhasil diperbarui.');
    }

    public function updatePassword(): void
    {
        $this->validate([
            'current_password' => ['required'],
            'password' => ['required', 'confirmed', Password::defaults()],
        ]);

        $admin = Auth::guard('admin')->user();

        if (! Hash::check($this->current_password, $admin->password)) {
            $this->addError('current_password', 'Password saat ini tidak sesuai.');

            return;
        }

        $admin->password = Hash::make($this->password);
        $admin->save();

        $this->current_password = '';
        $this->password = '';
        $this->password_confirmation = '';
        $this->showPasswordSection = false;

        session()->flash('success', 'Password berhasil diperbarui.');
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

        $admin = Auth::guard('admin')->user();

        // Delete old photo if exists
        if ($admin->foto_profil) {
            \Illuminate\Support\Facades\Storage::disk('public')->delete($admin->foto_profil);
        }

        $path = $this->new_foto_profil->store('profile-photos', 'public');
        
        // Use database update to ensure it saves correctly
        \App\Models\Admin::where('id_admin', $admin->id_admin)->update([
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

    public function checkWhatsAppStatus(): void
    {
        try {
            $response = \Illuminate\Support\Facades\Http::timeout(3)->get('http://localhost:3000/status');
            if ($response->successful()) {
                $data = $response->json();
                $this->waStatus = $data['status'] ?? 'disconnected';
            } else {
                $this->waStatus = 'disconnected';
            }
        } catch (\Exception $e) {
            $this->waStatus = 'offline';
        }

        if ($this->waStatus === 'disconnected') {
            $qrPath = public_path('qr.png');
            $this->hasQrCode = file_exists($qrPath);
            if ($this->hasQrCode) {
                $this->waQrTimestamp = (string) filemtime($qrPath);
            }
        } else {
            $this->hasQrCode = false;
            $this->waQrTimestamp = null;
        }
    }

    public function disconnectWhatsApp(): void
    {
        try {
            $response = \Illuminate\Support\Facades\Http::timeout(5)->post('http://localhost:3000/logout');
            if ($response->successful()) {
                session()->flash('success', 'Koneksi WhatsApp berhasil diputuskan.');
            } else {
                session()->flash('error', 'Gagal memutuskan koneksi WhatsApp.');
            }
        } catch (\Exception $e) {
            session()->flash('error', 'Gagal menghubungi WhatsApp Gateway Server.');
        }

        $this->checkWhatsAppStatus();
    }

    public function render()
    {
        return view('livewire.admin.profile');
    }
}
