<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200">
            {{ __('Tambah Berobat') }}
        </h2>
    </x-slot>

    @if ($errors->any())
        <div class="mb-4 p-4 bg-red-100 text-red-700 rounded">
            <ul class="list-disc list-inside">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="py-12">
        <div class="max-width-7xl mx-auto sm:px-6 lg:px-8">

            {{-- Form tambah berobat --}}
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <form action="{{ route('berobat.store') }}" method="POST">
                        @csrf
                        <div class="mb-4">
                            <label for="no_transaksi" class="block text-gray-700 dark:text-gray-300 font-semibold mb-2">No Transaksi</label>
                            <input type="text" name="no_transaksi" id="no_transaksi" class="w-full px-3 py-2 border rounded-md focus:outline-none focus:ring focus:border-blue-300" required>
                        </div>
                        <div class="mb-4">
                            <label for="pasien_id" class="block text-gray-700 dark:text-gray-300 font-semibold mb-2">Nama Pasien</label>
                            <select name="pasien_id" id="pasien_id" class="w-full px-3 py-2 border rounded-md focus:outline-none focus:ring focus:border-blue-300" required>
                                <option value="">Pilih Pasien</option>
                                @foreach($pasien as $p)
                                    <option value="{{ $p->id }}">{{ $p->nama }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-4">
                            <label for="dokter_id" class="block text-gray-700 dark:text-gray-300 font-semibold mb-2">Nama Dokter</label>
                            <select name="dokter_id" id="dokter_id" class="w-full px-3 py-2 border rounded-md focus:outline-none focus:ring focus:border-blue-300" required>
                                <option value="">Pilih Dokter</option>
                                @foreach($dokter as $d)
                                    <option value="{{ $d->id }}">{{ $d->nama }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-4">
                            <label for="tanggal_berobat" class="block text-gray-700 dark:text-gray-300 font-semibold mb-2">Tanggal Berobat</label>
                            <input type="date" name="tanggal_berobat" id="tanggal_berobat" class="w-full px-3 py-2 border rounded-md focus:outline-none focus:ring focus:border-blue-300" required>
                        </div>
                        <div class="mb-4">
                            <label for="keluhan" class="block text-gray-700 dark:text-gray-300 font-semibold mb-2">Keluhan</label>
                            <input type="text" name="keluhan" id="keluhan" class="w-full px-3 py-2 border rounded-md focus:outline-none focus:ring focus:border-blue-300" required>     
                        </div>
                        <div class="mb-4">
                            <label for="biaya_admin" class="block text-gray-700 dark:text-gray-300 font-semibold mb-2">Biaya Administrasi</label>
                            <input type="number" name="biaya_admin" id="biaya_admin" class="w-full px-3 py-2 border rounded-md focus:outline-none focus:ring focus:border-blue-300" required>
                        </div>
                        <button type="submit" class="px-4 py-2 bg-blue- 500 text-white rounded">Simpan</button>
                    </form>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>