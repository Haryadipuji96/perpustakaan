<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak Surat Peminjaman - {{ $peminjaman->no_transaksi_peminjaman }}</title>
    <style>
        @page {
            size: A4;
            margin: 25mm;
        }
        body {
            font-family: 'Segoe UI', 'Arial', sans-serif;
            line-height: 1.5;
            color: #1f2937;
            background-color: #f9fafb;
        }
        
        /* Header Styles */
        .letterhead {
            text-align: center;
            margin-bottom: 40px;
            padding-bottom: 30px;
            border-bottom: 3px solid #3b82f6;
            position: relative;
        }
        .letterhead h1 {
            font-size: 28px;
            margin: 0;
            color: #1e40af;
            font-weight: 800;
            letter-spacing: 1px;
        }
        .letterhead h2 {
            font-size: 20px;
            margin: 10px 0 0 0;
            color: #4b5563;
            font-weight: 600;
        }
        .letterhead::before {
            content: '';
            position: absolute;
            top: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 100px;
            height: 4px;
            background: linear-gradient(90deg, #3b82f6, #8b5cf6);
            border-radius: 2px;
        }
        
        /* Transaction Info Box */
        .transaction-header {
            background: linear-gradient(135deg, #3b82f6 0%, #1d4ed8 100%);
            color: white;
            padding: 20px;
            border-radius: 12px;
            margin-bottom: 30px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
        }
        .transaction-header h3 {
            margin: 0 0 15px 0;
            font-size: 18px;
            font-weight: 600;
        }
        .transaction-details {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 15px;
        }
        .detail-item {
            background: rgba(255, 255, 255, 0.1);
            padding: 12px;
            border-radius: 8px;
            backdrop-filter: blur(10px);
        }
        .detail-label {
            font-size: 12px;
            opacity: 0.9;
            margin-bottom: 5px;
            display: block;
        }
        .detail-value {
            font-size: 16px;
            font-weight: 600;
        }
        
        /* Status Badge */
        .status-badge {
            display: inline-flex;
            align-items: center;
            padding: 6px 16px;
            border-radius: 20px;
            font-size: 14px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .status-dipinjam {
            background: linear-gradient(135deg, #f59e0b, #d97706);
            color: white;
        }
        .status-terlambat {
            background: linear-gradient(135deg, #ef4444, #dc2626);
            color: white;
        }
        .status-dikembalikan {
            background: linear-gradient(135deg, #10b981, #059669);
            color: white;
        }
        
        /* Section Styles */
        .section {
            margin-bottom: 35px;
            page-break-inside: avoid;
        }
        .section-title {
            font-size: 18px;
            font-weight: 700;
            color: #1e40af;
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 2px solid #e5e7eb;
            position: relative;
        }
        .section-title::after {
            content: '';
            position: absolute;
            bottom: -2px;
            left: 0;
            width: 60px;
            height: 2px;
            background: linear-gradient(90deg, #3b82f6, #8b5cf6);
        }
        
        /* Card Layouts */
        .card-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 20px;
            margin-bottom: 25px;
        }
        .card {
            background: white;
            border: 1px solid #e5e7eb;
            border-radius: 12px;
            padding: 25px;
            box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.1);
            transition: transform 0.2s, box-shadow 0.2s;
        }
        .card:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1);
        }
        .card-title {
            font-size: 16px;
            font-weight: 600;
            color: #374151;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .card-title svg {
            width: 20px;
            height: 20px;
            color: #3b82f6;
        }
        .info-row {
            display: flex;
            justify-content: space-between;
            padding: 12px 0;
            border-bottom: 1px solid #f3f4f6;
        }
        .info-row:last-child {
            border-bottom: none;
        }
        .info-label {
            color: #6b7280;
            font-weight: 500;
        }
        .info-value {
            color: #1f2937;
            font-weight: 600;
            text-align: right;
            max-width: 60%;
        }
        
        /* Table Styles */
        .data-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
            margin-bottom: 25px;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.1);
        }
        .data-table th {
            background: linear-gradient(135deg, #f3f4f6, #e5e7eb);
            color: #374151;
            font-weight: 600;
            text-align: left;
            padding: 16px 20px;
            border-bottom: 2px solid #d1d5db;
        }
        .data-table td {
            padding: 16px 20px;
            border-bottom: 1px solid #e5e7eb;
            background: white;
        }
        .data-table tr:last-child td {
            border-bottom: none;
        }
        .data-table tr:hover td {
            background-color: #f9fafb;
        }
        
        /* Fine Information */
        .fine-alert {
            background: linear-gradient(135deg, #fee2e2, #fecaca);
            border: 1px solid #fca5a5;
            border-left: 4px solid #ef4444;
            border-radius: 12px;
            padding: 25px;
            margin-bottom: 30px;
        }
        .fine-alert-title {
            color: #991b1b;
            font-size: 18px;
            font-weight: 700;
            margin-bottom: 15px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .fine-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-top: 20px;
        }
        .fine-item {
            background: white;
            padding: 20px;
            border-radius: 8px;
            border: 1px solid #fca5a5;
        }
        .fine-label {
            color: #6b7280;
            font-size: 14px;
            margin-bottom: 8px;
        }
        .fine-value {
            color: #dc2626;
            font-size: 20px;
            font-weight: 800;
        }
        
        /* Terms and Conditions */
        .terms-box {
            background: linear-gradient(135deg, #f0f9ff, #e0f2fe);
            border: 1px solid #bae6fd;
            border-radius: 12px;
            padding: 25px;
            margin-bottom: 30px;
        }
        .terms-title {
            color: #0369a1;
            font-size: 16px;
            font-weight: 600;
            margin-bottom: 15px;
        }
        .terms-list {
            margin: 0;
            padding-left: 20px;
        }
        .terms-list li {
            margin-bottom: 10px;
            color: #1e40af;
        }
        
        /* Signature Section */
        .signature-section {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 40px;
            margin-top: 60px;
            padding-top: 40px;
            border-top: 2px dashed #d1d5db;
        }
        .signature-box {
            text-align: center;
        }
        .signature-title {
            color: #4b5563;
            margin-bottom: 40px;
            font-weight: 600;
        }
        .signature-line {
            height: 1px;
            background: linear-gradient(90deg, transparent, #374151, transparent);
            margin: 60px 0 15px 0;
        }
        .signature-name {
            color: #1f2937;
            font-weight: 600;
            margin-top: 10px;
        }
        .signature-id {
            color: #6b7280;
            font-size: 14px;
        }
        
        /* Footer */
        .footer {
            margin-top: 50px;
            text-align: center;
            color: #9ca3af;
            font-size: 12px;
            padding-top: 20px;
            border-top: 1px solid #e5e7eb;
        }
        
        /* Print Specific Styles */
        @media print {
            body {
                background-color: white;
                font-size: 12pt;
            }
            .container {
                max-width: 100%;
                padding: 0;
                box-shadow: none;
            }
            .screen-only {
                display: none !important;
            }
            .card {
                break-inside: avoid;
                box-shadow: none;
                border: 1px solid #d1d5db;
            }
            .card:hover {
                transform: none;
                box-shadow: none;
            }
            .transaction-header {
                break-inside: avoid;
            }
        }
        
        @media screen {
            .container {
                max-width: 800px;
                margin: 0 auto;
                background-color: white;
                padding: 40px;
                box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1);
                border-radius: 16px;
                margin-top: 20px;
                margin-bottom: 40px;
            }
            .screen-only {
                display: flex;
                justify-content: center;
                gap: 15px;
                margin-top: 30px;
                margin-bottom: 40px;
            }
        }
        
        /* Print Buttons */
        .print-btn {
            padding: 14px 28px;
            border: none;
            border-radius: 10px;
            font-weight: 600;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            transition: all 0.2s;
            font-size: 15px;
        }
        .btn-print {
            background: linear-gradient(135deg, #3b82f6, #1d4ed8);
            color: white;
        }
        .btn-print:hover {
            background: linear-gradient(135deg, #2563eb, #1e40af);
            transform: translateY(-2px);
            box-shadow: 0 10px 25px -5px rgba(59, 130, 246, 0.5);
        }
        .btn-back {
            background: linear-gradient(135deg, #6b7280, #4b5563);
            color: white;
        }
        .btn-back:hover {
            background: linear-gradient(135deg, #4b5563, #374151);
            transform: translateY(-2px);
            box-shadow: 0 10px 25px -5px rgba(107, 114, 128, 0.5);
        }
        .btn-pdf {
            background: linear-gradient(135deg, #10b981, #059669);
            color: white;
        }
        .btn-pdf:hover {
            background: linear-gradient(135deg, #059669, #047857);
            transform: translateY(-2px);
            box-shadow: 0 10px 25px -5px rgba(16, 185, 129, 0.5);
        }
        
        /* Utility Classes */
        .text-primary { color: #3b82f6; }
        .text-danger { color: #ef4444; }
        .text-success { color: #10b981; }
        .text-warning { color: #f59e0b; }
        .font-bold { font-weight: 700; }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .mb-3 { margin-bottom: 15px; }
        .mb-4 { margin-bottom: 20px; }
        .mb-6 { margin-bottom: 30px; }
        .mt-6 { margin-top: 30px; }
        .p-4 { padding: 20px; }
        
        /* QR Code Section */
        .qr-section {
            position: absolute;
            top: 20px;
            right: 20px;
            text-align: center;
        }
        .qr-label {
            font-size: 10px;
            color: #6b7280;
            margin-top: 5px;
        }
        
        /* Watermark */
        .watermark {
            position: fixed;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%) rotate(-45deg);
            font-size: 120px;
            color: rgba(59, 130, 246, 0.05);
            font-weight: 900;
            pointer-events: none;
            z-index: -1;
            white-space: nowrap;
        }
        
        @media print {
            .watermark {
                display: block;
            }
            .qr-section {
                position: fixed;
            }
        }
        @media screen {
            .watermark, .qr-section {
                display: none;
            }
        }
    </style>
</head>
<body>
    <!-- Watermark -->
    <div class="watermark">PERPUSTAKAAN</div>
    
    <div class="container">
        <!-- Letterhead -->
        <div class="letterhead">
            <h1>📚 PERPUSTAKAAN DIGITAL</h1>
            <h2>SURAT BUKTI RESMI PEMINJAMAN BUKU</h2>
            <p style="color: #6b7280; margin-top: 10px;">Nomor Dokumen: <strong class="text-primary">{{ $peminjaman->no_transaksi_peminjaman }}</strong></p>
        </div>

        <!-- Transaction Header -->
        <div class="transaction-header">
            <h3>📋 INFORMASI TRANSAKSI</h3>
            <div class="transaction-details">
                <div class="detail-item">
                    <span class="detail-label">No. Transaksi</span>
                    <span class="detail-value">{{ $peminjaman->no_transaksi_peminjaman }}</span>
                </div>
                <div class="detail-item">
                    <span class="detail-label">Tanggal Peminjaman</span>
                    <span class="detail-value">{{ \Carbon\Carbon::parse($peminjaman->tanggal_peminjaman)->translatedFormat('l, d F Y') }}</span>
                </div>
                <div class="detail-item">
                    <span class="detail-label">Jatuh Tempo</span>
                    <span class="detail-value">{{ \Carbon\Carbon::parse($peminjaman->tanggal_jatuh_tempo)->translatedFormat('d M Y') }}</span>
                </div>
                <div class="detail-item">
                    <span class="detail-label">Status</span>
                    <span class="detail-value">
                        @if($peminjaman->status == 'dipinjam')
                            @if($peminjaman->terlambat())
                                <span class="status-badge status-terlambat">TERLAMBAT</span>
                            @else
                                <span class="status-badge status-dipinjam">DIPINJAM</span>
                            @endif
                        @elseif($peminjaman->status == 'dikembalikan')
                            <span class="status-badge status-dikembalikan">DIKEMBALIKAN</span>
                        @endif
                    </span>
                </div>
            </div>
        </div>

        <!-- Card Grid Layout -->
        <div class="card-grid">
            <!-- Anggota Card -->
            <div class="card">
                <div class="card-title">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                    </svg>
                    INFORMASI ANGGOTA
                </div>
                <div class="info-row">
                    <span class="info-label">Kode Anggota</span>
                    <span class="info-value">{{ $peminjaman->anggota->kd_anggota ?? 'N/A' }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Nama Lengkap</span>
                    <span class="info-value">{{ $peminjaman->anggota->nm_anggota ?? 'N/A' }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Jenis Anggota</span>
                    <span class="info-value">{{ $peminjaman->anggota->jns_anggota ?? 'N/A' }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Jenis Kelamin</span>
                    <span class="info-value">{{ $peminjaman->anggota->jk == 'L' ? 'Laki-laki' : ($peminjaman->anggota->jk == 'P' ? 'Perempuan' : 'N/A') }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">No. Telepon</span>
                    <span class="info-value">{{ $peminjaman->anggota->no_hp ?? 'N/A' }}</span>
                </div>
            </div>

            <!-- Buku Card -->
            <div class="card">
                <div class="card-title">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                    </svg>
                    INFORMASI BUKU
                </div>
                <div class="info-row">
                    <span class="info-label">Kode Koleksi</span>
                    <span class="info-value">{{ $peminjaman->buku->kd_koleksi ?? 'N/A' }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Judul Buku</span>
                    <span class="info-value">{{ $peminjaman->buku->judul ?? 'N/A' }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Pengarang</span>
                    <span class="info-value">{{ $peminjaman->buku->pengarang ?? 'N/A' }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Penerbit</span>
                    <span class="info-value">{{ $peminjaman->buku->penerbit ?? 'N/A' }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Tahun Terbit</span>
                    <span class="info-value">{{ $peminjaman->buku->tahun ?? 'N/A' }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">ISBN</span>
                    <span class="info-value">{{ $peminjaman->buku->isbn ?? '-' }}</span>
                </div>
            </div>
        </div>

        <!-- Detailed Information Table -->
        <div class="section">
            <div class="section-title">📊 DETAIL INFORMASI</div>
            <table class="data-table">
                <tr>
                    <th>Item</th>
                    <th>Detail</th>
                    <th>Keterangan</th>
                </tr>
                <tr>
                    <td>Lama Peminjaman</td>
                    <td>{{ \Carbon\Carbon::parse($peminjaman->tanggal_peminjaman)->diffInDays($peminjaman->tanggal_jatuh_tempo) }} Hari</td>
                    <td>Maksimal sesuai kebijakan</td>
                </tr>
                <tr>
                    <td>Petugas</td>
                    <td>{{ $peminjaman->petugas->name ?? 'N/A' }}</td>
                    <td>Penanggung jawab transaksi</td>
                </tr>
                <tr>
                    <td>Jenis Koleksi</td>
                    <td>{{ $peminjaman->buku->jenisKoleksi->nama ?? 'N/A' }}</td>
                    <td>Kategori koleksi perpustakaan</td>
                </tr>
                <tr>
                    <td>Jenis Media</td>
                    <td>{{ $peminjaman->buku->jenisMedia->nama ?? 'N/A' }}</td>
                    <td>Format media buku</td>
                </tr>
                <tr>
                    <td>Status Buku</td>
                    <td>
                        @if($peminjaman->buku->status == 'available')
                            <span class="text-success font-bold">Tersedia</span>
                        @elseif($peminjaman->buku->status == 'unavailable')
                            <span class="text-danger font-bold">Tidak Tersedia</span>
                        @else
                            {{ $peminjaman->buku->status }}
                        @endif
                    </td>
                    <td>Status koleksi saat ini</td>
                </tr>
            </table>
        </div>

        <!-- Fine Information (if any) -->
        @if($denda > 0)
        <div class="section">
            <div class="section-title">⚠️ INFORMASI DENDA</div>
            <div class="fine-alert">
                <div class="fine-alert-title">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" width="24" height="24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.998-.833-2.732 0L4.732 16.5c-.77.833.192 2.5 1.732 2.5z"/>
                    </svg>
                    PERINGATAN: PENGEMBALIAN TERLAMBAT
                </div>
                <p style="color: #7f1d1d; margin-bottom: 20px;">
                    Pengembalian buku melebihi batas waktu akan dikenakan denda sesuai ketentuan perpustakaan.
                </p>
                <div class="fine-grid">
                    <div class="fine-item">
                        <div class="fine-label">Hari Keterlambatan</div>
                        <div class="fine-value">{{ $keterlambatan }} Hari</div>
                    </div>
                    <div class="fine-item">
                        <div class="fine-label">Denda per Hari</div>
                        <div class="fine-value">Rp {{ number_format($kebijakan->denda ?? 0, 0, ',', '.') }}</div>
                    </div>
                    <div class="fine-item">
                        <div class="fine-label">Total Denda</div>
                        <div class="fine-value" style="font-size: 24px;">Rp {{ number_format($denda, 0, ',', '.') }}</div>
                    </div>
                </div>
            </div>
        </div>
        @endif

        <!-- Terms and Conditions -->
        <div class="section">
            <div class="section-title">📝 KETENTUAN PEMINJAMAN</div>
            <div class="terms-box">
                <div class="terms-title">Syarat dan Ketentuan yang Berlaku:</div>
                <ol class="terms-list">
                    <li>Buku harus dikembalikan tepat waktu sesuai tanggal jatuh tempo yang tertera.</li>
                    <li>Kerusakan, kehilangan, atau coretan pada buku menjadi tanggung jawab penuh peminjam.</li>
                    <li>Denda keterlambatan dihitung per hari sesuai kebijakan yang berlaku.</li>
                    <li>Peminjaman berikutnya hanya dapat dilakukan setelah buku sebelumnya dikembalikan.</li>
                    <li>Surat ini merupakan bukti peminjaman yang sah dan wajib dibawa saat pengembalian.</li>
                    <li>Perpustakaan berhak menunda/membatalkan peminjaman jika melanggar ketentuan.</li>
                </ol>
            </div>
        </div>

        <!-- Signature Section -->
        <div class="signature-section">
            <div class="signature-box">
                <div class="signature-title">PEMINJAM</div>
                <div class="signature-line"></div>
                <div class="signature-name">{{ $peminjaman->anggota->nm_anggota ?? 'N/A' }}</div>
                <div class="signature-id">Kode: {{ $peminjaman->anggota->kd_anggota ?? 'N/A' }}</div>
                <div class="signature-id">{{ \Carbon\Carbon::parse($peminjaman->tanggal_peminjaman)->translatedFormat('d F Y') }}</div>
            </div>
            
            <div class="signature-box">
                <div class="signature-title">PETUGAS PERPUSTAKAAN</div>
                <div class="signature-line"></div>
                <div class="signature-name">{{ $peminjaman->petugas->name ?? 'N/A' }}</div>
                <div class="signature-id">Petugas Bertugas</div>
                <div class="signature-id">{{ \Carbon\Carbon::parse($peminjaman->created_at)->translatedFormat('d F Y') }}</div>
            </div>
            
            <div class="signature-box">
                <div class="signature-title">CAP & STAMPEL</div>
                <div class="signature-line"></div>
                <div style="color: #6b7280; font-size: 14px; margin-top: 15px;">
                    <div>Dokumen Sah</div>
                    <div>No. {{ $peminjaman->no_transaksi_peminjaman }}</div>
                </div>
            </div>
        </div>

        <!-- Footer -->
        <div class="footer">
            <p>Dokumen ini dicetak secara otomatis dari Sistem Perpustakaan Digital</p>
            <p>Tanggal Cetak: {{ \Carbon\Carbon::now()->translatedFormat('l, d F Y H:i:s') }}</p>
            <p style="font-size: 11px; color: #9ca3af; margin-top: 10px;">
                Dokumen ini sah tanpa tanda tangan basah karena dicetak dari sistem terkomputerisasi
            </p>
        </div>
    </div>

    <!-- Print Buttons (Screen Only) -->
    <div class="screen-only">
        <button onclick="window.print()" class="print-btn btn-print">
            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/>
            </svg>
            Cetak Dokumen
        </button>
        <button onclick="window.history.back()" class="print-btn btn-back">
            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
            Kembali
        </button>
        <button onclick="downloadAsPDF()" class="print-btn btn-pdf">
            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
            </svg>
            Download PDF
        </button>
    </div>

    <script>
        // Fungsi untuk download sebagai PDF
        function downloadAsPDF() {
            window.print();
        }

        // Optimasi untuk print
        window.addEventListener('beforeprint', function() {
            // Tambahkan kelas print optimization jika diperlukan
            document.body.classList.add('printing');
        });

        window.addEventListener('afterprint', function() {
            // Hapus kelas setelah print
            document.body.classList.remove('printing');
            // Optional: Kembali ke halaman sebelumnya
            // setTimeout(() => window.history.back(), 500);
        });

        // Auto focus untuk pengalaman terbaik
        document.addEventListener('DOMContentLoaded', function() {
            // Highlight penting untuk print
            const importantElements = document.querySelectorAll('.fine-value, .status-badge');
            importantElements.forEach(el => {
                el.style.boxShadow = '0 0 0 2px rgba(59, 130, 246, 0.1)';
            });
        });
    </script>
</body>
</html>