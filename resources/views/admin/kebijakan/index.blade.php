@extends('layouts.admin')

@section('title', 'Kebijakan Perpustakaan')
@section('page-title', 'Kebijakan Perpustakaan')
@section('page-description', 'Atur kebijakan peminjaman buku')
@section('breadcrumb')
<li>
    <div class="flex items-center">
        <svg class="w-6 h-6 text-gray-400" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
            <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"></path>
        </svg>
        <span class="ml-1 text-blue-600">Kebijakan</span>
    </div>
</li>
@endsection

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div>
        <h1 class="text-xl font-bold text-gray-800">⚙️ Kebijakan Perpustakaan</h1>
        <p class="text-sm text-gray-600 mt-1">Atur kebijakan peminjaman buku untuk anggota perpustakaan</p>
    </div>

    <!-- Form Section -->
    <div class="bg-white rounded-lg border border-gray-200 shadow-sm">
        <div class="px-6 py-5 border-b border-gray-200">
            <h2 class="text-lg font-semibold text-gray-800">✏️ Atur Kebijakan Perpustakaan</h2>
            <p class="text-sm text-gray-600 mt-1">Konfigurasi akan diterapkan pada peminjaman baru</p>
        </div>
        
        <form action="{{ route('admin.kebijakan.update') }}" method="POST" id="kebijakanForm" class="p-6">
            @csrf
            @method('POST')

            <!-- Form Fields Grid -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
                <!-- Maksimal Waktu Peminjaman -->
                <div>
                    <label for="max_wkt_pjm" class="block text-sm font-medium text-gray-700 mb-2">
                        Maksimal Waktu Peminjaman
                        <span class="text-red-500 ml-1">*</span>
                    </label>
                    <div class="relative">
                        <input type="number" 
                               id="max_wkt_pjm" 
                               name="max_wkt_pjm"
                               value="{{ old('max_wkt_pjm', $kebijakan->max_wkt_pjm ?? 7) }}" 
                               min="1" 
                               max="30"
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 text-sm transition-colors"
                               required>
                        <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none">
                            <span class="text-gray-500 text-sm">hari</span>
                        </div>
                    </div>
                    <p class="mt-2 text-xs text-gray-500">Durasi maksimal peminjaman buku</p>
                </div>

                <!-- Maksimal Jumlah Koleksi -->
                <div>
                    <label for="max_jml_koleksi" class="block text-sm font-medium text-gray-700 mb-2">
                        Maksimal Jumlah Buku
                        <span class="text-red-500 ml-1">*</span>
                    </label>
                    <div class="relative">
                        <input type="number" 
                               id="max_jml_koleksi" 
                               name="max_jml_koleksi"
                               value="{{ old('max_jml_koleksi', $kebijakan->max_jml_koleksi ?? 3) }}" 
                               min="1"
                               max="10"
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 text-sm transition-colors"
                               required>
                        <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none">
                            <span class="text-gray-500 text-sm">buku</span>
                        </div>
                    </div>
                    <p class="mt-2 text-xs text-gray-500">Jumlah maksimal buku yang bisa dipinjam</p>
                </div>

                <!-- Denda -->
                <div>
                    <label for="denda" class="block text-sm font-medium text-gray-700 mb-2">
                        Denda per Hari
                        <span class="text-red-500 ml-1">*</span>
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <span class="text-gray-500 text-sm">Rp</span>
                        </div>
                        <input type="number" 
                               id="denda" 
                               name="denda"
                               value="{{ old('denda', $kebijakan->denda ?? 2000) }}" 
                               min="0" 
                               step="1000"
                               max="100000"
                               class="w-full pl-12 pr-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 text-sm transition-colors"
                               required>
                    </div>
                    <p class="mt-2 text-xs text-gray-500">Biaya denda keterlambatan per hari</p>
                </div>
            </div>

            <!-- Important Information -->
            <div class="mb-6 p-4 bg-blue-50 border border-blue-200 rounded-lg">
                <div class="flex items-start">
                    <svg class="w-5 h-5 text-blue-600 mr-3 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <div class="flex-1">
                        <h4 class="text-sm font-medium text-blue-800 mb-1">Informasi Penting</h4>
                        <ul class="text-xs text-blue-700 space-y-1">
                            <li class="flex items-start">
                                <span class="mr-2">•</span>
                                <span>Perubahan hanya berlaku untuk peminjaman baru</span>
                            </li>
                            <li class="flex items-start">
                                <span class="mr-2">•</span>
                                <span>Peminjaman yang sudah ada menggunakan kebijakan saat dibuat (snapshot)</span>
                            </li>
                            <li class="flex items-start">
                                <span class="mr-2">•</span>
                                <span>Ini menjamin fairness bagi semua anggota</span>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="flex flex-col sm:flex-row sm:items-center justify-between pt-6 border-t border-gray-200">
                <div class="mb-4 sm:mb-0">
                    <a href="{{ route('admin.kebijakan.riwayat') }}"
                       class="inline-flex items-center text-sm text-blue-600 hover:text-blue-800 font-medium">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                        </svg>
                        Lihat Riwayat Perubahan
                    </a>
                </div>
                <div class="flex space-x-3">
                    <button type="button" 
                            onclick="resetForm()"
                            class="px-5 py-2.5 border border-gray-300 text-gray-700 font-medium rounded-lg hover:bg-gray-50 focus:ring-2 focus:ring-gray-300 focus:ring-offset-2 text-sm transition-colors">
                        Reset
                    </button>
                    <button type="submit"
                            class="px-5 py-2.5 bg-blue-600 text-white font-medium rounded-lg hover:bg-blue-700 focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 text-sm transition-colors">
                        <div class="flex items-center">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                            </svg>
                            Simpan Perubahan
                        </div>
                    </button>
                </div>
            </div>
        </form>
    </div>

    <!-- Current Policy Display -->
    <div class="bg-white rounded-lg border border-gray-200 shadow-sm">
        <div class="px-6 py-5 border-b border-gray-200">
            <h2 class="text-lg font-semibold text-gray-800">📋 Kebijakan Saat Ini</h2>
            <p class="text-sm text-gray-600 mt-1">Konfigurasi yang sedang aktif</p>
        </div>
        <div class="p-6">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div class="bg-gray-50 p-4 rounded-lg">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-500">Maksimal Waktu Peminjaman</p>
                            <p class="text-lg font-bold text-gray-800 mt-1">{{ $kebijakan->max_wkt_pjm ?? 7 }} hari</p>
                        </div>
                        <div class="p-2 bg-blue-50 rounded-lg">
                            <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                    </div>
                </div>
                
                <div class="bg-gray-50 p-4 rounded-lg">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-500">Maksimal Jumlah Buku</p>
                            <p class="text-lg font-bold text-gray-800 mt-1">{{ $kebijakan->max_jml_koleksi ?? 3 }} buku</p>
                        </div>
                        <div class="p-2 bg-green-50 rounded-lg">
                            <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                            </svg>
                        </div>
                    </div>
                </div>
                
                <div class="bg-gray-50 p-4 rounded-lg">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-500">Denda per Hari</p>
                            <p class="text-lg font-bold text-gray-800 mt-1">Rp {{ number_format($kebijakan->denda ?? 2000, 0, ',', '.') }}</p>
                        </div>
                        <div class="p-2 bg-red-50 rounded-lg">
                            <svg class="w-5 h-5 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
