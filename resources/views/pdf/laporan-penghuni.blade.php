<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Laporan Penghuni Aktif Rumah Nelayan - SIRUKUN</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'DejaVu Sans', sans-serif;
            font-size: 11px;
            color: #333;
            line-height: 1.4;
        }

        .kop-surat {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 2px;
        }
        
        .kop-surat, .kop-surat tr, .kop-surat td {
            border: none !important;
            padding: 0 !important;
        }

        .kop-logo {
            width: 20%;
            text-align: right;
            padding-right: 20px !important;
            vertical-align: middle;
        }

        .kop-logo img {
            width: 60px;
            height: auto;
        }

        .kop-text {
            width: 60%;
            text-align: center;
            vertical-align: middle;
        }

        .kop-pemda {
            font-size: 12px;
            font-weight: bold;
            letter-spacing: 0.5px;
            text-transform: uppercase;
            margin-bottom: 2px;
            color: #000;
        }

        .kop-dinas {
            font-size: 15px;
            font-weight: bold;
            letter-spacing: 0.5px;
            text-transform: uppercase;
            line-height: 1.2;
            color: #000;
        }

        .kop-alamat {
            font-size: 9px;
            font-style: italic;
            margin-top: 4px;
            color: #333;
        }

        .kop-line {
            border-bottom: 3px solid #000;
            margin-top: 5px;
            margin-bottom: 8px;
        }

        .laporan-title-container {
            text-align: center;
            margin-top: 10px;
            margin-bottom: 12px;
        }

        .laporan-title {
            font-size: 13px;
            font-weight: bold;
            text-transform: uppercase;
            margin-bottom: 2px;
            letter-spacing: 0.5px;
        }

        .laporan-subtitle {
            font-size: 9px;
            color: #555;
        }

        .tanggal-cetak-container {
            text-align: right;
            font-size: 9px;
            margin-bottom: 10px;
            font-style: italic;
        }

        .summary {
            margin-bottom: 15px;
        }

        .summary table {
            width: 100%;
            border-collapse: collapse;
        }

        .summary td {
            border: 1px solid #ddd;
            padding: 8px 12px;
            text-align: center;
            width: 33.33%;
        }

        .summary .label {
            font-size: 9px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: #888;
            margin-bottom: 3px;
        }

        .summary .value {
            font-size: 18px;
            font-weight: 700;
            color: #333;
        }

        .data-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 15px;
        }

        .data-table thead th {
            background-color: #4a3728;
            color: white;
            padding: 8px 6px;
            text-align: left;
            font-size: 10px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.3px;
        }

        .data-table tbody td {
            border: 1px solid #ddd;
            padding: 6px;
            font-size: 10px;
            vertical-align: middle;
        }

        .data-table tbody tr:nth-child(even) {
            background-color: #f9f7f5;
        }

        .unit-badge {
            background-color: #e9ecef;
            border: 1px solid #ced4da;
            padding: 2px 6px;
            border-radius: 4px;
            font-weight: bold;
            font-size: 9px;
            color: #495057;
            display: inline-block;
        }

        .footer {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            text-align: center;
            font-size: 9px;
            color: #aaa;
            border-top: 1px solid #ddd;
            padding-top: 5px;
        }
    </style>
</head>

<body>
    {{-- Kop Surat --}}
    <table class="kop-surat">
        <tr>
            <td class="kop-logo">
                <img src="{{ public_path('images/logo-kolaka-utara.png') }}">
            </td>
            <td class="kop-text">
                <div class="kop-pemda">PEMERINTAH KABUPATEN KOLAKA UTARA</div>
                <div class="kop-dinas">DINAS PERUMAHAN, KAWASAN PERMUKIMAN</div>
                <div class="kop-dinas">DAN PERTANAHAN</div>
                <div class="kop-alamat">Jl. Kompleks Perkantoran Pemkab Kab. Kolaka Utara</div>
            </td>
            <td style="width: 20%;"></td>
        </tr>
    </table>
    <div class="kop-line"></div>

    <div class="tanggal-cetak-container">
        Lasusua, {{ $tanggalCetak }}
    </div>

    <div class="laporan-title-container">
        <div class="laporan-title">LAPORAN PENGHUNI AKTIF RUMAH NELAYAN</div>
        <div class="laporan-subtitle">
            Dicetak oleh: {{ $namaPimpinan }}
            @if(!empty($filterInfo))
                | Filter Aktif: {{ implode(', ', $filterInfo) }}
            @endif
        </div>
    </div>

    {{-- Summary --}}
    <div class="summary">
        <table>
            <tr>
                <td>
                    <div class="label">Total Penghuni Aktif</div>
                    <div class="value">{{ $totalPenghuni }}</div>
                </td>
                <td>
                    <div class="label">Blok A</div>
                    <div class="value" style="color: #28a745;">{{ $blokA }}</div>
                </td>
                <td>
                    <div class="label">Blok B</div>
                    <div class="value" style="color: #17a2b8;">{{ $blokB }}</div>
                </td>
            </tr>
        </table>
    </div>

    {{-- Data Table --}}
    <table class="data-table">
        <thead>
            <tr>
                <th style="width: 5%; text-align: center;">No</th>
                <th style="width: 15%;">Unit Rumah</th>
                <th style="width: 25%;">Nama Kepala Keluarga</th>
                <th style="width: 18%;">NIK</th>
                <th style="width: 18%;">No. KK</th>
                <th style="width: 10%;">Tgl. Menempati</th>
                <th style="width: 9%; text-align: center;">Anggota Keluarga</th>
            </tr>
        </thead>
        <tbody>
            @forelse($penghuni as $index => $item)
                @php
                    $warga = $item->pengajuan->warga;
                @endphp
                <tr>
                    <td style="text-align: center;">{{ $index + 1 }}</td>
                    <td>
                        <span class="unit-badge">
                            Blok {{ $item->unitRumah->blok }} - Nomor {{ $item->unitRumah->nomor }}
                        </span>
                    </td>
                    <td><strong>{{ $warga->nama }}</strong><br><small style="color:#6c757d;">{{ $warga->telepon ?: '-' }}</small></td>
                    <td>{{ $warga->nik }}</td>
                    <td>{{ $warga->nkk }}</td>
                    <td>{{ $item->tanggal_masuk ? $item->tanggal_masuk->format('d/m/Y') : '-' }}</td>
                    <td style="text-align: center;">
                        <strong>{{ $warga->anggotaKeluarga ? $warga->anggotaKeluarga->count() : 0 }}</strong> orang
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" style="text-align: center; padding: 20px;" class="text-muted">
                        Tidak ada data penghuni aktif ditemukan
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    {{-- Footer --}}
    <div class="footer">
        SIRUKUN - Sistem Informasi Rukun Warga & Perumahan &copy; {{ date('Y') }}
    </div>
</body>

</html>
