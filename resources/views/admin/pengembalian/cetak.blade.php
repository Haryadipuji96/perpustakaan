<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Nota Kembali</title>
    <style>
        body { font-family: monospace; font-size: 11px; margin: 0; padding: 5px; width: 70mm; }
        .center { text-align: center; }
        .divider { border-top: 1px dashed #000; margin: 5px 0; }
        .bold { font-weight: bold; }
        .denda { background: #ffeaa7; padding: 5px; }
        .no-denda { background: #55efc4; padding: 5px; text-align: center; }
    </style>
</head>
<body>
    <div class="center">
        <div class="bold">NOTA PENGEMBALIAN</div>
        <div>Perpustakaan Digital</div>
        <div>{{ \Carbon\Carbon::now()->format('d/m/Y H:i') }}</div>
        <div>No: {{ $pengembalian->no_transaksi_kembali }}</div>
    </div>
    
    <div class="divider"></div>
    
    <div>
        <div><span class="bold">Anggota:</span> {{ substr($pengembalian->peminjaman->anggota->nm_anggota ?? 'N/A', 0, 25) }}</div>
        <div><span class="bold">Kode:</span> {{ $pengembalian->peminjaman->anggota->kd_anggota ?? 'N/A' }}</div>
    </div>
    
    <div class="divider"></div>
    
    <div>
        <div><span class="bold">Buku:</span> {{ substr($pengembalian->peminjaman->buku->judul ?? 'N/A', 0, 30) }}</div>
        <div><span class="bold">Kode:</span> {{ $pengembalian->peminjaman->buku->kd_koleksi ?? 'N/A' }}</div>
    </div>
    
    <div class="divider"></div>
    
    <div>
        <div><span class="bold">Pinjam:</span> {{ \Carbon\Carbon::parse($pengembalian->peminjaman->tanggal_peminjaman)->format('d/m/Y') }}</div>
        <div><span class="bold">Jatuh Tempo:</span> {{ \Carbon\Carbon::parse($pengembalian->peminjaman->tanggal_jatuh_tempo)->format('d/m/Y') }}</div>
        <div><span class="bold">Kembali:</span> {{ \Carbon\Carbon::parse($pengembalian->tanggal_kembali)->format('d/m/Y H:i') }}</div>
    </div>
    
    <div class="divider"></div>
    
    @php
        $selisih = \Carbon\Carbon::parse($pengembalian->tanggal_kembali)->diffInDays(
            \Carbon\Carbon::parse($pengembalian->peminjaman->tanggal_jatuh_tempo), 
            false
        );
        $keterlambatan = $selisih < 0 ? abs($selisih) : 0;
    @endphp
    
    @if($pengembalian->denda > 0)
    <div class="denda">
        <div class="center bold">DENDA KETERLAMBATAN</div>
        <div>Telat: {{ $keterlambatan }} hari</div>
        <div> {{ number_format($pengembalian->snapshot_denda, 0, ',', '.') }}/hari</div>
        <div class="divider"></div>
        <div class="center bold">TOTAL: Rp {{ number_format($pengembalian->denda, 0, ',', '.') }}</div>
    </div>
    @else
    <div class="no-denda">
        ✅ TIDAK ADA DENDA
    </div>
    @endif
    
    <div class="divider"></div>
    
    <div>
        <div><span class="bold">Petugas:</span> {{ $pengembalian->petugas->name ?? 'N/A' }}</div>
        <div class="center" style="margin-top: 10px;">*** Terima kasih ***</div>
        <div class="center" style="font-size: 9px;">Nota sah pengembalian buku</div>
    </div>
    
    <script>
        window.onload = function() {
            window.print();
            setTimeout(() => window.close(), 500);
        };
    </script>
</body>
</html>