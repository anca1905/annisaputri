<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Laporan Keluhan Warga - SIRUKUN</title>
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
            width: 25%;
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
            vertical-align: top;
        }

        .data-table tbody tr:nth-child(even) {
            background-color: #f9f7f5;
        }

        .badge {
            display: inline-block;
            padding: 2px 8px;
            border-radius: 4px;
            font-size: 9px;
            font-weight: 600;
        }

        .badge-warning {
            background-color: #fff3cd;
            color: #856404;
        }

        .badge-info {
            background-color: #d1ecf1;
            color: #0c5460;
        }

        .badge-success {
            background-color: #d4edda;
            color: #155724;
        }

        .text-muted {
            color: #888;
        }

        .balasan-box {
            background-color: #f0f7f0;
            border: 1px solid #c3e6c3;
            border-radius: 4px;
            padding: 4px 6px;
            margin-top: 4px;
            font-size: 9px;
        }

        .balasan-label {
            font-weight: 600;
            color: #155724;
            font-size: 8px;
            text-transform: uppercase;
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

        .page-break {
            page-break-after: always;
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
        <div class="laporan-title">LAPORAN KELUHAN WARGA</div>
        <div class="laporan-subtitle">
            Dicetak oleh: {{ $namaPencetak }}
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
                    <div class="label">Total Keluhan</div>
                    <div class="value">{{ $totalKeluhan }}</div>
                </td>
                <td>
                    <div class="label">Menunggu</div>
                    <div class="value" style="color: #856404;">{{ $menunggu }}</div>
                </td>
                <td>
                    <div class="label">Diproses</div>
                    <div class="value" style="color: #0c5460;">{{ $diproses }}</div>
                </td>
                <td>
                    <div class="label">Selesai</div>
                    <div class="value" style="color: #155724;">{{ $selesai }}</div>
                </td>
            </tr>
        </table>
    </div>

    {{-- Data Table --}}
    <table class="data-table">
        <thead>
            <tr>
                <th style="width: 4%;">No</th>
                <th style="width: 14%;">Nama Warga</th>
                <th style="width: 10%;">NIK</th>
                <th style="width: 14%;">Judul Keluhan</th>
                <th style="width: 22%;">Isi Keluhan</th>
                <th style="width: 8%;">Status</th>
                <th style="width: 18%;">Balasan Admin</th>
                <th style="width: 10%;">Tanggal</th>
            </tr>
        </thead>
        <tbody>
            @foreach($keluhans as $index => $keluhan)
                <tr>
                    <td style="text-align: center;">{{ $index + 1 }}</td>
                    <td>{{ $keluhan->warga->nama }}</td>
                    <td>{{ $keluhan->warga->nik }}</td>
                    <td>{{ $keluhan->judul }}</td>
                    <td>{{ Str::limit($keluhan->isi, 120) }}</td>
                    <td>
                        @php
                            $colorMap = [
                                'Menunggu' => 'warning',
                                'Diproses' => 'info',
                                'Selesai'  => 'success',
                            ];
                            $badgeClass = $colorMap[$keluhan->status->value] ?? 'warning';
                        @endphp
                        <span class="badge badge-{{ $badgeClass }}">{{ $keluhan->status->getLabel() }}</span>
                    </td>
                    <td>
                        @if($keluhan->balasan)
                            <div class="balasan-box">
                                <div class="balasan-label">Balasan:</div>
                                {{ Str::limit($keluhan->balasan, 100) }}
                                @if($keluhan->dibalas_pada)
                                    <br><span class="text-muted">({{ $keluhan->dibalas_pada->format('d/m/Y') }})</span>
                                @endif
                            </div>
                        @else
                            <span class="text-muted">—</span>
                        @endif
                    </td>
                    <td>{{ $keluhan->created_at->format('d/m/Y') }}<br><span class="text-muted">{{ $keluhan->created_at->format('H:i') }}</span></td>
                </tr>
            @endforeach
        </tbody>
    </table>

    {{-- Footer --}}
    <div class="footer">
        SIRUKUN - Sistem Informasi Rukun Warga & Perumahan &copy; {{ date('Y') }}
    </div>
</body>

</html>
