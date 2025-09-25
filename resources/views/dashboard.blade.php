<x-app-layout>
    <x-slot name="header">
        <h2 class="font-extrabold text-2xl text-purple-700 dark:text-purple-400 leading-tight tracking-wide">
            {{ __('Dashboard barang') }}
        </h2>
    </x-slot>

    <div class="py-16 bg-gradient-to-r from-purple-50 to-pink-50 dark:from-gray-900 dark:to-gray-800 min-h-screen">
        <section class="max-w-7xl mx-auto p-8 bg-white dark:bg-gray-900 rounded-3xl shadow-2xl">
        

            <!-- Tabel Produk -->
            <div class="overflow-x-auto rounded-xl border border-purple-300 dark:border-purple-700 shadow-lg">
                <table class="min-w-full divide-y divide-purple-200 dark:divide-purple-700">
                    <thead class="bg-gradient-to-r from-purple-300 to-pink-300 dark:from-purple-700 dark:to-pink-700">
                        <tr>
                            <th scope="col" class="px-6 py-4 text-left text-sm font-extrabold text-white uppercase tracking-wider">Nama Barang</th>
                            <th scope="col" class="px-6 py-4 text-left text-sm font-extrabold text-white uppercase tracking-wider">Status</th>
                            <th scope="col" class="px-6 py-4 text-left text-sm font-extrabold text-white uppercase tracking-wider">Jumlah</th>
                            <th scope="col" class="px-6 py-4 text-left text-sm font-extrabold text-white uppercase tracking-wider">Gambar</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white dark:bg-gray-900 divide-y divide-purple-200 dark:divide-purple-700">
                        @forelse($alat as $item)
                            <tr class="hover:bg-purple-50 dark:hover:bg-purple-800 transition duration-300">
                                <td class="px-6 py-4 whitespace-nowrap text-purple-900 dark:text-purple-200 font-semibold text-lg">
                                    {{ $item->nama_barang }}
                                </td>
                                <td class="px-6 py-4">
                                    <span class="inline-block px-4 py-1 rounded-full text-sm font-semibold
                                        {{ $item->status_barang === 'Baik' ? 'bg-green-400 text-green-900' : 'bg-red-400 text-red-900' }}">
                                        {{ $item->status_barang }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-purple-800 dark:text-purple-300 font-medium">{{ $item->jumlah_barang }}</td>
                                <td class="px-6 py-4">
                                    @if($item->gambar_barang)
                                        <img src="{{ asset('storage/'.$item->gambar_barang) }}" 
                                             alt="Gambar {{ $item->nama_barang }}"
                                             class="w-24 h-24 rounded-2xl object-cover dark:border-pink-600 shadow-md" />
                                    @else
                                        <span class="text-purple-400 dark:text-purple-600 italic">-</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-10 text-purple-600 dark:text-purple-400 italic font-semibold">
                                    Belum ada barang
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        </section>
    </div>
</x-app-layout>