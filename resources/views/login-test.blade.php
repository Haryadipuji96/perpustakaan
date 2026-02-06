<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Test</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="bg-gray-100 min-h-screen flex items-center justify-center">
    <div class="bg-white p-8 rounded-lg shadow-lg max-w-md w-full">
        <h1 class="text-2xl font-bold text-center mb-6">Login Testing</h1>
        
        <div class="space-y-4">
            <a href="/auto-login-admin" 
               class="block w-full bg-blue-600 text-white py-3 px-4 rounded-lg text-center hover:bg-blue-700 transition">
                🔐 Login sebagai Admin
            </a>
            
            <a href="/auto-login-anggota" 
               class="block w-full bg-green-600 text-white py-3 px-4 rounded-lg text-center hover:bg-green-700 transition">
                👤 Login sebagai Anggota
            </a>
            
            <div class="mt-6 p-4 bg-gray-50 rounded-lg">
                <h3 class="font-semibold mb-2">Credentials:</h3>
                <div class="text-sm">
                    <p><strong>Admin:</strong> admin@perpustakaan.com / admin123</p>
                    <p><strong>Anggota:</strong> anggota@perpustakaan.com / anggota123</p>
                </div>
            </div>
            
            <a href="/login" class="block text-center text-blue-600 hover:text-blue-800 mt-4">
                Ke halaman login biasa →
            </a>
        </div>
    </div>
</body>
</html>