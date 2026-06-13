<?php

use App\Models\Warga;
use App\Models\AnggotaKeluarga;
use Livewire\Livewire;
use App\Livewire\Warga\KeluargaManagement;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('warga can access keluarga management page when authenticated', function () {
    $warga = Warga::create([
        'nik' => '1234567890123456',
        'nkk' => '1234567890123456',
        'nama' => 'Test Warga',
        'alamat' => 'Test Alamat',
        'telepon' => '081234567890',
        'tempat_lahir' => 'Jakarta',
        'tanggal_lahir' => '1990-01-01',
        'password' => bcrypt('password'),
        'agama' => 'Islam',
    ]);

    $response = $this->actingAs($warga, 'warga')->get(route('warga.keluarga'));
    $response->assertStatus(200);
});

test('warga can add, edit, and delete family members via Livewire component', function () {
    $warga = Warga::create([
        'nik' => '1234567890123456',
        'nkk' => '1234567890123456',
        'nama' => 'Test Warga',
        'alamat' => 'Test Alamat',
        'telepon' => '081234567890',
        'tempat_lahir' => 'Jakarta',
        'tanggal_lahir' => '1990-01-01',
        'password' => bcrypt('password'),
        'agama' => 'Islam',
    ]);

    $this->actingAs($warga, 'warga');

    // Test Create / Save
    Livewire::test(KeluargaManagement::class)
        ->set('nik', '1234567890123457')
        ->set('nama', 'Istri Test')
        ->set('hubungan', 'Istri')
        ->set('telepon', '081234567891')
        ->set('tempat_lahir', 'Bandung')
        ->set('tanggal_lahir', '1992-02-02')
        ->set('agama', 'Islam')
        ->call('save')
        ->assertHasNoErrors();

    $this->assertDatabaseHas('anggota_keluarga', [
        'nik' => '1234567890123457',
        'nama' => 'Istri Test',
        'hubungan' => 'Istri',
        'id_warga' => $warga->id_warga,
    ]);

    $anggota = AnggotaKeluarga::first();

    // Test Edit / Update
    Livewire::test(KeluargaManagement::class)
        ->call('openEditModal', $anggota->id_anggota_keluarga)
        ->assertSet('nama', 'Istri Test')
        ->set('nama', 'Istri Test Updated')
        ->call('save')
        ->assertHasNoErrors();

    $this->assertDatabaseHas('anggota_keluarga', [
        'id_anggota_keluarga' => $anggota->id_anggota_keluarga,
        'nama' => 'Istri Test Updated',
    ]);

    // Test Delete
    Livewire::test(KeluargaManagement::class)
        ->call('confirmDelete', $anggota->id_anggota_keluarga)
        ->assertSet('editingAnggotaId', $anggota->id_anggota_keluarga)
        ->call('deleteAnggota')
        ->assertHasNoErrors();

    $this->assertDatabaseMissing('anggota_keluarga', [
        'id_anggota_keluarga' => $anggota->id_anggota_keluarga,
    ]);
});

test('admin can view warga profile and family members details', function () {
    $admin = \App\Models\Admin::create([
        'email' => 'admin@gmail.com',
        'password' => bcrypt('password'),
        'telepon' => '081234567895',
    ]);

    $warga = Warga::create([
        'nik' => '1234567890123456',
        'nkk' => '1234567890123456',
        'nama' => 'Test Warga',
        'alamat' => 'Test Alamat',
        'telepon' => '081234567890',
        'tempat_lahir' => 'Jakarta',
        'tanggal_lahir' => '1990-01-01',
        'password' => bcrypt('password'),
        'agama' => 'Islam',
    ]);

    $anggota = AnggotaKeluarga::create([
        'id_warga' => $warga->id_warga,
        'nik' => '1234567890123457',
        'nama' => 'Istri Test',
        'hubungan' => 'Istri',
        'telepon' => '081234567891',
        'tempat_lahir' => 'Bandung',
        'tanggal_lahir' => '1992-02-02',
        'agama' => 'Islam',
    ]);

    $this->actingAs($admin, 'admin');

    Livewire::test(\App\Livewire\Admin\WargaManagement::class)
        ->call('showDetail', $warga->id_warga)
        ->assertSet('showDetailModal', true)
        ->assertSet('viewingWarga.id_warga', $warga->id_warga)
        ->assertSet('viewingWarga.anggotaKeluarga.0.nama', 'Istri Test')
        ->call('closeDetailModal')
        ->assertSet('showDetailModal', false)
        ->assertSet('viewingWarga', null);
});

