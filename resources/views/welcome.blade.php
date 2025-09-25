<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />

    <title>Inventaris Olahraga</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net" />
    <link href="https://fonts.bunny.net/css?family=montserrat:400,500,600,700" rel="stylesheet" />

    <!-- Styles / Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-white dark:bg-gray-950 text-gray-900 dark:text-gray-100 font-sans antialiased">

    <!-- Hero Section -->
    <section class="relative bg-black text-white">
        <div class="max-w-7xl mx-auto px-6 py-20 text-center">
            <h1 class="text-4xl md:text-6xl font-extrabold tracking-tight uppercase">Inventaris Olahraga</h1>
            <p class="mt-4 text-lg text-gray-300">Kelola & Pinjam Alat Olahraga dengan Mudah</p>
        </div>
    </section>

  <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
    @foreach($alat as $item)
        <div class="bg-white dark:bg-gray-900 shadow-lg rounded-xl p-6 flex flex-col transition-transform transform will-change-transform hover:-translate-y-2 hover:shadow-2xl duration-500 ease-in-out">
            
            <!-- Status -->
            <span class="inline-block w-fit px-3 py-1 mb-3 rounded-full text-xs font-semibold 
                {{ $item->status_barang === 'Baik' 
                    ? 'bg-green-100 text-green-800 dark:bg-green-800 dark:text-green-200' 
                    : 'bg-red-100 text-red-800 dark:bg-red-800 dark:text-red-200' }}">
                {{ $item->status_barang }}
            </span>

            <!-- Gambar -->
            <div class="w-full h-48 flex items-center justify-center mb-4 overflow-hidden rounded-md">
                @if ($item->gambar_barang)
                    <img src="{{ asset('storage/' . $item->gambar_barang) }}" 
                        alt="{{ $item->nama_barang }}" 
                        class="h-full w-auto object-contain rounded-md transition-transform duration-500 ease-in-out will-change-transform hover:scale-105" />
                @else
                    <p class="text-gray-500 dark:text-gray-400 italic text-center py-12 border border-dashed border-gray-300 dark:border-gray-700 rounded-md">
                        Tidak ada gambar
                    </p>
                @endif
            </div>

            <!-- Nama Barang -->
            <h2 class="text-lg font-bold mb-2 text-gray-900 dark:text-gray-100 capitalize tracking-wide">
                {{ $item->nama_barang }}
            </h2>

            <!-- Jumlah -->
            <p class="text-gray-700 dark:text-gray-300 mb-4 font-medium">
                Jumlah: {{ $item->jumlah_barang }}
            </p>

            <!-- Tombol -->
            <div class="mt-auto">
                @if ($item->jumlah_barang > 0)
                    <a href="{{ route('peminjaman.form', $item->id) }}" 
                        class="block text-center px-5 py-2 bg-black hover:bg-gray-800 text-white font-semibold rounded-full shadow-md transition-colors duration-300 ease-in-out transform hover:scale-105 will-change-transform">
                        Pinjam Sekarang
                    </a>
                @else
                    <span class="block text-center px-5 py-2 bg-gray-400 dark:bg-gray-600 text-white font-semibold rounded-full cursor-not-allowed select-none">
                        Tidak Tersedia
                    </span>
                @endif
            </div>
        </div>
    @endforeach
</div>



 

</body>
</html>
