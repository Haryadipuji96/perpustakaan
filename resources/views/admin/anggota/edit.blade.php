@extends('layouts.admin')

@section('title', 'Edit Anggota')
@section('page-title', 'Edit Anggota')
@section('page-description', 'Perbarui data anggota perpustakaan')

@section('breadcrumb')
    <li class="inline-flex items-center">
        <svg class="w-3 h-3 text-gray-400 mx-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
        </svg>
        <a href="{{ route('admin.anggota.index') }}" class="text-blue-600 hover:text-blue-800">
            Data Anggota
        </a>
    </li>
    <li class="inline-flex items-center">
        <svg class="w-3 h-3 text-gray-400 mx-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
        </svg>
        <span class="text-blue-600 font-medium">Edit {{ $anggota->nm_anggota }}</span>
    </li>
@endsection

@section('content')
    <div class="space-y-6">
        <!-- Header -->
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div class="flex items-center gap-3">
                <div class="p-2 bg-gradient-to-br from-yellow-500 to-amber-400 rounded-xl shadow">
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                    </svg>
                </div>
                <div>
                    <h1 class="text-2xl font-bold text-gray-800">Edit Data Anggota</h1>
                    <p class="text-gray-600">Perbarui data anggota: <span
                            class="font-semibold">{{ $anggota->nm_anggota }}</span></p>
                </div>
            </div>
            <div class="flex gap-3">
                <a href="{{ route('admin.anggota.show', $anggota->id_anggota_detail) }}"
                    class="inline-flex items-center px-4 py-2 border border-gray-300 text-gray-700 font-medium rounded-xl hover:bg-gray-50 transition-all duration-300">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                    </svg>
                    Kembali ke Detail
                </a>
                <a href="{{ route('admin.anggota.index') }}"
                    class="inline-flex items-center px-4 py-2 bg-gradient-to-r from-blue-600 to-cyan-500 text-white font-medium rounded-xl hover:from-blue-700 hover:to-cyan-600 transition-all duration-300 shadow-lg shadow-blue-500/25">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 6h16M4 10h16M4 14h16M4 18h16" />
                    </svg>
                    Daftar Anggota
                </a>
            </div>
        </div>

        <!-- Kode Anggota (Read Only) -->
        <div class="bg-gradient-to-r from-blue-50 to-cyan-50 border border-blue-100 rounded-2xl p-4">
            <div class="flex items-center">
                <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center mr-3">
                    <svg class="w-5 h-5 text-blue-600" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd"
                            d="M12.395 2.553a1 1 0 00-1.45-.385c-.345.23-.614.558-.822.88-.214.33-.403.713-.57 1.116-.334.804-.614 1.768-.84 2.734a31.365 31.365 0 00-.613 3.58 2.64 2.64 0 01-.945-1.067c-.328-.68-.398-1.534-.398-2.654A1 1 0 005.05 6.05 6.981 6.981 0 003 11a7 7 0 1011.95-4.95c-.592-.591-.98-.985-1.348-1.467-.363-.476-.724-1.063-1.207-2.03zM12.12 15.12A3 3 0 017 13s.879.5 2.5.5c0-1 .5-4 1.25-4.5.5 1 .786 1.293 1.371 1.879A2.99 2.99 0 0113 13a2.99 2.99 0 01-.879 2.121z"
                            clip-rule="evenodd" />
                    </svg>
                </div>
                <div>
                    <p class="text-sm text-blue-700 font-medium">Kode Anggota</p>
                    <p class="text-lg font-bold text-blue-900 font-mono">{{ $anggota->kd_anggota }}</p>
                    <p class="text-xs text-gray-600 mt-1">Kode anggota tidak dapat diubah</p>
                </div>
            </div>
        </div>

        <!-- Form -->
        <form action="{{ route('admin.anggota.update', $anggota->id_anggota_detail) }}" method="POST" class="space-y-6"
            id="anggotaForm">
            @csrf
            @method('PUT')

            <!-- Informasi Akun -->
            <div class="bg-white rounded-2xl border border-gray-200/50 p-6 shadow-sm">
                <div class="flex items-center mb-6">
                    <div
                        class="w-8 h-8 bg-gradient-to-br from-blue-500 to-cyan-400 rounded-lg flex items-center justify-center mr-3">
                        <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                        </svg>
                    </div>
                    <h2 class="text-lg font-semibold text-gray-800">Informasi Akun</h2>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Nama Lengkap -->
                    <div class="space-y-2">
                        <label for="name" class="block text-sm font-medium text-gray-700">
                            Nama Lengkap <span class="text-red-500">*</span>
                        </label>
                        <input type="text" id="name" name="name" value="{{ old('name', $anggota->user->name) }}"
                            class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition @error('name') border-red-500 @enderror"
                            required autofocus>
                        @error('name')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Email -->
                    <div class="space-y-2">
                        <label for="email" class="block text-sm font-medium text-gray-700">
                            Email <span class="text-red-500">*</span>
                        </label>
                        <input type="email" id="email" name="email"
                            value="{{ old('email', $anggota->user->email) }}"
                            class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition @error('email') border-red-500 @enderror"
                            required>
                        @error('email')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Password -->
                    <div class="space-y-2">
                        <label for="password" class="block text-sm font-medium text-gray-700">
                            Password Baru (Kosongkan jika tidak diubah)
                        </label>
                        <div class="relative">
                            <input type="password" id="password" name="password"
                                class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition @error('password') border-red-500 @enderror"
                                placeholder="••••••••" minlength="8">
                            <button type="button" onclick="togglePassword('password')"
                                class="absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-400 hover:text-gray-600">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.878 9.878L6.59 6.59m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21" />
                                </svg>
                            </button>
                        </div>
                        <p class="text-xs text-gray-500">Minimal 8 karakter</p>
                        @error('password')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Konfirmasi Password -->
                    <div class="space-y-2">
                        <label for="password_confirmation" class="block text-sm font-medium text-gray-700">
                            Konfirmasi Password Baru
                        </label>
                        <div class="relative">
                            <input type="password" id="password_confirmation" name="password_confirmation"
                                class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition"
                                placeholder="••••••••" minlength="8">
                            <button type="button" onclick="togglePassword('password_confirmation')"
                                class="absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-400 hover:text-gray-600">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.878 9.878L6.59 6.59m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21" />
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Informasi Pribadi -->
            <div class="bg-white rounded-2xl border border-gray-200/50 p-6 shadow-sm">
                <div class="flex items-center mb-6">
                    <div
                        class="w-8 h-8 bg-gradient-to-br from-blue-500 to-cyan-400 rounded-lg flex items-center justify-center mr-3">
                        <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                        </svg>
                    </div>
                    <h2 class="text-lg font-semibold text-gray-800">Informasi Pribadi</h2>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Kode Anggota (Hidden) -->
                    <input type="hidden" name="kd_anggota" value="{{ $anggota->kd_anggota }}">

                    <!-- Nama Anggota -->
                    <div class="space-y-2">
                        <label for="nm_anggota" class="block text-sm font-medium text-gray-700">
                            Nama Anggota <span class="text-red-500">*</span>
                        </label>
                        <input type="text" id="nm_anggota" name="nm_anggota"
                            value="{{ old('nm_anggota', $anggota->nm_anggota) }}"
                            class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition @error('nm_anggota') border-red-500 @enderror"
                            required>
                        @error('nm_anggota')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Jenis Anggota -->
                    <div class="space-y-2">
                        <label for="jns_anggota" class="block text-sm font-medium text-gray-700">
                            Jenis Anggota <span class="text-red-500">*</span>
                        </label>
                        <select id="jns_anggota" name="jns_anggota"
                            class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition @error('jns_anggota') border-red-500 @enderror"
                            required>
                            <option value="">Pilih Jenis Anggota</option>
                            <option value="siswa"
                                {{ old('jns_anggota', $anggota->jns_anggota) == 'siswa' ? 'selected' : '' }}>Siswa</option>
                            <option value="mahasiswa"
                                {{ old('jns_anggota', $anggota->jns_anggota) == 'mahasiswa' ? 'selected' : '' }}>Mahasiswa
                            </option>
                            <option value="guru"
                                {{ old('jns_anggota', $anggota->jns_anggota) == 'guru' ? 'selected' : '' }}>Guru</option>
                            <option value="dosen"
                                {{ old('jns_anggota', $anggota->jns_anggota) == 'dosen' ? 'selected' : '' }}>Dosen</option>
                            <option value="umum"
                                {{ old('jns_anggota', $anggota->jns_anggota) == 'umum' ? 'selected' : '' }}>Umum</option>
                        </select>
                        @error('jns_anggota')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Jenis Kelamin -->
                    <div class="space-y-2">
                        <label class="block text-sm font-medium text-gray-700">
                            Jenis Kelamin <span class="text-red-500">*</span>
                        </label>
                        <div class="flex space-x-6">
                            <label class="inline-flex items-center cursor-pointer">
                                <input type="radio" name="jk" value="L"
                                    {{ old('jk', $anggota->jk) == 'L' ? 'checked' : '' }}
                                    class="text-blue-600 focus:ring-blue-500 border-gray-300" required>
                                <span class="ml-2 text-gray-700">Laki-laki</span>
                            </label>
                            <label class="inline-flex items-center cursor-pointer">
                                <input type="radio" name="jk" value="P"
                                    {{ old('jk', $anggota->jk) == 'P' ? 'checked' : '' }}
                                    class="text-blue-600 focus:ring-blue-500 border-gray-300" required>
                                <span class="ml-2 text-gray-700">Perempuan</span>
                            </label>
                        </div>
                        @error('jk')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Tempat Lahir -->
                    <div class="space-y-2">
                        <label for="tp_lahir" class="block text-sm font-medium text-gray-700">
                            Tempat Lahir <span class="text-red-500">*</span>
                        </label>
                        <input type="text" id="tp_lahir" name="tp_lahir"
                            value="{{ old('tp_lahir', $anggota->tp_lahir) }}"
                            class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition @error('tp_lahir') border-red-500 @enderror"
                            required>
                        @error('tp_lahir')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Tanggal Lahir -->
                    <div class="space-y-2">
                        <label for="tg_lahir" class="block text-sm font-medium text-gray-700">
                            Tanggal Lahir <span class="text-red-500">*</span>
                        </label>
                        <input type="date" id="tg_lahir" name="tg_lahir"
                            value="{{ old('tg_lahir', $anggota->tg_lahir ? $anggota->tg_lahir->format('Y-m-d') : '') }}"
                            class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition @error('tg_lahir') border-red-500 @enderror"
                            required>
                        @error('tg_lahir')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- No. HP -->
                    <div class="space-y-2">
                        <label for="no_hp" class="block text-sm font-medium text-gray-700">
                            No. HP/Telepon <span class="text-red-500">*</span>
                        </label>
                        <input type="text" id="no_hp" name="no_hp" value="{{ old('no_hp', $anggota->no_hp) }}"
                            class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition @error('no_hp') border-red-500 @enderror"
                            required>
                        @error('no_hp')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Informasi Identitas -->
            <div class="bg-white rounded-2xl border border-gray-200/50 p-6 shadow-sm">
                <div class="flex items-center mb-6">
                    <div
                        class="w-8 h-8 bg-gradient-to-br from-blue-500 to-cyan-400 rounded-lg flex items-center justify-center mr-3">
                        <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M15 9h3.75M15 12h3.75M15 15h3.75M4.5 19.5h15a2.25 2.25 0 002.25-2.25V6.75A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25v10.5A2.25 2.25 0 004.5 19.5zm6-10.125a1.875 1.875 0 11-3.75 0 1.875 1.875 0 013.75 0zm1.294 6.336a6.721 6.721 0 01-3.17.789 6.721 6.721 0 01-3.168-.789 3.376 3.376 0 016.338 0z" />
                        </svg>
                    </div>
                    <h2 class="text-lg font-semibold text-gray-800">Informasi Identitas</h2>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Jenis Identitas -->
                    <div class="space-y-2">
                        <label for="jns_id" class="block text-sm font-medium text-gray-700">
                            Jenis Identitas <span class="text-red-500">*</span>
                        </label>
                        <select id="jns_id" name="jns_id"
                            class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition @error('jns_id') border-red-500 @enderror"
                            required>
                            <option value="">Pilih Jenis Identitas</option>
                            <option value="KTP" {{ old('jns_id', $anggota->jns_id) == 'KTP' ? 'selected' : '' }}>KTP
                            </option>
                            <option value="SIM" {{ old('jns_id', $anggota->jns_id) == 'SIM' ? 'selected' : '' }}>SIM
                            </option>
                            <option value="Kartu Pelajar"
                                {{ old('jns_id', $anggota->jns_id) == 'Kartu Pelajar' ? 'selected' : '' }}>Kartu Pelajar
                            </option>
                            <option value="Kartu Mahasiswa"
                                {{ old('jns_id', $anggota->jns_id) == 'Kartu Mahasiswa' ? 'selected' : '' }}>Kartu
                                Mahasiswa</option>
                            <option value="Paspor" {{ old('jns_id', $anggota->jns_id) == 'Paspor' ? 'selected' : '' }}>
                                Paspor</option>
                        </select>
                        @error('jns_id')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Nomor Identitas -->
                    <div class="space-y-2">
                        <label for="no_id" class="block text-sm font-medium text-gray-700">
                            Nomor Identitas <span class="text-red-500">*</span>
                        </label>
                        <input type="text" id="no_id" name="no_id" value="{{ old('no_id', $anggota->no_id) }}"
                            class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition @error('no_id') border-red-500 @enderror"
                            required>
                        @error('no_id')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Alamat -->
            <div class="bg-white rounded-2xl border border-gray-200/50 p-6 shadow-sm">
                <div class="flex items-center mb-6">
                    <div
                        class="w-8 h-8 bg-gradient-to-br from-blue-500 to-cyan-400 rounded-lg flex items-center justify-center mr-3">
                        <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                    </div>
                    <h2 class="text-lg font-semibold text-gray-800">Alamat Lengkap</h2>
                </div>

                <div class="space-y-2">
                    <label for="alamat" class="block text-sm font-medium text-gray-700">
                        Alamat Lengkap <span class="text-red-500">*</span>
                    </label>
                    <textarea id="alamat" name="alamat" rows="4"
                        class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition @error('alamat') border-red-500 @enderror"
                        required>{{ old('alamat', $anggota->alamat) }}</textarea>
                    @error('alamat')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="flex flex-col sm:flex-row justify-between gap-3 pt-6 border-t border-gray-200">
                <div>
                    <button type="button"
                        onclick="deleteAnggota('{{ route('admin.anggota.destroy', $anggota->id_anggota_detail) }}', '{{ addslashes($anggota->nm_anggota) }}')"
                        class="...">
                        Hapus Anggota
                    </button>
                </div>
                <div class="flex gap-3">
                    <a href="{{ route('admin.anggota.index') }}"
                        class="inline-flex items-center justify-center px-6 py-3 border border-gray-300 text-gray-700 font-medium rounded-xl hover:bg-gray-50 transition-all duration-300">
                        Batalkan
                    </a>
                    <button type="submit" id="submitBtn"
                        class="inline-flex items-center justify-center px-6 py-3 bg-gradient-to-r from-blue-600 to-cyan-500 text-white font-medium rounded-xl hover:from-blue-700 hover:to-cyan-600 transition-all duration-300 shadow-lg shadow-blue-500/25 hover:shadow-blue-500/40 disabled:opacity-50 disabled:cursor-not-allowed">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                        </svg>
                        <span id="submitText">Perbarui Data</span>
                        <span id="loadingSpinner" class="hidden ml-2">
                            <svg class="w-5 h-5 animate-spin" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor"
                                    stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor"
                                    d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z">
                                </path>
                            </svg>
                        </span>
                    </button>
                </div>
            </div>
        </form>
    </div>
