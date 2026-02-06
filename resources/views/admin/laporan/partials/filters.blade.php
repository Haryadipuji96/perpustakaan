@switch($type)
    @case('peminjaman')
        <div>
            <label for="status" class="block text-sm font-medium text-gray-700 mb-1">
                Status
            </label>
            <select id="status" name="status" 
                    class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                <option value="">Semua Status</option>
                <option value="dipinjam" {{ request('status') == 'dipinjam' ? 'selected' : '' }}>Dipinjam</option>
                <option value="dikembalikan" {{ request('status') == 'dikembalikan' ? 'selected' : '' }}>Dikembalikan</option>
                <option value="terlambat" {{ request('status') == 'terlambat' ? 'selected' : '' }}>Terlambat</option>
            </select>
        </div>
        @break
    
    @case('buku')
        <div>
            <label for="jenis_koleksi" class="block text-sm font-medium text-gray-700 mb-1">
                Jenis Koleksi
            </label>
            <select id="jenis_koleksi" name="jenis_koleksi" 
                    class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                <option value="">Semua Jenis</option>
                @foreach($jenisKoleksiList as $jenis)
                    <option value="{{ $jenis->id_jenis_koleksi }}" {{ request('jenis_koleksi') == $jenis->id_jenis_koleksi ? 'selected' : '' }}>
                        {{ $jenis->nama_jenis_koleksi }}
                    </option>
                @endforeach
            </select>
        </div>
        @break
    
    @case('buku-belum-kembali')
        <div>
            <label for="filter_terlambat" class="block text-sm font-medium text-gray-700 mb-1">
                Filter Status
            </label>
            <select id="filter_terlambat" name="filter_terlambat" 
                    class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                <option value="">Semua</option>
                <option value="terlambat" {{ request('filter_terlambat') == 'terlambat' ? 'selected' : '' }}>Terlambat</option>
                <option value="masih_waktu" {{ request('filter_terlambat') == 'masih_waktu' ? 'selected' : '' }}>Masih Waktu</option>
            </select>
        </div>
        @break
    
    @case('rekap-harian')
        <div>
            <label for="tanggal" class="block text-sm font-medium text-gray-700 mb-1">
                Tanggal
            </label>
            <input type="date" id="tanggal" name="tanggal" 
                   value="{{ request('tanggal', date('Y-m-d')) }}"
                   class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
        </div>
        @break
    
    @case('denda')
        <div>
            <label for="min_denda" class="block text-sm font-medium text-gray-700 mb-1">
                Min. Denda (Rp)
            </label>
            <input type="number" id="min_denda" name="min_denda" 
                   value="{{ request('min_denda', '') }}"
                   placeholder="1000"
                   class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
        </div>
        @break
    
    @default
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">
                &nbsp;
            </label>
            <div class="h-10"></div>
        </div>
@endswitch