<?php

use App\Models\KepalaDinas;
use App\Models\Warga;
use App\Models\Pengajuan;
use App\Models\UnitRumah;
use App\Models\Penempatan;
use App\Livewire\Pimpinan\LaporanPendaftar;
use App\Livewire\Pimpinan\LaporanPenghuni;
use App\Livewire\Pimpinan\LaporanPengganti;
use Livewire\Livewire;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->pimpinan = KepalaDinas::create([
        'nama' => 'Kepala Dinas Test',
        'email' => 'pimpinan.test@sirukun.com',
        'password' => bcrypt('password'),
    ]);
});

test('pimpinan can access laporan pendaftar page and download PDF', function () {
    $this->actingAs($this->pimpinan, 'kepala_dinas');

    $warga = Warga::create([
        'nik' => '1234567890123456',
        'nkk' => '1234567890123456',
        'nama' => 'Pendaftar Test',
        'alamat' => 'Alamat Test',
        'telepon' => '081234567890',
        'tempat_lahir' => 'Jakarta',
        'tanggal_lahir' => '1990-01-01',
        'password' => bcrypt('password'),
        'agama' => 'Islam',
    ]);

    $pengajuan = Pengajuan::create([
        'id_warga' => $warga->id_warga,
        'jenis_pengajuan' => \App\Enums\JenisPengajuan::MASUK,
        'status_pengajuan' => \App\Enums\StatusPengajuan::MENUNGGU,
    ]);

    // Test Livewire component
    Livewire::test(LaporanPendaftar::class)
        ->assertSee('Pendaftar Test')
        ->assertSee('1234567890123456')
        ->set('search', 'Pendaftar')
        ->assertSee('Pendaftar Test')
        ->set('search', 'Nonexistent')
        ->assertDontSee('Pendaftar Test');

    // Test PDF Route
    $response = $this->get(route('pimpinan.laporan.pendaftar.pdf', [
        'search' => 'Pendaftar',
        'status' => 'Menunggu',
        'jenis' => 'Masuk',
    ]));

    $response->assertStatus(200);
    $response->assertHeader('content-type', 'application/pdf');
});

test('pimpinan can access laporan penghuni page and download PDF', function () {
    $this->actingAs($this->pimpinan, 'kepala_dinas');

    $warga = Warga::create([
        'nik' => '1234567890123456',
        'nkk' => '1234567890123456',
        'nama' => 'Penghuni Test',
        'alamat' => 'Alamat Test',
        'telepon' => '081234567890',
        'tempat_lahir' => 'Jakarta',
        'tanggal_lahir' => '1990-01-01',
        'password' => bcrypt('password'),
        'agama' => 'Islam',
    ]);

    $unit = UnitRumah::create([
        'blok' => 'A',
        'nomor' => '10',
        'status_ketersediaan' => \App\Enums\StatusKetersediaan::DIHUNI,
    ]);

    $pengajuan = Pengajuan::create([
        'id_warga' => $warga->id_warga,
        'jenis_pengajuan' => \App\Enums\JenisPengajuan::MASUK,
        'status_pengajuan' => \App\Enums\StatusPengajuan::DISETUJUI,
    ]);

    $penempatan = Penempatan::create([
        'id_pengajuan' => $pengajuan->id_pengajuan,
        'id_unit' => $unit->id_unit,
        'tanggal_masuk' => now()->toDateString(),
        'tanggal_keluar' => null,
    ]);

    // Test Livewire component
    Livewire::test(LaporanPenghuni::class)
        ->assertSee('Penghuni Test')
        ->assertSee('Blok A - Nomor 10')
        ->set('search', 'Penghuni')
        ->assertSee('Penghuni Test')
        ->set('search', 'Nonexistent')
        ->assertDontSee('Penghuni Test');

    // Test PDF Route
    $response = $this->get(route('pimpinan.laporan.penghuni.pdf', [
        'search' => 'Penghuni',
        'blok' => 'A',
    ]));

    $response->assertStatus(200);
    $response->assertHeader('content-type', 'application/pdf');
});

test('pimpinan can access laporan pengganti page and download PDF', function () {
    $this->actingAs($this->pimpinan, 'kepala_dinas');

    $wargaLama = Warga::create([
        'nik' => '1111111111111111',
        'nkk' => '1111111111111111',
        'nama' => 'Budi Santoso',
        'alamat' => 'Alamat Test 1',
        'telepon' => '081234567891',
        'tempat_lahir' => 'Jakarta',
        'tanggal_lahir' => '1980-01-01',
        'password' => bcrypt('password'),
        'agama' => 'Islam',
    ]);

    $wargaBaru = Warga::create([
        'nik' => '2222222222222222',
        'nkk' => '2222222222222222',
        'nama' => 'Joko Susilo',
        'alamat' => 'Alamat Test 2',
        'telepon' => '081234567892',
        'tempat_lahir' => 'Jakarta',
        'tanggal_lahir' => '1990-01-01',
        'password' => bcrypt('password'),
        'agama' => 'Islam',
    ]);

    $unit = UnitRumah::create([
        'blok' => 'B',
        'nomor' => '20',
        'status_ketersediaan' => \App\Enums\StatusKetersediaan::DIHUNI,
    ]);

    $pengajuanLama = Pengajuan::create([
        'id_warga' => $wargaLama->id_warga,
        'jenis_pengajuan' => \App\Enums\JenisPengajuan::MASUK,
        'status_pengajuan' => \App\Enums\StatusPengajuan::DISETUJUI,
    ]);

    $penempatanLama = Penempatan::create([
        'id_pengajuan' => $pengajuanLama->id_pengajuan,
        'id_unit' => $unit->id_unit,
        'tanggal_masuk' => '2026-01-01',
        'tanggal_keluar' => '2026-05-01',
    ]);

    $pengajuanBaru = Pengajuan::create([
        'id_warga' => $wargaBaru->id_warga,
        'jenis_pengajuan' => \App\Enums\JenisPengajuan::MASUK,
        'status_pengajuan' => \App\Enums\StatusPengajuan::DISETUJUI,
    ]);

    $penempatanBaru = Penempatan::create([
        'id_pengajuan' => $pengajuanBaru->id_pengajuan,
        'id_unit' => $unit->id_unit,
        'tanggal_masuk' => '2026-05-02',
        'tanggal_keluar' => null,
    ]);

    // Test Livewire component
    Livewire::test(LaporanPengganti::class)
        ->assertSee('Budi Santoso')
        ->assertSee('Joko Susilo')
        ->assertSee('Blok B - Nomor 20')
        ->set('search', 'Budi')
        ->assertSee('Budi Santoso')
        ->set('search', 'Nonexistent')
        ->assertDontSee('Budi Santoso');

    // Test PDF Route
    $response = $this->get(route('pimpinan.laporan.pengganti.pdf', [
        'search' => 'Lama',
        'blok' => 'B',
    ]));

    $response->assertStatus(200);
    $response->assertHeader('content-type', 'application/pdf');
});
