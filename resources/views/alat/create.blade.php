<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Tambah Produk') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <section class="bg-gray-50 dark:bg-gray-900 p-3 sm:p-5">
            <div class="mx-auto max-w-2xl px-4 lg:px-8">
                <div class="bg-white dark:bg-gray-800 shadow-md sm:rounded-xl p-8">

                    <form action="{{ route('alat.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                        @csrf

                        <!-- Nama Barang -->
                        <div>
                            <label for="nama_barang" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                Nama Barang
                            </label>
                            <input type="text" name="nama_barang" id="nama_barang"
                                   value="{{ old('nama_barang') }}"
                                   class="w-full rounded-lg border-gray-300 dark:border-gray-600 shadow-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-white">
                        </div>

                        <!-- Status Barang -->
                        <div>
                            <label for="status_barang" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                Status Barang
                            </label>
                            <select name="status_barang" id="status_barang"
                                    class="w-full rounded-lg border-gray-300 dark:border-gray-600 shadow-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-white">
                                <option value="">-- Pilih Status --</option>
                                <option value="Baik" {{ old('status_barang') == 'Baik' ? 'selected' : '' }}>Baik</option>
                                <option value="Buruk" {{ old('status_barang') == 'Buruk' ? 'selected' : '' }}>Buruk</option>
                            </select>
                        </div>

                        <!-- Jumlah Barang -->
                        <div>
                            <label for="jumlah_barang" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                Jumlah Barang
                            </label>
                            <input type="number" name="jumlah_barang" id="jumlah_barang"
                                   value="{{ old('jumlah_barang') }}"
                                   class="w-full rounded-lg border-gray-300 dark:border-gray-600 shadow-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-white">
                        </div>

                        <!-- Gambar Barang -->
                        <div>
                            <label for="gambar_barang" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                Gambar Barang
                            </label>
                            <input type="file" name="gambar_barang" id="gambar_barang"
                                   class="pl-5 w-full text-sm text-gray-700 dark:text-gray-300 file:mr-4 file:py-2 file:px-4
                                          file:rounded-lg file:border-0
                                          file:text-sm file:font-semibold
                                          file:bg-blue-50 file:text-blue-700
                                          hover:file:bg-blue-100">
                        </div>

                        <!-- Tombol -->
                        <div class="flex items-center justify-end space-x-3">
                            <a href="{{ route('alat.index') }}"
                               class="px-5 py-2 rounded-lg bg-gray-500 text-white hover:bg-gray-600 transition">
                                Batal
                            </a>
                            <button type="submit"
                                    class="px-5 py-2 rounded-lg bg-blue-600 text-white hover:bg-blue-700 shadow-md transition">
                                Simpan Barang
                            </button>
                        </div>
                    </form>

                </div>
            </div>
        </section>
    </div>
</x-app-layout>