// Reset form function - FUNGSI KHUSUS HALAMAN
window.resetForm = function() {
    // GUNAKAN FUNGSI GLOBAL SweetAlert dari layout
    Swal.fire({
        title: 'Reset Form?',
        text: 'Semua perubahan yang belum disimpan akan hilang',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#6b7280',
        confirmButtonText: 'Ya, Reset',
        cancelButtonText: 'Batal',
        reverseButtons: true
    }).then((result) => {
        if (result.isConfirmed) {
            document.getElementById('max_wkt_pjm').value = '{{ $kebijakan->max_wkt_pjm ?? 7 }}';
            document.getElementById('max_jml_koleksi').value = '{{ $kebijakan->max_jml_koleksi ?? 3 }}';
            document.getElementById('denda').value = '{{ $kebijakan->denda ?? 2000 }}';
            
            // GUNAKAN FUNGSI GLOBAL showToast()
            showToast('Form telah direset ke nilai awal', 'success');
        }
    });
};

// Inisialisasi saat halaman dimuat
document.addEventListener('DOMContentLoaded', function() {
    // Format input with thousand separator
    const dendaInput = document.getElementById('denda');
    if (dendaInput) {
        dendaInput.addEventListener('input', function(e) {
            let value = e.target.value.replace(/\D/g, '');
            value = parseInt(value || 0);
            e.target.value = value;
        });

        dendaInput.addEventListener('blur', function(e) {
            let value = parseInt(e.target.value) || 0;
            const formatted = value.toLocaleString('id-ID');
            
            // Show formatted value in tooltip or placeholder
            const parent = this.parentElement;
            let tooltip = parent.querySelector('.denda-tooltip');
            if (!tooltip) {
                tooltip = document.createElement('div');
                tooltip.className = 'denda-tooltip text-xs text-gray-500 mt-1';
                parent.appendChild(tooltip);
            }
            tooltip.textContent = `Rp ${formatted}`;
        });
    }

    // Input validation
    ['max_wkt_pjm', 'max_jml_koleksi', 'denda'].forEach(id => {
        const input = document.getElementById(id);
        if (input) {
            input.addEventListener('change', function() {
                const value = parseInt(this.value) || 0;
                let isValid = true;
                let message = '';
                
                if (id === 'max_wkt_pjm') {
                    if (value < 1 || value > 30) {
                        isValid = false;
                        message = 'Harus antara 1-30 hari';
                    }
                } else if (id === 'max_jml_koleksi') {
                    if (value < 1 || value > 10) {
                        isValid = false;
                        message = 'Harus antara 1-10 buku';
                    }
                } else if (id === 'denda') {
                    if (value < 0 || value > 100000) {
                        isValid = false;
                        message = 'Harus antara Rp 0 - Rp 100.000';
                    }
                }
                
                if (!isValid) {
                    this.classList.add('border-red-500');
                    const errorDiv = document.getElementById(`${id}-error`);
                    if (errorDiv) {
                        errorDiv.textContent = message;
                    } else {
                        const div = document.createElement('p');
                        div.id = `${id}-error`;
                        div.className = 'mt-1 text-xs text-red-600';
                        div.textContent = message;
                        this.parentElement.appendChild(div);
                    }
                } else {
                    this.classList.remove('border-red-500');
                    const errorDiv = document.getElementById(`${id}-error`);
                    if (errorDiv) errorDiv.remove();
                }
            });
        }
    });

    // Handle form submission
    const form = document.getElementById('kebijakanForm');
    if (form) {
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            
            // Validate form
            const maxWktPjm = document.getElementById('max_wkt_pjm').value;
            const maxJmlKoleksi = document.getElementById('max_jml_koleksi').value;
            const denda = document.getElementById('denda').value;
            
            if (!maxWktPjm || !maxJmlKoleksi || !denda) {
                // GUNAKAN FUNGSI GLOBAL showToast()
                showToast('Harap isi semua field yang wajib diisi', 'error');
                return;
            }
            
            // Validate ranges
            const maxWktPjmNum = parseInt(maxWktPjm);
            const maxJmlKoleksiNum = parseInt(maxJmlKoleksi);
            const dendaNum = parseInt(denda);
            
            if (maxWktPjmNum < 1 || maxWktPjmNum > 30) {
                showToast('Maksimal waktu pinjam harus antara 1-30 hari', 'error');
                return;
            }
            
            if (maxJmlKoleksiNum < 1 || maxJmlKoleksiNum > 10) {
                showToast('Maksimal jumlah buku harus antara 1-10 buku', 'error');
                return;
            }
            
            if (dendaNum < 0 || dendaNum > 100000) {
                showToast('Denda harus antara Rp 0 - Rp 100.000', 'error');
                return;
            }
            
            // Show confirmation using global Swal
            Swal.fire({
                title: 'Simpan Perubahan?',
                html: `
                    <div class="text-left">
                        <p class="mb-2">Konfigurasi baru:</p>
                        <ul class="space-y-1 text-sm">
                            <li>• Maksimal waktu pinjam: <strong>${maxWktPjm} hari</strong></li>
                            <li>• Maksimal jumlah buku: <strong>${maxJmlKoleksi} buku</strong></li>
                            <li>• Denda per hari: <strong>Rp ${dendaNum.toLocaleString('id-ID')}</strong></li>
                        </ul>
                        <p class="mt-3 text-xs text-gray-600">* Perubahan hanya berlaku untuk peminjaman baru</p>
                    </div>
                `,
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#3b82f6',
                cancelButtonColor: '#6b7280',
                confirmButtonText: 'Ya, Simpan',
                cancelButtonText: 'Batal',
                reverseButtons: true,
                customClass: {
                    confirmButton: 'px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 text-sm',
                    cancelButton: 'px-4 py-2 bg-gray-200 text-gray-800 rounded-lg hover:bg-gray-300 text-sm'
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    // Show loading state
                    const submitBtn = form.querySelector('button[type="submit"]');
                    const originalHTML = submitBtn.innerHTML;
                    submitBtn.innerHTML = `
                        <svg class="animate-spin w-4 h-4 mr-2" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                        Menyimpan...
                    `;
                    submitBtn.disabled = true;
                    
                    // Submit form
                    form.submit();
                }
            });
        });
    }

    // HAPUS SEMUA SCRIPT UNTUK AUTO-HIDE ALERTS
    // Tidak diperlukan lagi karena sudah ditangani di layout
});
</script>

<style>
/* Custom styles khusus halaman */
.animate-fadeIn {
    animation: fadeIn 0.5s ease-in-out;
}

@keyframes fadeIn {
    from {
        opacity: 0;
        transform: translateY(-10px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

/* Style untuk tooltip denda */
.denda-tooltip {
    transition: opacity 0.3s ease;
}
</style>
@endsection