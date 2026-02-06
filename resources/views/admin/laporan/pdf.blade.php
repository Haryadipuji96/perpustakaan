<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>{{ $title }} - Perpustakaan Digital</title>
    <style>
        /* Reset CSS */
        * { 
            margin: 0; 
            padding: 0; 
            box-sizing: border-box; 
        }
        
        body { 
            font-family: 'DejaVu Sans', Arial, Helvetica, sans-serif; 
            font-size: 12px; 
            line-height: 1.4;
            color: #333;
        }
        
        /* Header */
        .header { 
            text-align: center; 
            margin-bottom: 25px;
            border-bottom: 2px solid #3b82f6;
            padding-bottom: 15px;
        }
        
        .header h1 { 
            margin: 0; 
            font-size: 20px; 
            color: #1e40af;
            font-weight: bold;
        }
        
        .header p { 
            margin: 5px 0; 
            font-size: 12px; 
            color: #6b7280;
        }
        
        /* Info Section */
        .info-section {
            margin-bottom: 20px;
            padding: 15px;
            background-color: #f8fafc;
            border-radius: 5px;
            border: 1px solid #e5e7eb;
        }
        
        .info-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 10px;
        }
        
        .info-item {
            margin-bottom: 5px;
        }
        
        .info-label {
            font-weight: 600;
            color: #4b5563;
        }
        
        .info-value {
            color: #111827;
        }
        
        /* Stats */
        .stats-section {
            margin-bottom: 25px;
        }
        
        .stats-title {
            font-size: 14px;
            font-weight: 600;
            color: #374151;
            margin-bottom: 10px;
            padding-bottom: 5px;
            border-bottom: 1px solid #d1d5db;
        }
        
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 15px;
            margin-bottom: 15px;
        }
        
        .stat-card {
            padding: 12px;
            border: 1px solid #e5e7eb;
            border-radius: 6px;
            background-color: #f9fafb;
            text-align: center;
        }
        
        .stat-label {
            font-size: 11px;
            color: #6b7280;
            margin-bottom: 5px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        .stat-value {
            font-size: 16px;
            font-weight: 700;
            color: #1f2937;
        }
        
        /* Table */
        .table-container {
            margin-top: 20px;
            margin-bottom: 30px;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
            font-size: 10px;
        }
        
        th {
            background-color: #f3f4f6;
            border: 1px solid #d1d5db;
            padding: 8px 10px;
            text-align: left;
            font-weight: 600;
            color: #374151;
            font-size: 10px;
        }
        
        td {
            border: 1px solid #e5e7eb;
            padding: 6px 10px;
            color: #4b5563;
        }
        
        tr:nth-child(even) {
            background-color: #f9fafb;
        }
        
        .text-center {
            text-align: center;
        }
        
        .text-right {
            text-align: right;
        }
        
        .text-bold {
            font-weight: bold;
        }
        
        .text-red {
            color: #dc2626;
        }
        
        .text-green {
            color: #059669;
        }
        
        .text-yellow {
            color: #d97706;
        }
        
        /* Footer */
        .footer {
            margin-top: 40px;
            padding-top: 15px;
            border-top: 1px solid #d1d5db;
            text-align: center;
            font-size: 10px;
            color: #6b7280;
        }
        
        /* Print Styles */
        @media print {
            .no-print {
                display: none !important;
            }
            
            body {
                font-size: 11px;
            }
            
            table {
                font-size: 9px;
            }
            
            th, td {
                padding: 4px 6px;
            }
            
            .header h1 {
                font-size: 16px;
            }
            
            .page-break {
                page-break-before: always;
            }
        }
        
        /* Status badges */
        .badge {
            display: inline-block;
            padding: 3px 8px;
            border-radius: 12px;
            font-size: 9px;
            font-weight: 600;
            text-transform: uppercase;
        }
        
        .badge-dipinjam {
            background-color: #fef3c7;
            color: #92400e;
        }
        
        .badge-dikembalikan {
            background-color: #d1fae5;
            color: #065f46;
        }
        
        .badge-terlambat {
            background-color: #fee2e2;
            color: #991b1b;
        }
        
        .badge-available {
            background-color: #d1fae5;
            color: #065f46;
        }
        
        .badge-unavailable {
            background-color: #f3f4f6;
            color: #374151;
        }
        
        /* Utility classes */
        .mb-3 {
            margin-bottom: 15px;
        }
        
        .mt-3 {
            margin-top: 15px;
        }
        
        .p-3 {
            padding: 15px;
        }
    </style>
</head>
<body>
    <!-- Header -->
    <div class="header">
        <h1>{{ $title }}</h1>
        <p>Perpustakaan Digital - Laporan Sistem</p>
        
        <div class="info-section">
            <div class="info-grid">
                <div class="info-item">
                    <span class="info-label">Periode: </span>
                    <span class="info-value">{{ \Carbon\Carbon::parse($startDate)->translatedFormat('d F Y') }} s/d {{ \Carbon\Carbon::parse($endDate)->translatedFormat('d F Y') }}</span>
                </div>
                <div class="info-item">
                    <span class="info-label">Tanggal Cetak: </span>
                    <span class="info-value">{{ \Carbon\Carbon::now()->translatedFormat('d F Y H:i:s') }}</span>
                </div>
                <div class="info-item">
                    <span class="info-label">Jenis Laporan: </span>
                    <span class="info-value">{{ $title }}</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Statistics -->
    @if(!empty($stats))
    <div class="stats-section">
        <div class="stats-title">📊 Statistik Laporan</div>
        <div class="stats-grid">
            @foreach($stats as $key => $value)
                @if(!is_object($value) && !is_array($value) && $value !== null)
                    <div class="stat-card">
                        <div class="stat-label">
                            {{ ucwords(str_replace('_', ' ', $key)) }}
                        </div>
                        <div class="stat-value">
                            @if(strpos($key, 'denda') !== false || strpos($key, 'potensial') !== false || in_array($key, ['total_denda', 'rata_denda', 'tertinggi', 'terendah', 'total_denda_potensial']))
                                Rp {{ number_format($value, 0, ',', '.') }}
                            @elseif(is_numeric($value))
                                {{ number_format($value) }}
                            @else
                                {{ $value }}
                            @endif
                        </div>
                    </div>
                @endif
            @endforeach
        </div>
    </div>
    @endif

    <!-- Data Table -->
    <div class="table-container">
        <div class="stats-title">📋 Data Laporan</div>
        
        @if(($type == 'rekap-harian' && isset($laporanData['peminjaman']) && (($laporanData['peminjaman']->count() ?? 0) + ($laporanData['pengembalian']->count() ?? 0) > 0)) || 
            ($type != 'rekap-harian' && is_countable($laporanData) && $laporanData->count() > 0))
            
            @if($type == 'dashboard')
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>No. Transaksi</th>
                        <th>Anggota</th>
                        <th>Buku</th>
                        <th>Jatuh Tempo</th>
                        <th>Status</th>
                        <th>Denda Potensial</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($laporanData as $index => $item)
                        @php
                            $terlambat = \Carbon\Carbon::parse($item->tanggal_jatuh_tempo)->lt(\Carbon\Carbon::now());
                            $terlambatHari = $terlambat ? \Carbon\Carbon::parse($item->tanggal_jatuh_tempo)->diffInDays(\Carbon\Carbon::now()) : 0;
                            $dendaPotensial = $terlambatHari * ($item->snapshot_denda ?? 2000);
                        @endphp
                        <tr>
                            <td class="text-center">{{ $loop->iteration }}</td>
                            <td>{{ $item->no_transaksi_peminjaman }}</td>
                            <td>{{ $item->anggota->nm_anggota ?? '-' }}<br><small>{{ $item->anggota->kd_anggota ?? '-' }}</small></td>
                            <td>{{ $item->buku->judul ?? '-' }}<br><small>{{ $item->buku->kd_koleksi ?? '-' }}</small></td>
                            <td>{{ \Carbon\Carbon::parse($item->tanggal_jatuh_tempo)->format('d/m/Y') }}</td>
                            <td class="text-center">
                                @if($terlambat)
                                    <span class="badge badge-terlambat">{{ $terlambatHari }} hari</span>
                                @else
                                    <span class="badge badge-dipinjam">Aktif</span>
                                @endif
                            </td>
                            <td class="text-right {{ $dendaPotensial > 0 ? 'text-red' : '' }}">
                                Rp {{ number_format($dendaPotensial, 0, ',', '.') }}
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            
            @elseif($type == 'peminjaman')
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Tanggal</th>
                        <th>No. Transaksi</th>
                        <th>Anggota</th>
                        <th>Buku</th>
                        <th>Status</th>
                        <th>Jatuh Tempo</th>
                        <th>Petugas</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($laporanData as $index => $item)
                        @php
                            $terlambat = $item->status == 'dipinjam' && \Carbon\Carbon::parse($item->tanggal_jatuh_tempo)->lt(\Carbon\Carbon::now());
                        @endphp
                        <tr>
                            <td class="text-center">{{ $loop->iteration }}</td>
                            <td>{{ \Carbon\Carbon::parse($item->tanggal_peminjaman)->format('d/m/Y') }}</td>
                            <td>{{ $item->no_transaksi_peminjaman }}</td>
                            <td>{{ $item->anggota->nm_anggota ?? '-' }}<br><small>{{ $item->anggota->kd_anggota ?? '-' }}</small></td>
                            <td>{{ $item->buku->judul ?? '-' }}<br><small>{{ $item->buku->kd_koleksi ?? '-' }}</small></td>
                            <td class="text-center">
                                @if($item->status == 'dipinjam')
                                    @if($terlambat)
                                        <span class="badge badge-terlambat">Terlambat</span>
                                    @else
                                        <span class="badge badge-dipinjam">Dipinjam</span>
                                    @endif
                                @else
                                    <span class="badge badge-dikembalikan">Dikembalikan</span>
                                @endif
                            </td>
                            <td>{{ \Carbon\Carbon::parse($item->tanggal_jatuh_tempo)->format('d/m/Y') }}</td>
                            <td>{{ $item->petugas->name ?? '-' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            
            @elseif($type == 'pengembalian')
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Tanggal</th>
                        <th>No. Transaksi</th>
                        <th>Anggota</th>
                        <th>Buku</th>
                        <th>Denda</th>
                        <th>Keterangan</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($laporanData as $index => $item)
                        <tr>
                            <td class="text-center">{{ $loop->iteration }}</td>
                            <td>{{ \Carbon\Carbon::parse($item->tanggal_kembali)->format('d/m/Y') }}</td>
                            <td>{{ $item->no_transaksi_kembali }}</td>
                            <td>{{ $item->peminjaman->anggota->nm_anggota ?? '-' }}<br><small>{{ $item->peminjaman->anggota->kd_anggota ?? '-' }}</small></td>
                            <td>{{ $item->peminjaman->buku->judul ?? '-' }}<br><small>{{ $item->peminjaman->buku->kd_koleksi ?? '-' }}</small></td>
                            <td class="text-right {{ $item->denda > 0 ? 'text-red' : 'text-green' }}">
                                Rp {{ number_format($item->denda, 0, ',', '.') }}
                            </td>
                            <td>{{ $item->keterangan ?? '-' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            
            @elseif($type == 'anggota')
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Kode</th>
                        <th>Nama</th>
                        <th>Jenis</th>
                        <th>Total Peminjaman</th>
                        <th>Terakhir Pinjam</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($laporanData as $index => $item)
                        @php
                            $lastBorrow = $item->peminjaman->isNotEmpty() ? 
                                \Carbon\Carbon::parse($item->peminjaman->sortByDesc('tanggal_peminjaman')->first()->tanggal_peminjaman)->format('d/m/Y') : '-';
                        @endphp
                        <tr>
                            <td class="text-center">{{ $loop->iteration }}</td>
                            <td>{{ $item->kd_anggota }}</td>
                            <td>{{ $item->nm_anggota }}</td>
                            <td class="text-center">{{ ucfirst($item->jns_anggota) }}</td>
                            <td class="text-center {{ $item->peminjaman_count > 0 ? 'text-bold' : '' }}">
                                {{ $item->peminjaman_count }}
                            </td>
                            <td class="text-center">{{ $lastBorrow }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            
            @elseif($type == 'buku')
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Kode</th>
                        <th>Judul</th>
                        <th>Pengarang</th>
                        <th>Jenis Koleksi</th>
                        <th>Total Dipinjam</th>
                        <th>Stok</th>
                        <th>Tersedia</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($laporanData as $index => $item)
                        <tr>
                            <td class="text-center">{{ $loop->iteration }}</td>
                            <td>{{ $item->kd_koleksi }}</td>
                            <td>{{ $item->judul }}</td>
                            <td>{{ $item->pengarang }}</td>
                            <td>{{ $item->jenisKoleksi->nama_jenis_koleksi ?? '-' }}</td>
                            <td class="text-center {{ $item->peminjaman_count > 0 ? 'text-bold' : '' }}">
                                {{ $item->peminjaman_count }}
                            </td>
                            <td class="text-center">{{ $item->stok }}</td>
                            <td class="text-center {{ $item->tersedia == 0 ? 'text-red' : '' }}">
                                {{ $item->tersedia }}
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            
            @elseif($type == 'buku-belum-kembali')
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>No. Transaksi</th>
                        <th>Anggota</th>
                        <th>Buku</th>
                        <th>Tanggal Pinjam</th>
                        <th>Jatuh Tempo</th>
                        <th>Terlambat</th>
                        <th>Denda Potensial</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($laporanData as $index => $item)
                        @php
                            $terlambat = \Carbon\Carbon::parse($item->tanggal_jatuh_tempo)->lt(\Carbon\Carbon::now());
                            $terlambatHari = $terlambat ? \Carbon\Carbon::parse($item->tanggal_jatuh_tempo)->diffInDays(\Carbon\Carbon::now()) : 0;
                            $dendaPotensial = $terlambatHari * ($item->snapshot_denda ?? 2000);
                        @endphp
                        <tr>
                            <td class="text-center">{{ $loop->iteration }}</td>
                            <td>{{ $item->no_transaksi_peminjaman }}</td>
                            <td>{{ $item->anggota->nm_anggota ?? '-' }}<br><small>{{ $item->anggota->kd_anggota ?? '-' }}</small></td>
                            <td>{{ $item->buku->judul ?? '-' }}<br><small>{{ $item->buku->kd_koleksi ?? '-' }}</small></td>
                            <td>{{ \Carbon\Carbon::parse($item->tanggal_peminjaman)->format('d/m/Y') }}</td>
                            <td class="{{ $terlambat ? 'text-red' : '' }}">
                                {{ \Carbon\Carbon::parse($item->tanggal_jatuh_tempo)->format('d/m/Y') }}
                            </td>
                            <td class="text-center">
                                @if($terlambat)
                                    <span class="badge badge-terlambat">{{ $terlambatHari }} hari</span>
                                @else
                                    <span class="badge badge-dipinjam">Aktif</span>
                                @endif
                            </td>
                            <td class="text-right {{ $dendaPotensial > 0 ? 'text-red' : '' }}">
                                Rp {{ number_format($dendaPotensial, 0, ',', '.') }}
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            
            @elseif($type == 'rekap-harian')
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Jenis</th>
                        <th>No. Transaksi</th>
                        <th>Anggota</th>
                        <th>Buku</th>
                        <th>Waktu</th>
                        <th>Keterangan</th>
                    </tr>
                </thead>
                <tbody>
                    @php $no = 1; @endphp
                    @foreach($laporanData['peminjaman'] as $item)
                        <tr>
                            <td class="text-center">{{ $no++ }}</td>
                            <td class="text-center">
                                <span class="badge badge-dipinjam">PEMINJAMAN</span>
                            </td>
                            <td>{{ $item->no_transaksi_peminjaman }}</td>
                            <td>{{ $item->anggota->nm_anggota ?? '-' }}<br><small>{{ $item->anggota->kd_anggota ?? '-' }}</small></td>
                            <td>{{ $item->buku->judul ?? '-' }}<br><small>{{ $item->buku->kd_koleksi ?? '-' }}</small></td>
                            <td>{{ \Carbon\Carbon::parse($item->tanggal_peminjaman)->format('H:i') }}</td>
                            <td>Jatuh tempo: {{ \Carbon\Carbon::parse($item->tanggal_jatuh_tempo)->format('d/m/Y') }}</td>
                        </tr>
                    @endforeach
                    
                    @foreach($laporanData['pengembalian'] as $item)
                        <tr>
                            <td class="text-center">{{ $no++ }}</td>
                            <td class="text-center">
                                <span class="badge badge-dikembalikan">PENGEMBALIAN</span>
                            </td>
                            <td>{{ $item->no_transaksi_kembali }}</td>
                            <td>{{ $item->peminjaman->anggota->nm_anggota ?? '-' }}<br><small>{{ $item->peminjaman->anggota->kd_anggota ?? '-' }}</small></td>
                            <td>{{ $item->peminjaman->buku->judul ?? '-' }}<br><small>{{ $item->peminjaman->buku->kd_koleksi ?? '-' }}</small></td>
                            <td>{{ \Carbon\Carbon::parse($item->tanggal_kembali)->format('H:i') }}</td>
                            <td>
                                @if($item->denda > 0)
                                    <span class="text-red">Denda: Rp {{ number_format($item->denda, 0, ',', '.') }}</span>
                                @else
                                    <span class="text-green">Tepat waktu</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            
            @elseif($type == 'denda')
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Tanggal</th>
                        <th>No. Transaksi</th>
                        <th>Anggota</th>
                        <th>Buku</th>
                        <th>Denda</th>
                        <th>Keterangan</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($laporanData as $index => $item)
                        <tr>
                            <td class="text-center">{{ $loop->iteration }}</td>
                            <td>{{ \Carbon\Carbon::parse($item->tanggal_kembali)->format('d/m/Y') }}</td>
                            <td>{{ $item->no_transaksi_kembali }}</td>
                            <td>{{ $item->peminjaman->anggota->nm_anggota ?? '-' }}<br><small>{{ $item->peminjaman->anggota->kd_anggota ?? '-' }}</small></td>
                            <td>{{ $item->peminjaman->buku->judul ?? '-' }}<br><small>{{ $item->peminjaman->buku->kd_koleksi ?? '-' }}</small></td>
                            <td class="text-right text-red text-bold">
                                Rp {{ number_format($item->denda, 0, ',', '.') }}
                            </td>
                            <td>{{ $item->keterangan ?? '-' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            @endif
            
        @else
            <div style="text-align: center; padding: 30px; background-color: #f9fafb; border: 1px solid #e5e7eb; border-radius: 5px;">
                <p style="color: #6b7280; font-style: italic;">Tidak ada data untuk laporan ini</p>
                <p style="color: #9ca3af; font-size: 11px;">Coba ubah filter atau periode tanggal</p>
            </div>
        @endif
    </div>

    <!-- Footer -->
    <div class="footer">
        <p>Laporan ini dibuat secara otomatis oleh Sistem Perpustakaan Digital</p>
        <p>Halaman 1/1 | {{ \Carbon\Carbon::now()->translatedFormat('d F Y H:i:s') }}</p>
        <p style="margin-top: 10px; font-size: 9px; color: #9ca3af;">
            © {{ date('Y') }} Perpustakaan Digital. Hak cipta dilindungi undang-undang.
        </p>
    </div>

    <!-- Watermark (optional) -->
    <div style="position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%) rotate(-45deg); opacity: 0.05; font-size: 80px; font-weight: bold; color: #000; z-index: -1; pointer-events: none;">
        LAPORAN RESMI
    </div>
</body>
</html>