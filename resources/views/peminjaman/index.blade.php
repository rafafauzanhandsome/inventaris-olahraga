<x-app-layout>
    <x-slot name="header">
        <h2 class="font-extrabold text-2xl text-purple-700 dark:text-purple-400 leading-tight tracking-wide">
            {{ __('Daftar Peminjaman') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <section class="bg-gray-50 dark:bg-gray-900 p-3 sm:p-5">
            <div class="mx-auto max-w-screen-xl px-4 lg:px-12">
                <div class="bg-white dark:bg-gray-800 relative shadow-md sm:rounded-lg overflow-hidden">

                    <!-- Tabel Peminjaman -->
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm text-left text-gray-500 dark:text-gray-400">
                            <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
                                <tr>
                                    <th scope="col" class="px-4 py-3">Nama Peminjam</th>
                                    <th scope="col" class="px-4 py-3">Id Barang</th>
                                    <th scope="col" class="px-4 py-3">Jumlah</th>
                                    <th scope="col" class="px-4 py-3">Tanggal Pinjam</th>
                                    <th scope="col" class="px-4 py-3">Tanggal Kembali</th>
                                    <th scope="col" class="px-4 py-3">Status</th>
                                    <th scope="col" class="px-4 py-3"><span class="sr-only">Aksi</span></th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($peminjaman as $item)
                                    <tr class="border-b dark:border-gray-700">
                                        <td class="px-4 py-3 font-medium text-gray-900 whitespace-nowrap dark:text-white">
                                            {{ $item->nama_peminjam }}
                                        </td>
                                        <td class="px-4 py-3">{{ $item->nama_barang }}</td>
                                        <td class="px-4 py-3">{{ $item->jumlah_barang }}</td>
                                        <td class="px-4 py-3">{{ $item->tanggal_pinjam }}</td>
                                        <td class="px-4 py-3">{{ $item->tanggal_kembali }}</td>
                                        <td class="px-4 py-3">
                                            <span class="px-2 py-1 rounded text-xs 
                                                {{ $item->status === 'approved' ? 'bg-green-100 text-green-800' : 
                                                   ($item->status === 'declined' ? 'bg-red-100 text-red-800' : 'bg-yellow-100 text-yellow-800') }}">
                                                {{ ucfirst($item->status) }}
                                            </span>
                                        </td>
                                        <td class="px-4 py-3 flex items-center justify-end gap-2">
                                            <form action="{{ route('peminjaman.updateStatus', [$item->id, 'approved']) }}" method="POST">
                                                @csrf
                                                <button type="submit"
                                                    class="bg-green-500 hover:bg-green-600 text-white px-3 py-1 rounded">
                                                    Approve
                                                </button>
                                            </form>
                                            <form action="{{ route('peminjaman.updateStatus', [$item->id, 'declined']) }}" method="POST">
                                                @csrf
                                                <button type="submit"
                                                    class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded">
                                                    Decline
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center py-4">Belum ada peminjaman</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                </div>
            </div>
        </section>
    </div>
</x-app-layout>
