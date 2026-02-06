<div class="relative">
    <div class="flex items-center">
        <div class="w-8 h-8 bg-blue-600 rounded-full flex items-center justify-center text-white font-semibold">
            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
        </div>
        <div class="ml-2">
            <div class="text-sm font-medium text-gray-700">{{ auth()->user()->name }}</div>
            <div class="text-xs text-gray-500">{{ auth()->user()->hak_akses == 'admin' ? 'Administrator' : 'Anggota' }}</div>
        </div>
    </div>
</div>