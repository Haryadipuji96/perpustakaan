<aside id="sidebar"
    class="fixed inset-y-0 left-0 z-50 w-64 bg-gradient-to-br from-blue-800 to-indigo-900 text-white transform -translate-x-full md:translate-x-0 transition-all duration-300 shadow-2xl overflow-hidden">
    
    <!-- Sidebar Header - Lebih Compact -->
    <div class="h-16 px-4 flex items-center justify-between border-b border-blue-700/50 bg-blue-900/30 backdrop-blur-sm">
        <div class="flex items-center space-x-3">
            <div class="w-9 h-9 bg-gradient-to-br from-blue-500 to-cyan-400 rounded-lg flex items-center justify-center shadow-md">
                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                    <path d="M9 4.804A7.968 7.968 0 005.5 4c-1.255 0-2.443.29-3.5.804v10A7.969 7.969 0 015.5 14c1.669 0 3.218.51 4.5 1.385A7.962 7.962 0 0114.5 14c1.255 0 2.443.29 3.5.804v-10A7.968 7.968 0 0014.5 4c-1.255 0-2.443.29-3.5.804V12a1 1 0 11-2 0V4.804z"/>
                </svg>
            </div>
            <span class="text-lg font-bold tracking-tight bg-gradient-to-r from-white to-blue-200 bg-clip-text text-transparent">
                Lib<span class="text-cyan-300">ra</span>ry
            </span>
        </div>
        <button onclick="toggleSidebar()" class="md:hidden text-blue-200 hover:text-white hover:bg-blue-700/50 p-1.5 rounded-lg transition-colors">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
            </svg>
        </button>
    </div>

    <!-- User Info - Lebih Rapi -->
    <div class="px-4 py-3 border-b border-blue-700/30 bg-blue-900/20">
        <div class="flex items-center space-x-3">
            <div class="relative">
                <div class="w-9 h-9 bg-gradient-to-br from-cyan-500 to-blue-600 rounded-full flex items-center justify-center shadow-md font-semibold text-sm">
                    {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                </div>
                <div class="absolute -bottom-0.5 -right-0.5 w-3 h-3 bg-green-400 border-2 border-blue-900 rounded-full"></div>
            </div>
            <div class="flex-1 min-w-0">
                <p class="font-medium text-sm truncate">{{ Auth::user()->name }}</p>
                <p class="text-xs text-cyan-200/80 truncate">
                    {{ Auth::user()->hak_akses == 'admin' ? 'Administrator' : 'Anggota' }}
                </p>
            </div>
        </div>
    </div>

    <!-- Navigation Menu - Lebih Compact -->
    <nav class="flex-1 px-2 py-4 space-y-1 overflow-y-auto custom-scrollbar">
        @php
            $navItems = [
                [
                    'route' => 'admin.dashboard',
                    'icon' => 'M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6',
                    'label' => 'Dashboard'
                ],
                [
                    'route' => 'admin.anggota.index',
                    'icon' => 'M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.67 3.913a10.02 10.02 0 01-3.17 1.284M6.33 6.33A10.02 10.02 0 019.5 5.05',
                    'label' => 'Data Anggota'
                ],
                [
                    'route' => 'admin.buku.index',
                    'icon' => 'M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253',
                    'label' => 'Data Buku'
                ],
                [
                    'route' => 'admin.peminjaman.index',
                    'icon' => 'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2',
                    'label' => 'Peminjaman'
                ],
                [
                    'route' => 'admin.pengembalian.index',
                    'icon' => 'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z',
                    'label' => 'Pengembalian'
                ],
                [
                    'route' => 'admin.kebijakan.index',
                    'icon' => 'M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z M15 12a3 3 0 11-6 0 3 3 0 016 0z',
                    'label' => 'Kebijakan'
                ],
                [
                    'route' => 'admin.laporan.index',
                    'icon' => 'M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z',
                    'label' => 'Laporan'
                ],
            ];
        @endphp

        @foreach ($navItems as $item)
            <a href="{{ route($item['route']) }}"
                class="flex items-center px-3 py-2.5 text-sm rounded-lg transition-all duration-200 group
                    {{ request()->routeIs(str_replace('.index', '.*', $item['route'])) 
                        ? 'bg-gradient-to-r from-blue-600/90 to-cyan-500/90 text-white shadow-md' 
                        : 'text-blue-100/90 hover:bg-blue-700/50 hover:text-white hover:translate-x-1' }}">
                <svg class="w-4 h-4 mr-3 flex-shrink-0 
                    {{ request()->routeIs(str_replace('.index', '.*', $item['route'])) 
                        ? 'text-white' 
                        : 'text-blue-300 group-hover:text-cyan-300' }}" 
                    fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $item['icon'] }}"/>
                </svg>
                <span class="font-medium">{{ $item['label'] }}</span>
                @if(request()->routeIs(str_replace('.index', '.*', $item['route'])))
                    <span class="ml-auto w-2 h-2 bg-cyan-300 rounded-full animate-pulse"></span>
                @endif
            </a>
        @endforeach

        <!-- Divider -->
        <div class="px-3 py-2">
            <div class="h-px bg-gradient-to-r from-transparent via-blue-600/30 to-transparent"></div>
        </div>

        <!-- Profile -->
        <a href="{{ route('admin.profile.edit') }}"
            class="flex items-center px-3 py-2.5 text-sm rounded-lg transition-all duration-200 group
                {{ request()->routeIs('admin.profile.*') 
                    ? 'bg-gradient-to-r from-blue-600/90 to-cyan-500/90 text-white shadow-md' 
                    : 'text-blue-100/90 hover:bg-blue-700/50 hover:text-white hover:translate-x-1' }}">
            <svg class="w-4 h-4 mr-3 flex-shrink-0 
                {{ request()->routeIs('admin.profile.*') 
                    ? 'text-white' 
                    : 'text-blue-300 group-hover:text-cyan-300' }}" 
                fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
            </svg>
            <span class="font-medium">Profile</span>
        </a>
    </nav>

    <!-- Logout - Styling Lebih Konsisten -->
    <div class="p-3 border-t border-blue-700/30 bg-blue-900/20">
        <form method="POST" action="{{ route('logout') }}" class="w-full">
            @csrf
            <button type="submit"
                class="flex items-center justify-center w-full px-3 py-2.5 text-sm text-blue-100/90 hover:text-white hover:bg-gradient-to-r hover:from-red-600/90 hover:to-red-500/80 rounded-lg transition-all duration-200 group">
                <svg class="w-4 h-4 mr-2.5 flex-shrink-0 text-blue-300 group-hover:text-red-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                </svg>
                <span class="font-medium">Logout</span>
            </button>
        </form>
    </div>
</aside>

<style>
.custom-scrollbar::-webkit-scrollbar {
    width: 4px;
}

.custom-scrollbar::-webkit-scrollbar-track {
    background: rgba(255, 255, 255, 0.05);
    border-radius: 10px;
}

.custom-scrollbar::-webkit-scrollbar-thumb {
    background: rgba(255, 255, 255, 0.2);
    border-radius: 10px;
}

.custom-scrollbar::-webkit-scrollbar-thumb:hover {
    background: rgba(255, 255, 255, 0.3);
}
</style>