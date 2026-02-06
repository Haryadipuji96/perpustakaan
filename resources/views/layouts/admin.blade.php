<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', config('app.name', 'Perpustakaan Digital'))</title>

    <!-- External CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <!-- Favicon -->
    <link rel="icon" type="image/svg+xml"
        href="data:image/svg+xml,<svg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 100 100%22><text y=%22.9em%22 font-size=%2290%22>📚</text></svg>">

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        :root {
            --sidebar-width: 16rem;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .page-transition {
            animation: fadeIn 0.3s ease-out;
        }

        .swal2-toast {
            font-family: 'Figtree', sans-serif !important;
            border-radius: 0.75rem !important;
        }
    </style>
</head>

<body class="font-sans antialiased bg-gradient-to-br from-gray-50 to-blue-50 min-h-screen">
    @auth
        @if (Auth::user()->hak_akses == 'admin')
            <!-- Admin Layout -->
            <div class="flex min-h-screen">
                <!-- Sidebar -->
                @include('layouts.admin-sidebar')

                <!-- Main Content Area -->
                <div class="flex-1 flex flex-col ml-0 md:ml-64 transition-all duration-300">
                    <!-- Mobile Header -->
                    <header class="sticky top-0 z-40 bg-white/90 backdrop-blur-sm border-b border-gray-200/50 shadow-sm px-4 py-3 md:hidden">
                        <div class="flex items-center justify-between">
                            <button onclick="toggleSidebar()"
                                class="p-2 rounded-lg text-gray-600 hover:text-blue-600 hover:bg-blue-50 transition-colors">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M4 6h16M4 12h16M4 18h16" />
                                </svg>
                            </button>
                            
                            <div class="flex items-center space-x-2">
                                <div class="w-8 h-8 bg-gradient-to-br from-blue-500 to-cyan-400 rounded-lg flex items-center justify-center shadow">
                                    <span class="text-white font-bold text-sm">L</span>
                                </div>
                                <span class="text-lg font-bold bg-gradient-to-r from-blue-600 to-cyan-500 bg-clip-text text-transparent">
                                    Library
                                </span>
                            </div>
                            
                            <div class="flex items-center space-x-3">
                                <button class="p-2 text-gray-600 hover:text-blue-600">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                                    </svg>
                                </button>
                                
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit"
                                        class="text-sm px-3 py-1.5 bg-gradient-to-r from-red-500 to-red-600 text-white rounded-lg hover:from-red-600 hover:to-red-700 transition-all shadow-sm">
                                        Keluar
                                    </button>
                                </form>
                            </div>
                        </div>
                    </header>

                    <!-- Desktop Header -->
                    <header class="hidden md:block sticky top-0 z-30 bg-white/80 backdrop-blur-sm border-b border-gray-200/50 shadow-sm px-6 py-4">
                        <div class="flex items-center justify-between">
                            <div>
                                <h1 class="text-xl font-bold text-gray-800">@yield('page-title', 'Dashboard')</h1>
                                <p class="text-sm text-gray-500">@yield('page-description', 'Selamat datang di sistem perpustakaan digital')</p>
                            </div>
                            
                            <div class="flex items-center space-x-4">
                                <div class="relative">
                                    <button class="p-2 rounded-full hover:bg-gray-100 transition-colors">
                                        <svg class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                                        </svg>
                                        <span class="absolute -top-1 -right-1 w-2 h-2 bg-red-500 rounded-full animate-pulse"></span>
                                    </button>
                                </div>
                                
                                <div class="flex items-center space-x-3">
                                    <div class="text-right">
                                        <p class="text-sm font-medium text-gray-800">{{ Auth::user()->name }}</p>
                                        <p class="text-xs text-gray-500">
                                            {{ Auth::user()->hak_akses == 'admin' ? 'Administrator' : 'Anggota' }}
                                        </p>
                                    </div>
                                    
                                    <div class="w-9 h-9 bg-gradient-to-br from-blue-500 to-cyan-400 rounded-full flex items-center justify-center text-white font-semibold shadow">
                                        {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                                    </div>
                                </div>
                            </div>
                        </div>
                    </header>

                    <!-- Page Content -->
                    <main class="flex-1 p-4 md:p-6 page-transition">
                        <!-- Breadcrumb -->
                        <nav class="flex mb-6" aria-label="Breadcrumb">
                            <ol class="inline-flex items-center space-x-1 text-sm text-gray-600">
                                <li class="inline-flex items-center">
                                    <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center hover:text-blue-600">
                                        <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                            <path d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z" />
                                        </svg>
                                        Dashboard
                                    </a>
                                </li>
                                @yield('breadcrumb')
                            </ol>
                        </nav>

                        <!-- Main Content -->
                        <div class="bg-white rounded-2xl shadow-lg border border-gray-200/50 overflow-hidden">
                            <div class="p-6">
                                @yield('content')
                            </div>
                        </div>
                    </main>
                </div>
            </div>

            <!-- External JS -->
            <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

            <!-- Global SweetAlert Script -->
            <script>
                // SweetAlert untuk session messages
                @if (session('success'))
                    document.addEventListener('DOMContentLoaded', function() {
                        showToast('{{ session('success') }}', 'success');
                    });
                @endif

                @if (session('error'))
                    document.addEventListener('DOMContentLoaded', function() {
                        showToast('{{ session('error') }}', 'error');
                    });
                @endif

                // Fungsi untuk menampilkan toast kustom
                function showToast(message, type = 'success') {
                    const config = {
                        toast: true,
                        position: 'top-end',
                        title: message,
                        showConfirmButton: false,
                        timer: type === 'error' ? 4000 : 3000,
                        timerProgressBar: true,
                        didOpen: (toast) => {
                            toast.addEventListener('mouseenter', Swal.stopTimer);
                            toast.addEventListener('mouseleave', Swal.resumeTimer);
                        }
                    };

                    const typeConfigs = {
                        success: {
                            icon: 'success',
                            background: '#10B981',
                            color: 'white',
                            iconColor: 'white'
                        },
                        error: {
                            icon: 'error',
                            background: '#EF4444',
                            color: 'white',
                            iconColor: 'white'
                        },
                        warning: {
                            icon: 'warning',
                            background: '#F59E0B',
                            color: 'white',
                            iconColor: 'white'
                        },
                        info: {
                            icon: 'info',
                            background: '#3B82F6',
                            color: 'white',
                            iconColor: 'white'
                        }
                    };

                    Swal.fire({ ...config, ...typeConfigs[type] });
                }

                // Fungsi untuk delete confirmation
                function deleteConfirmation(url, title, message = 'Data yang dihapus tidak dapat dikembalikan.') {
                    Swal.fire({
                        title: title,
                        html: `<div class="text-left">
                            <p>${message}</p>
                            <p class="text-xs text-gray-600 mt-2">Data yang dihapus tidak dapat dikembalikan.</p>
                        </div>`,
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#EF4444',
                        cancelButtonColor: '#6B7280',
                        confirmButtonText: 'Ya, Hapus!',
                        cancelButtonText: 'Batal',
                        reverseButtons: true,
                        backdrop: 'rgba(0,0,0,0.5)'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            const form = document.createElement('form');
                            form.method = 'POST';
                            form.action = url;
                            form.style.display = 'none';

                            const csrfToken = document.createElement('input');
                            csrfToken.type = 'hidden';
                            csrfToken.name = '_token';
                            csrfToken.value = document.querySelector('meta[name="csrf-token"]').content;

                            const method = document.createElement('input');
                            method.type = 'hidden';
                            method.name = '_method';
                            method.value = 'DELETE';

                            form.appendChild(csrfToken);
                            form.appendChild(method);
                            document.body.appendChild(form);

                            showToast('Sedang menghapus...', 'info');
                            form.submit();
                        }
                    });
                }

                // Validasi form password
                function validatePasswordForm() {
                    const currentPass = document.getElementById('current_password')?.value;
                    const newPass = document.getElementById('password')?.value;
                    const confirmPass = document.getElementById('password_confirmation')?.value;

                    return currentPass && newPass && confirmPass && newPass === confirmPass;
                }

                // Validasi required fields
                function validateRequiredFields(formId) {
                    const form = document.getElementById(formId);
                    if (!form) return true;

                    const requiredFields = form.querySelectorAll('[required]');
                    let isValid = true;
                    let missingFields = [];

                    requiredFields.forEach(field => {
                        if (!field.value.trim()) {
                            isValid = false;
                            const label = field.previousElementSibling?.textContent || field.name;
                            missingFields.push(label.replace('*', '').trim());
                        }
                    });

                    if (!isValid && missingFields.length > 0) {
                        Swal.fire({
                            icon: 'error',
                            title: 'Form Tidak Lengkap',
                            html: `<div class="text-left">
                                <p>Mohon lengkapi field berikut:</p>
                                <ul class="list-disc list-inside mt-2 text-sm">
                                    ${missingFields.map(field => `<li class="font-medium">${field}</li>`).join('')}
                                </ul>
                            </div>`,
                            confirmButtonColor: '#3B82F6',
                        });
                    }

                    return isValid;
                }

                // Sidebar functions
                function toggleSidebar() {
                    const sidebar = document.getElementById('sidebar');
                    sidebar.classList.toggle('-translate-x-full');
                }

                // Close sidebar when clicking outside on mobile
                document.addEventListener('click', function(event) {
                    const sidebar = document.getElementById('sidebar');
                    const screenWidth = window.innerWidth;

                    if (screenWidth < 768 &&
                        !sidebar.contains(event.target) &&
                        !sidebar.classList.contains('-translate-x-full')) {
                        sidebar.classList.add('-translate-x-full');
                    }
                });

                // Add active state to current page
                document.addEventListener('DOMContentLoaded', function() {
                    const currentPath = window.location.pathname;
                    const navItems = document.querySelectorAll('#sidebar nav a');

                    navItems.forEach(item => {
                        if (item.getAttribute('href') === currentPath) {
                            item.classList.add('active');
                        }
                    });
                });
            </script>

            <!-- Yield untuk script khusus halaman -->
            @yield('scripts')
        @else
            <!-- Layout untuk anggota -->
            <div class="min-h-screen bg-gradient-to-br from-blue-50 to-indigo-50">
                @include('layouts.navigation')
                <main class="py-6">
                    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                        @yield('content')
                    </div>
                </main>
            </div>
        @endif
    @endauth
</body>

</html>