@endsection

@section('scripts')
    <script>
        // Toggle password visibility - FUNGSI KHUSUS HALAMAN
        function togglePassword(fieldId) {
            const field = document.getElementById(fieldId);
            const type = field.getAttribute('type') === 'password' ? 'text' : 'password';
            field.setAttribute('type', type);
        }

        // Set max date untuk tanggal lahir - FUNGSI KHUSUS HALAMAN
        document.addEventListener('DOMContentLoaded', function() {
            const today = new Date();
            const maxDate = new Date(today.getFullYear() - 5, today.getMonth(), today.getDate());
            const minDate = new Date(today.getFullYear() - 100, today.getMonth(), today.getDate());

            if (document.getElementById('tg_lahir')) {
                document.getElementById('tg_lahir').max = maxDate.toISOString().split('T')[0];
                document.getElementById('tg_lahir').min = minDate.toISOString().split('T')[0];
            }

            // Validasi form sebelum submit - FUNGSI KHUSUS HALAMAN
            const form = document.getElementById('anggotaForm');
            const submitBtn = document.getElementById('submitBtn');
            const submitText = document.getElementById('submitText');
            const loadingSpinner = document.getElementById('loadingSpinner');

            if (form) {
                form.addEventListener('submit', function(e) {
                    // Validasi password match jika diisi
                    const password = document.getElementById('password').value;
                    const confirmPassword = document.getElementById('password_confirmation').value;

                    if (password && password !== confirmPassword) {
                        e.preventDefault();
                        // GUNAKAN FUNGSI GLOBAL showToast()
                        showToast('Password dan Konfirmasi Password tidak cocok!', 'error');
                        return false;
                    }

                    // Show loading state
                    submitBtn.disabled = true;
                    submitText.textContent = 'Menyimpan...';
                    loadingSpinner.classList.remove('hidden');
                });
            }
        });

        // Fungsi delete - GUNAKAN FUNGSI GLOBAL dari admin.blade.php
        function deleteAnggota(url, nama) {
            // PAKAI FUNGSI GLOBAL deleteConfirmation()
            deleteConfirmation(
                url,
                `Hapus Anggota?`,
                `Anda akan menghapus anggota: <br><span class="font-semibold text-base mt-1">"${nama}"</span>`
            );
        }

        // TIDAK PERLU LAGI SCRIPT SWEETALERT UNTUK SESSION
        // Semua sudah ditangani di admin.blade.php
    </script>

    <style>
        /* Custom styles */
        input[type="date"]::-webkit-calendar-picker-indicator {
            background: transparent;
            bottom: 0;
            color: transparent;
            cursor: pointer;
            height: auto;
            left: 0;
            position: absolute;
            right: 0;
            top: 0;
            width: auto;
        }
    </style>
@endsection {{-- ← INI ENDSECTION YANG TERAKHIR --}}
