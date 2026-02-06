@switch($type)
    @case('peminjaman')
        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">No</th>
        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Tanggal</th>
        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">No. Transaksi</th>
        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Anggota</th>
        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Buku</th>
        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Jatuh Tempo</th>
        @break
    
    @case('pengembalian')
        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">No</th>
        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Tanggal</th>
        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">No. Transaksi</th>
        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Peminjaman</th>
        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Anggota</th>
        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Buku</th>
        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Denda</th>
        @break
    
    @case('anggota')
        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">No</th>
        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Kode</th>
        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Nama</th>
        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Jenis</th>
        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Total Peminjaman</th>
        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Terakhir Pinjam</th>
        @break
    
    @case('buku')
        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">No</th>
        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Kode</th>
        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Judul</th>
        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Pengarang</th>
        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Jenis Koleksi</th>
        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Total Dipinjam</th>
        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Stok</th>
        @break
    
    @case('buku-belum-kembali')
        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">No</th>
        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">No. Transaksi</th>
        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Anggota</th>
        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Buku</th>
        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Tanggal Pinjam</th>
        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Jatuh Tempo</th>
        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Terlambat</th>
        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Denda Potensial</th>
        @break
    
    @case('rekap-harian')
        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">No</th>
        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Jenis</th>
        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">No. Transaksi</th>
        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Anggota</th>
        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Buku</th>
        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Waktu</th>
        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Keterangan</th>
        @break
    
    @case('denda')
        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">No</th>
        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Tanggal</th>
        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">No. Transaksi</th>
        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Anggota</th>
        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Buku</th>
        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Denda</th>
        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Keterangan</th>
        @break
@endswitch