test('guest can view selected occupied unit details and family members list on landing page', function () {
    $warga = Warga::create([
        'nik' => '1234567890123456',
        'nkk' => '1234567890123456',
        'nama' => 'Test Warga',
        'alamat' => 'Test Alamat',
        'telepon' => '081234567890',
        'tempat_lahir' => 'Jakarta',
        'tanggal_lahir' => '1990-01-01',
        'password' => bcrypt('password'),
        'agama' => 'Islam',
    ]);

    $anggota = AnggotaKeluarga::create([
        'id_warga' => $warga->id_warga,
        'nik' => '1234567890123457',
        'nama' => 'Istri Test',
        'hubungan' => 'Istri',
        'telepon' => '081234567891',
        'tempat_lahir' => 'Bandung',
        'tanggal_lahir' => '1992-02-02',
        'agama' => 'Islam',
    ]);

    $unit = \App\Models\UnitRumah::create([
        'blok' => 'B',
        'nomor' => '33',
        'status_ketersediaan' => \App\Enums\StatusKetersediaan::DIHUNI,
    ]);

    $pengajuan = \App\Models\Pengajuan::create([
        'id_warga' => $warga->id_warga,
        'jenis_pengajuan' => \App\Enums\JenisPengajuan::MASUK,
        'status_pengajuan' => \App\Enums\StatusPengajuan::DISETUJUI,
    ]);

    $penempatan = \App\Models\Penempatan::create([
        'id_pengajuan' => $pengajuan->id_pengajuan,
        'id_unit' => $unit->id_unit,
        'tanggal_masuk' => now()->toDateString(),
    ]);

    Livewire::test(\App\Livewire\Guest\LandingPage::class)
        ->call('selectUnit', $unit->id_unit)
        ->assertSet('selectedUnitId', $unit->id_unit)
        ->assertSee('Istri Test')
        ->assertSee('Istri')
        ->call('closeUnitDetail')
        ->assertSet('selectedUnitId', null);
});

test('admin dashboard renders successfully with stats and charts variables', function () {
    $admin = \App\Models\Admin::create([
        'email' => 'admin2@gmail.com',
        'password' => bcrypt('password'),
        'telepon' => '081234567896',
    ]);

    $this->actingAs($admin, 'admin');

    Livewire::test(\App\Livewire\Admin\Dashboard::class)
        ->assertViewHas('totalWarga')
        ->assertViewHas('totalUnitRumah')
        ->assertViewHas('unitRumahTersedia')
        ->assertViewHas('unitRumahDihuni')
        ->assertViewHas('unitRumahRenovasi')
        ->assertViewHas('pengajuanMenunggu')
        ->assertViewHas('pengajuanDisetujui')
        ->assertViewHas('pengajuanDitolak')
        ->assertViewHas('penempatanAktif');
});

test('pimpinan dashboard renders successfully with stats and charts variables', function () {
    $pimpinan = \App\Models\KepalaDinas::create([
        'nama' => 'Pimpinan Test',
        'email' => 'pimpinan@gmail.com',
        'password' => bcrypt('password'),
    ]);

    $this->actingAs($pimpinan, 'kepala_dinas');

    Livewire::test(\App\Livewire\Pimpinan\Dashboard::class)
        ->assertViewHas('totalWarga')
        ->assertViewHas('totalUnit')
        ->assertViewHas('unitDihuni')
        ->assertViewHas('unitTersedia')
        ->assertViewHas('unitRenovasi')
        ->assertViewHas('pengajuanMenunggu')
        ->assertViewHas('pengajuanDisetujui')
        ->assertViewHas('pengajuanDitolak');
});



