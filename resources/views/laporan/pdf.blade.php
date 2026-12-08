@php
    $jenis = $jenis ?? 'anggota';
    $anggotas = $anggotas ?? collect();
    $daftarDivisi = $daftarDivisi ?? collect();
    $kegiatans = $kegiatans ?? collect();
    $tanggalAwal = $tanggalAwal ?? null;
    $tanggalAkhir = $tanggalAkhir ?? null;
    $judul = match ($jenis) {
        'divisi' => 'Laporan Data Divisi',
        'kegiatan' => 'Laporan Data Jadwal Kegiatan',
        default => 'Laporan Data Master Anggota',
    };
    $labelTanggal = match (true) {
        $tanggalAwal && $tanggalAkhir => $tanggalAwal->locale('id')->translatedFormat('d M Y') . ' - ' . $tanggalAkhir->locale('id')->translatedFormat('d M Y'),
        (bool) $tanggalAwal => 'Mulai ' . $tanggalAwal->locale('id')->translatedFormat('d M Y'),
        (bool) $tanggalAkhir => 'Sampai ' . $tanggalAkhir->locale('id')->translatedFormat('d M Y'),
        default => 'Semua Tanggal',
    };
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>{{ $judul }} - PCV</title>
    <style>
        @page {
            margin: 14mm 13mm 16mm;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            color: #1e293b;
            font-family: Helvetica, Arial, sans-serif;
            font-size: 10pt;
        }

        .kop {
            width: 100%;
            padding-bottom: 8px;
            border-bottom: 2px solid #1d4ed8;
        }

        .kop-table {
            width: 100%;
            border-collapse: collapse;
        }

        .kop-table td {
            padding: 0;
            vertical-align: middle;
            border: 0;
        }

        .logo {
            width: 38px;
            height: 38px;
            background-color: #1d4ed8;
            color: #ffffff;
            font-size: 12pt;
            font-weight: bold;
            line-height: 38px;
            text-align: center;
        }

        .kop-table td.kop-text {
            padding-left: 10px;
        }

        .kop-nama {
            color: #1e3a8a;
            font-size: 14pt;
            font-weight: bold;
            letter-spacing: 0.5px;
        }

        .kop-sub {
            margin-top: 2px;
            color: #64748b;
            font-size: 8.5pt;
        }

        .judul {
            margin: 14px 0 2px;
            color: #1e293b;
            font-size: 13pt;
            font-weight: bold;
            text-align: center;
        }

        .meta {
            margin: 0 0 3px;
            color: #64748b;
            font-size: 9pt;
            text-align: center;
        }

        .filter {
            margin: 0 0 12px;
            color: #334155;
            font-size: 9pt;
            text-align: center;
        }

        .filter strong {
            color: #1e293b;
        }

        table.data {
            width: 100%;
            border-collapse: collapse;
            font-size: 10pt;
        }

        table.data thead th {
            padding: 6px;
            border: 1px solid #cbd5e1;
            background-color: #1d4ed8;
            color: #ffffff;
            font-size: 9pt;
            text-align: left;
        }

        table.data tbody td {
            padding: 6px;
            border: 1px solid #cbd5e1;
            vertical-align: top;
        }

        table.data.compact tbody td {
            padding: 5px 4px;
            font-size: 9pt;
        }

        table.data.compact thead th {
            font-size: 8.5pt;
        }

        table.data tbody tr {
            page-break-inside: avoid;
        }

        table.data tbody tr:nth-child(even) td {
            background-color: #f8fafc;
        }

        .center {
            text-align: center;
        }

        .nowrap {
            white-space: nowrap;
        }

        .status-aktif {
            color: #047857;
            font-weight: bold;
        }

        .status-nonaktif {
            color: #be123c;
            font-weight: bold;
        }

        .status-dibuka {
            color: #047857;
            font-weight: bold;
        }

        .status-ditutup {
            color: #be123c;
            font-weight: bold;
        }

        .status-draft {
            color: #475569;
            font-weight: bold;
        }

        .empty {
            padding: 18px 6px;
            color: #64748b;
            text-align: center;
        }

        .summary {
            margin-top: 6px;
            color: #475569;
            font-size: 9pt;
            text-align: right;
        }

        .ttd {
            width: 62mm;
            margin-top: 26px;
            margin-left: auto;
            page-break-inside: avoid;
            text-align: center;
        }

        .ttd-label {
            margin: 0;
            font-size: 10pt;
        }

        .ttd-space {
            height: 20mm;
        }

        .ttd-name {
            margin: 0;
            padding-top: 3px;
            border-top: 1px solid #334155;
            color: #1e293b;
            font-size: 10pt;
            font-weight: bold;
        }

        .footer-note {
            margin-top: 18px;
            color: #94a3b8;
            font-size: 8pt;
        }
    </style>
