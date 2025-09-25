<x-app-layout>
    <x-slot name="header">
        <h2 class="font-extrabold text-2xl text-purple-700 dark:text-purple-400 leading-tight tracking-wide">
            {{ __('Daftar Produk') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <section class="bg-gray-50 dark:bg-gray-900 p-3 sm:p-5">
            <div class="mx-auto max-w-screen-xl px-4 lg:px-12">
                <div class="bg-white dark:bg-gray-800 relative shadow-md sm:rounded-lg overflow-hidden">
                    <!-- Atas: Search + Add Button -->
                    <div class="flex flex-col md:flex-row items-center justify-between p-4">
                        <div class="mt-3 md:mt-0">
                            <a href="{{ route('alat.create') }}"
                                class="flex items-center justify-center text-white bg-primary-700 hover:bg-primary-800 
                                focus:ring-4 focus:ring-primary-300 font-medium rounded-lg text-sm px-4 py-2 
                                dark:bg-primary-600 dark:hover:bg-primary-700">
                                <svg class="h-3.5 w-3.5 mr-2" fill="currentColor" viewBox="0 0 20 20"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path clip-rule="evenodd" fill-rule="evenodd"
                                        d="M10 3a1 1 0 011 1v5h5a1 1 0 110 2h-5v5a1 1 0 11-2 0v-5H4a1 1 0 110-2h5V4a1 1 0 011-1z" />
                                </svg>
                                Tambah Produk
                            </a>
                        </div>
                    </div>

                    <!-- Tabel Produk -->
                  <div class="overflow-x-auto">
    <table class="w-full text-sm text-left text-gray-500 dark:text-gray-400">
        <thead
            class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
            <tr>
                <th scope="col" class="px-4 py-3">Nama Barang</th>
                <th scope="col" class="px-4 py-3">Status</th>
                <th scope="col" class="px-4 py-3">Jumlah</th>
                <th scope="col" class="px-4 py-3">Gambar</th>
                <th scope="col" class="px-4 py-3"><span class="sr-only">Aksi</span></th>
            </tr>
        </thead>
        <tbody>
            @forelse($alat as $item)
                <tr class="border-b dark:border-gray-700">
                    <td class="px-4 py-3 font-medium text-gray-900 whitespace-nowrap dark:text-white">
                        {{ $item->nama_barang }}
                    </td>
                    <td class="px-4 py-3">
                        <span class="px-2 py-1 rounded text-xs 
                            {{ $item->status_barang === 'Baik' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                            {{ $item->status_barang }}
                        </span>
                    </td>
                    <td class="px-4 py-3">{{ $item->jumlah_barang }}</td>
                    <td class="px-4 py-3">
                        @if($item->gambar_barang)
                            <img src="{{ asset('storage/'.$item->gambar_barang) }}" 
                                 class="w-16 h-16 object-cover rounded">
                        @else
                            <span class="text-gray-500">-</span>
                        @endif
                    </td>
                    <td class="px-4 py-3 flex items-center justify-end">
                        <!-- Dropdown aksi -->
                        <button id="dropdown-{{ $item->id }}" data-dropdown-toggle="menu-{{ $item->id }}"
                            class="p-1 text-gray-500 hover:text-gray-800 dark:text-gray-400 dark:hover:text-gray-100">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"
                                xmlns="http://www.w3.org/2000/svg">
                                <path
                                    d="M6 10a2 2 0 11-4 0 2 2 0 014 0zM12 10a2 2 0 11-4 0 2 2 0 014 0zM18 10a2 2 0 11-4 0 2 2 0 014 0z" />
                            </svg>
                        </button>
                        <div id="menu-{{ $item->id }}"
                            class="hidden z-10 w-44 bg-white rounded divide-y divide-gray-100 shadow dark:bg-gray-700">
                            <ul class="py-1 text-sm text-gray-700 dark:text-gray-200">
                                <li><a href="{{ route('alat.edit', $item->id) }}"
                                        class="block py-2 px-4 hover:bg-gray-100 dark:hover:bg-gray-600">Edit</a>
                                </li>
                            </ul>
                            <form action="{{ route('alat.destroy', $item->id) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                    class="w-full text-left py-2 px-4 text-sm text-red-600 hover:bg-gray-100 dark:hover:bg-gray-600">
                                    Hapus
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="text-center py-4">Belum ada barang</td>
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
