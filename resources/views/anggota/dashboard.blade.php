<!DOCTYPE html>
<html>
<head>
    <title>Anggota Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
    <div class="min-h-screen">
        <nav class="bg-white shadow">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between h-16">
                    <div class="flex items-center">
                        <h1 class="text-xl font-semibold">Perpustakaan Digital</h1>
                    </div>
                    <div class="flex items-center">
                        <span class="text-gray-700">{{ Auth::user()->name }}</span>
                    </div>
                </div>
            </div>
        </nav>
        
        <main class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <h1 class="text-2xl font-bold mb-4">Dashboard Anggota</h1>
                        <p>Welcome, {{ Auth::user()->name }}!</p>
                        <p class="mt-2">Hak Akses: {{ Auth::user()->hak_akses }}</p>
                    </div>
                </div>
            </div>
        </main>
    </div>
</body>
</html>