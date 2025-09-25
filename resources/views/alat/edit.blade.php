<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Edit Barang') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 shadow sm:rounded-lg p-6">
                <form action="{{ route('alat.update', $alat->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <!-- Nama Barang -->
                    <div class="mb-4">
                        <label class="block text-gray-700 dark:text-gray-200 text-sm font-bold mb-2">Nama Barang</label>
                        <input type="text" name="nama_barang" value="{{ old('nama_barang', $alat->nama_barang) }}"
                               class="w-full px-3 py-2 border rounded-lg dark:bg-gray-700 dark:text-white">
                    </div>

                    <!-- Status Barang -->
                    <div class="mb-4">
                        <label class="block text-gray-700 dark:text-gray-200 text-sm font-bold mb-2">Status</label>
                        <select name="status_barang"
                                class="w-full px-3 py-2 border rounded-lg dark:bg-gray-700 dark:text-white">
                            <option value="Baik" {{ $alat->status_barang == 'Baik' ? 'selected' : '' }}>Baik</option>
                            <option value="Rusak" {{ $alat->status_barang == 'Rusak' ? 'selected' : '' }}>Rusak</option>
                        </select>
                    </div>

                    <!-- Jumlah Barang -->
                    <div class="mb-4">
                        <label class="block text-gray-700 dark:text-gray-200 text-sm font-bold mb-2">Jumlah</label>
                        <input type="number" name="jumlah_barang" value="{{ old('jumlah_barang', $alat->jumlah_barang) }}"
                               class="w-full px-3 py-2 border rounded-lg dark:bg-gray-700 dark:text-white">
                    </div>

                    <!-- Gambar Barang -->
                    <div class="mb-4">
                        <label class="block text-gray-700 dark:text-gray-200 text-sm font-bold mb-2">Gambar</label>
                        <input type="file" name="gambar_barang" class="w-full px-3 py-2 border rounded-lg dark:bg-gray-700 dark:text-white">
                        @if($alat->gambar_barang)
                            <img src="{{ asset('storage/'.$alat->gambar_barang) }}" alt="gambar" class="w-24 h-24 mt-2 object-cover rounded">
                        @endif
                    </div>

                    <div class="flex justify-end">
                        <a href="{{ route('alat.index') }}" class="bg-gray-500 text-white px-4 py-2 rounded mr-2">Batal</a>
                        <button type="submit" class="bg-primary-600 hover:bg-primary-700 text-white px-4 py-2 rounded">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
