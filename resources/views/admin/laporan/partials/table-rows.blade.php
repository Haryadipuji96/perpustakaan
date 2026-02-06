@switch($type)
    @case('peminjaman')
        @foreach($laporanData as $index => $item)
            <tr class="hover:bg-gray-50">
                <td class="px-6 py-4 whitespace-nowrap">{{ $loop->iteration }}</td>
                <td class="px-6 py-4 whitespace-nowrap">{{ \Carbon\Carbon::parse($item->tanggal_peminjaman)->format('d/m/Y') }}</td>
                <td class="px-6 py-4 whitespace-nowrap">
                    <span class="font-mono text-sm">{{ $item->no_transaksi_peminjaman }}</span>
                </td>
                <td class="px-6 py-4">
                    <div>
                        <p class="font-medium">{{ $item->anggota->nm_anggota ?? '-' }}</p>
                        <p class="text-sm text-gray-500">{{ $item->anggota->kd_anggota ?? '-' }}</p>
                    </div>
                </td>
                <td class="px-6 py-4">
                    <div>
                        <p class="font-medium">{{ $item->buku->judul ?? '-' }}</p>
                        <p class="text-sm text-gray-500">{{ $item->buku->kd_koleksi ?? '-' }}</p>
                    </div>
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                    @php
                        $statusColors = [
                            'dipinjam' => 'bg-yellow-100 text-yellow-800',
                            'dikembalikan' => 'bg-green-100 text-green-800',
                            'terlambat' => 'bg-red-100 text-red-800',
                        ];
                    @endphp
                    <span class="px-2 py-1 text-xs font-semibold rounded-full {{ $statusColors[$item->status] ?? 'bg-gray-100' }}">
                        {{ $item->status }}
                    </span>
                </td>
                <td class="px-6 py-4 whitespace-nowrap">{{ \Carbon\Carbon::parse($item->tanggal_jatuh_tempo)->format('d/m/Y') }}</td>
            </tr>
        @endforeach
        @break
    
    @case('pengembalian')
        @foreach($laporanData as $index => $item)
            <tr class="hover:bg-gray-50">
                <td class="px-6 py-4 whitespace-nowrap">{{ $loop->iteration }}</td>
                <td class="px-6 py-4 whitespace-nowrap">{{ \Carbon\Carbon::parse($item->tanggal_kembali)->format('d/m/Y') }}</td>
                <td class="px-6 py-4 whitespace-nowrap">
                    <span class="font-mono text-sm">{{ $item->no_transaksi_kembali }}</span>
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                    <span class="font-mono text-sm">{{ $item->peminjaman->no_transaksi_peminjaman ?? '-' }}</span>
                </td>
                <td class="px-6 py-4">
                    <div>
                        <p class="font-medium">{{ $item->peminjaman->anggota->nm_anggota ?? '-' }}</p>
                        <p class="text-sm text-gray-500">{{ $item->peminjaman->anggota->kd_anggota ?? '-' }}</p>
                    </div>
                </td>
                <td class="px-6 py-4">
                    <div>
                        <p class="font-medium">{{ $item->peminjaman->buku->judul ?? '-' }}</p>
                        <p class="text-sm text-gray-500">{{ $item->peminjaman->buku->kd_koleksi ?? '-' }}</p>
                    </div>
                </td>
                <td class="px-6 py-4 whitespace-nowrap {{ $item->denda > 0 ? 'text-red-600 font-bold' : 'text-green-600' }}">
                    Rp {{ number_format($item->denda, 0, ',', '.') }}
                </td>
            </tr>
        @endforeach
        @break
    
    @case('anggota')
        @foreach($laporanData as $index => $item)
            <tr class="hover:bg-gray-50">
                <td class="px-6 py-4 whitespace-nowrap">{{ $loop->iteration }}</td>
                <td class="px-6 py-4 whitespace-nowrap">
                    <span class="font-mono font-bold">{{ $item->kd_anggota }}</span>
                </td>
                <td class="px-6 py-4">
                    <p class="font-medium">{{ $item->nm_anggota }}</p>
                </td>
                <td class="px-6 py-4 whitespace-nowrap">{{ $item->jns_anggota }}</td>
                <td class="px-6 py-4 whitespace-nowrap text-center">
                    <span class="px-3 py-1 rounded-full bg-blue-100 text-blue-800 font-bold">
                        {{ $item->peminjaman_count }}
                    </span>
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                    @if($item->peminjaman_count > 0)
                        {{ optional($item->peminjaman->sortByDesc('tanggal_peminjaman')->first())->tanggal_peminjaman->format('d/m/Y') ?? '-' }}
                    @else
                        -
                    @endif
                </td>
            </tr>
        @endforeach
        @break
    
    @case('buku')
        @foreach($laporanData as $index => $item)
            <tr class="hover:bg-gray-50">
                <td class="px-6 py-4 whitespace-nowrap">{{ $loop->iteration }}</td>
                <td class="px-6 py-4 whitespace-nowrap">
                    <span class="font-mono font-bold">{{ $item->kd_koleksi }}</span>
                </td>
                <td class="px-6 py-4">
                    <p class="font-medium">{{ $item->judul }}</p>
                </td>
                <td class="px-6 py-4 whitespace-nowrap">{{ $item->pengarang }}</td>
                <td class="px-6 py-4 whitespace-nowrap">
                    <span class="px-2 py-1 text-xs bg-purple-100 text-purple-800 rounded">
                        {{ $item->jenisKoleksi->nama_jenis_koleksi ?? '-' }}
                    </span>
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-center">
                    <span class="px-3 py-1 rounded-full {{ $item->peminjaman_count > 0 ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800' }} font-bold">
                        {{ $item->peminjaman_count }}
                    </span>
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                    <div class="flex items-center">
                        <span class="font-medium">{{ $item->tersedia }}</span>
                        <span class="text-gray-400 mx-1">/</span>
                        <span>{{ $item->stok }}</span>
                    </div>
                </td>
            </tr>
        @endforeach
        @break
    
    @case('buku-belum-kembali')
        @foreach($laporanData as $index => $item)
            @php
                $terlambat = $item->terlambat();
                $terlambatHari = $terlambat ? \Carbon\Carbon::parse($item->tanggal_jatuh_tempo)->diffInDays(now()) : 0;
                $dendaPotensial = $item->hitungDenda();
            @endphp
            <tr class="hover:bg-gray-50 {{ $terlambat ? 'alert-terlambat' : '' }}">
                <td class="px-6 py-4 whitespace-nowrap">{{ $loop->iteration }}</td>
                <td class="px-6 py-4 whitespace-nowrap">
                    <span class="font-mono text-sm font-bold">{{ $item->no_transaksi_peminjaman }}</span>
                </td>
                <td class="px-6 py-4">
                    <div>
                        <p class="font-medium">{{ $item->anggota->nm_anggota ?? '-' }}</p>
                        <p class="text-sm text-gray-500">{{ $item->anggota->kd_anggota ?? '-' }}</p>
                    </div>
                </td>
                <td class="px-6 py-4">
                    <div>
                        <p class="font-medium">{{ $item->buku->judul ?? '-' }}</p>
                        <p class="text-sm text-gray-500">{{ $item->buku->kd_koleksi ?? '-' }}</p>
                    </div>
                </td>
                <td class="px-6 py-4 whitespace-nowrap">{{ \Carbon\Carbon::parse($item->tanggal_peminjaman)->format('d/m/Y') }}</td>
                <td class="px-6 py-4 whitespace-nowrap {{ $terlambat ? 'text-red-600 font-bold' : '' }}">
                    {{ \Carbon\Carbon::parse($item->tanggal_jatuh_tempo)->format('d/m/Y') }}
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                    @if($terlambat)
                        <span class="px-3 py-1 text-xs bg-red-100 text-red-800 rounded-full font-bold">
                            {{ $terlambatHari }} hari
                        </span>
                    @else
                        <span class="px-3 py-1 text-xs bg-green-100 text-green-800 rounded-full">
                            Tepat waktu
                        </span>
                    @endif
                </td>
                <td class="px-6 py-4 whitespace-nowrap font-bold {{ $dendaPotensial > 0 ? 'text-red-600' : '' }}">
                    Rp {{ number_format($dendaPotensial, 0, ',', '.') }}
                </td>
            </tr>
        @endforeach
        @break
    
    @case('rekap-harian')
        @php
            $no = 1;
        @endphp
        <!-- Peminjaman Hari Ini -->
        @foreach($laporanData['peminjaman'] as $item)
            <tr class="hover:bg-gray-50">
                <td class="px-6 py-4 whitespace-nowrap">{{ $no++ }}</td>
                <td class="px-6 py-4 whitespace-nowrap">
                    <span class="px-2 py-1 text-xs bg-blue-100 text-blue-800 rounded">PEMINJAMAN</span>
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                    <span class="font-mono text-sm">{{ $item->no_transaksi_peminjaman }}</span>
                </td>
                <td class="px-6 py-4">
                    <div>
                        <p class="font-medium">{{ $item->anggota->nm_anggota ?? '-' }}</p>
                        <p class="text-sm text-gray-500">{{ $item->anggota->kd_anggota ?? '-' }}</p>
                    </div>
                </td>
                <td class="px-6 py-4">
                    <div>
                        <p class="font-medium">{{ $item->buku->judul ?? '-' }}</p>
                        <p class="text-sm text-gray-500">{{ $item->buku->kd_koleksi ?? '-' }}</p>
                    </div>
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                    {{ \Carbon\Carbon::parse($item->tanggal_peminjaman)->format('H:i') }}
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                    Jatuh tempo: {{ \Carbon\Carbon::parse($item->tanggal_jatuh_tempo)->format('d/m/Y') }}
                </td>
            </tr>
        @endforeach
        
        <!-- Pengembalian Hari Ini -->
        @foreach($laporanData['pengembalian'] as $item)
            <tr class="hover:bg-gray-50">
                <td class="px-6 py-4 whitespace-nowrap">{{ $no++ }}</td>
                <td class="px-6 py-4 whitespace-nowrap">
                    <span class="px-2 py-1 text-xs bg-green-100 text-green-800 rounded">PENGEMBALIAN</span>
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                    <span class="font-mono text-sm">{{ $item->no_transaksi_kembali }}</span>
                </td>
                <td class="px-6 py-4">
                    <div>
                        <p class="font-medium">{{ $item->peminjaman->anggota->nm_anggota ?? '-' }}</p>
                        <p class="text-sm text-gray-500">{{ $item->peminjaman->anggota->kd_anggota ?? '-' }}</p>
                    </div>
                </td>
                <td class="px-6 py-4">
                    <div>
                        <p class="font-medium">{{ $item->peminjaman->buku->judul ?? '-' }}</p>
                        <p class="text-sm text-gray-500">{{ $item->peminjaman->buku->kd_koleksi ?? '-' }}</p>
                    </div>
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                    {{ \Carbon\Carbon::parse($item->tanggal_kembali)->format('H:i') }}
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                    @if($item->denda > 0)
                        <span class="text-red-600 font-medium">Denda: Rp {{ number_format($item->denda, 0, ',', '.') }}</span>
                    @else
                        <span class="text-green-600">Tepat waktu</span>
                    @endif
                </td>
            </tr>
        @endforeach
        @break
    
    @case('denda')
        @foreach($laporanData as $index => $item)
            <tr class="hover:bg-gray-50">
                <td class="px-6 py-4 whitespace-nowrap">{{ $loop->iteration }}</td>
                <td class="px-6 py-4 whitespace-nowrap">{{ \Carbon\Carbon::parse($item->tanggal_kembali)->format('d/m/Y') }}</td>
                <td class="px-6 py-4 whitespace-nowrap">
                    <span class="font-mono text-sm">{{ $item->no_transaksi_kembali }}</span>
                </td>
                <td class="px-6 py-4">
                    <div>
                        <p class="font-medium">{{ $item->peminjaman->anggota->nm_anggota ?? '-' }}</p>
                        <p class="text-sm text-gray-500">{{ $item->peminjaman->anggota->kd_anggota ?? '-' }}</p>
                    </div>
                </td>
                <td class="px-6 py-4">
                    <div>
                        <p class="font-medium">{{ $item->peminjaman->buku->judul ?? '-' }}</p>
                        <p class="text-sm text-gray-500">{{ $item->peminjaman->buku->kd_koleksi ?? '-' }}</p>
                    </div>
                </td>
                <td class="px-6 py-4 whitespace-nowrap font-bold text-red-600">
                    Rp {{ number_format($item->denda, 0, ',', '.') }}
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                    {{ $item->keterangan ?? '-' }}
                </td>
            </tr>
        @endforeach
        @break
@endswitch