</head>
<body>
    <div class="kop">
        <table class="kop-table">
            <tr>
                <td style="width: 38px;">
                    <div class="logo">PCV</div>
                </td>
                <td class="kop-text">
                    <div class="kop-nama">PHOS CREATIVE VISUAL</div>
                    <div class="kop-sub">Komunitas Kreatif &bull; Panel Pengurus PCV</div>
                </td>
            </tr>
        </table>
    </div>

    <h1 class="judul">{{ $judul }}</h1>
    <p class="meta">Dicetak: {{ $tanggalCetak->locale('id')->translatedFormat('d F Y, H:i') }} WIB</p>
    @if ($jenis === 'anggota')
        <p class="filter">
            Divisi: <strong>{{ $divisi?->nama_divisi ?? 'Semua Divisi' }}</strong>
            &nbsp;|&nbsp;
            Status: <strong>{{ $status === '' ? 'Semua Status' : ucfirst($status) }}</strong>
            &nbsp;|&nbsp;
            Tanggal Daftar: <strong>{{ $labelTanggal }}</strong>
        </p>
    @elseif ($jenis === 'kegiatan')
        <p class="filter">Tanggal Kegiatan: <strong>{{ $labelTanggal }}</strong></p>
    @endif

    @if ($jenis === 'anggota')
        <table class="data">
            <colgroup>
                <col style="width: 5%;">
                <col style="width: 15%;">
                <col style="width: 24%;">
                <col style="width: 14%;">
                <col style="width: 5%;">
                <col style="width: 14%;">
                <col style="width: 12%;">
                <col style="width: 11%;">
            </colgroup>
            <thead>
                <tr>
                    <th class="center">No</th>
                    <th>Nomor Anggota</th>
                    <th>Nama Lengkap</th>
                    <th>Divisi</th>
                    <th class="center">L/P</th>
                    <th>No. WA</th>
                    <th>Tanggal Daftar</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($anggotas as $anggota)
                    <tr>
                        <td class="center">{{ $loop->iteration }}</td>
                        <td class="nowrap">{{ $anggota->nomor_anggota }}</td>
                        <td>{{ $anggota->nama_lengkap }}</td>
                        <td>{{ $anggota->divisi->nama_divisi }}</td>
                        <td class="center">{{ $anggota->jenis_kelamin }}</td>
                        <td class="nowrap">{{ $anggota->no_wa }}</td>
                        <td class="nowrap">{{ $anggota->created_at->copy()->timezone('Asia/Jakarta')->locale('id')->translatedFormat('d M Y') }}</td>
                        <td class="{{ $anggota->status === 'aktif' ? 'status-aktif' : 'status-nonaktif' }}">{{ ucfirst($anggota->status) }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="empty">Tidak ada data anggota sesuai filter.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <p class="summary">Total: {{ $anggotas->count() }} anggota</p>
    @elseif ($jenis === 'divisi')
        <table class="data">
            <colgroup>
                <col style="width: 8%;">
                <col style="width: 62%;">
                <col style="width: 30%;">
            </colgroup>
            <thead>
                <tr>
                    <th class="center">No</th>
                    <th>Nama Divisi</th>
                    <th class="center">Jumlah Anggota</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($daftarDivisi as $item)
                    <tr>
                        <td class="center">{{ $loop->iteration }}</td>
                        <td>{{ $item->nama_divisi }}</td>
                        <td class="center">{{ $item->anggotas_count }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="empty">Belum ada data divisi.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <p class="summary">Total: {{ $daftarDivisi->count() }} divisi</p>
    @else
        <table class="data compact">
            <colgroup>
                <col style="width: 4%;">
                <col style="width: 14%;">
                <col style="width: 23%;">
                <col style="width: 15%;">
                <col style="width: 12%;">
                <col style="width: 8%;">
                <col style="width: 8%;">
                <col style="width: 8%;">
                <col style="width: 8%;">
            </colgroup>
            <thead>
                <tr>
                    <th class="center">No</th>
                    <th>Kode</th>
                    <th>Nama Kegiatan</th>
                    <th>Lokasi</th>
                    <th>Tanggal</th>
                    <th class="center">Buka</th>
                    <th class="center">Batas</th>
                    <th class="center">Tutup</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($kegiatans as $item)
                    <tr>
                        <td class="center">{{ $loop->iteration }}</td>
                        <td class="nowrap">{{ $item->kode_kegiatan }}</td>
                        <td>{{ $item->nama_kegiatan }}</td>
                        <td>{{ $item->lokasi }}</td>
                        <td class="nowrap">{{ $item->tanggal->locale('id')->translatedFormat('d M Y') }}</td>
                        <td class="center">{{ substr($item->jam_buka_absen, 0, 5) }}</td>
                        <td class="center">{{ substr($item->batas_terlambat, 0, 5) }}</td>
                        <td class="center">{{ substr($item->jam_tutup_absen, 0, 5) }}</td>
                        <td class="{{ $item->status_sesi === 'dibuka' ? 'status-dibuka' : ($item->status_sesi === 'ditutup' ? 'status-ditutup' : 'status-draft') }}">{{ ucfirst($item->status_sesi) }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9" class="empty">Belum ada data jadwal kegiatan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <p class="summary">Total: {{ $kegiatans->count() }} kegiatan</p>
    @endif

    <div class="ttd">
        <p class="ttd-label">Pengurus PCV</p>
        <div class="ttd-space"></div>
        <p class="ttd-name">(&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;)</p>
    </div>

    <p class="footer-note">Dokumen ini dihasilkan otomatis oleh Panel Pengurus Phos Creative Visual.</p>
</body>
</html>
