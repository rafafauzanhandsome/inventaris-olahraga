<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-2xl text-gray-900 dark:text-gray-100 leading-tight tracking-wide">
            Form Peminjaman
        </h2>
    </x-slot>

    <div class="py-12 bg-gray-50 dark:bg-gray-900 min-h-screen">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div
                class="bg-white dark:bg-gray-800 shadow-lg sm:rounded-lg p-8 transition-colors duration-300"
            >
                <form action="{{ route('peminjaman.store') }}" method="POST" class="space-y-6">
                    @csrf
                    <input type="hidden" name="nama_barang" value="{{ $id }}" />

                    <div>
                        <label
                            for="nama_peminjam"
                            class="block mb-2 font-medium text-gray-700 dark:text-gray-300"
                        >
                            Nama Peminjam
                        </label>
                        <input
                            type="text"
                            name="nama_peminjam"
                            id="nama_peminjam"
                            required
                            class="w-full rounded-md border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 placeholder-gray-400 dark:placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition"
                            placeholder="Masukkan nama peminjam"
                        />
                    </div>

                    <div>
                        <label
                            for="jumlah_barang"
                            class="block mb-2 font-medium text-gray-700 dark:text-gray-300"
                        >
                            Jumlah Barang
                        </label>
                        <input
                            type="number"
                            name="jumlah_barang"
                            id="jumlah_barang"
                            min="1"
                            required
                            class="w-full rounded-md border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 placeholder-gray-400 dark:placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition"
                            placeholder="Masukkan jumlah barang"
                        />
                    </div>

                    <div>
                        <label
                            for="tanggal_pinjam"
                            class="block mb-2 font-medium text-gray-700 dark:text-gray-300"
                        >
                            Tanggal Pinjam
                        </label>
                        <input
                            type="date"
                            name="tanggal_pinjam"
                            id="tanggal_pinjam"
                            required
                            class="w-full rounded-md border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition"
                        />
                    </div>

                    <div>
                        <label
                            for="tanggal_kembali"
                            class="block mb-2 font-medium text-gray-700 dark:text-gray-300"
                        >
                            Tanggal Kembali
                        </label>
                        <input
                            type="date"
                            name="tanggal_kembali"
                            id="tanggal_kembali"
                            required
                            class="w-full rounded-md border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition"
                        />
                    </div>

                    <button
                        type="submit"
                        class="w-full py-3 bg-blue-600 hover:bg-blue-700 focus:ring-4 focus:ring-blue-400 focus:outline-none text-white font-semibold rounded-md shadow-md transition-colors duration-200"
                    >
                        Kirim Permintaan
                    </button>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>