<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Katalog Event</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 font-sans">

    <nav class="bg-orange-600 text-white p-4 flex justify-between items-center px-8">
        <div class="space-x-4 text-sm">
            <a href="/" class="hover:underline font-bold">Home</a>
            <a href="/profil" class="hover:underline font-bold">Profil</a>
            <a href="/katalog" class="hover:underline font-bold">Katalog</a>
            <a href="/bantuan" class="hover:underline font-bold">Bantuan</a>
        </div>
    </nav>

    <div class="max-w-4xl mx-auto mt-10 p-4">
        <h1 class="text-2xl font-bold mb-6 text-gray-800">Daftar Event Tersedia</h1>
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            <div class="border border-orange-300 bg-white p-5 rounded-md hover:bg-orange-50 transition">
                <h2 class="font-bold text-lg text-orange-600">Seminar digital bisnis</h2>
                <p class="text-gray-600 text-sm my-3">menambah pengetahuan di dunia digital bisnis.</p>
                <a href="#" class="inline-block bg-orange-600 text-white px-4 py-2 rounded text-xs hover:bg-orange-700">Lihat Detail</a>
            </div>
            
            <div class="border border-orange-300 bg-white p-5 rounded-md hover:bg-orange-50 transition">
                <h2 class="font-bold text-lg text-orange-600"> Tutorial Laravel</h2>
                <p class="text-gray-600 text-sm my-3">Pengenalan laravel bagi pemula.</p>
                <a href="#" class="inline-block bg-orange-600 text-white px-4 py-2 rounded text-xs hover:bg-orange-700">Lihat Detail</a>
            </div>

            <div class="border border-orange-300 bg-white p-5 rounded-md hover:bg-orange-50 transition">
                <h2 class="font-bold text-lg text-orange-600">AMCC AMIKOM</h2>
                <p class="text-gray-600 text-sm my-3">Yang ingin menambah ilmu dan memperdalam skill yang kamu inginkan.</p>
                <a href="#" class="inline-block bg-orange-600 text-white px-4 py-2 rounded text-xs hover:bg-orange-700">Lihat Detail</a>
            </div>
        </div>
    </div>

</body>
</html>