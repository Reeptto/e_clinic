<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200">
            {{ __('Edit Berobat') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-width-7xl mx-auto sm:px-6 lg:px-8">

            {{-- Form edit berobat --}}
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <form action="{{ route('berobat.update', $berobat->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="mb-4">
                            <label for="pasien_id" class="block text-gray-700 dark:text-gray-300 font-semibold mb-2">Nama Pasien</label>
                            <select name="pasien_id" id="pasien_id" class="w-full px-3 py-2 border rounded-md focus:outline-none focus:ring focus:border-blue-300" required>
                                <option value="">Pilih Pasien</option>
                                @foreach($pasien as $p)
                                    <option value="{{ $p->id }}" {{ $p->id == $berobat->pasien_id ? 'selected' : '' }}>{{ $p->nama }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-4">
                            <label for="dokter_id" class="block text-gray-700 dark:text-gray-300 font-semibold mb-2">Nama Dokter</label>
                            <select name="dokter_id" id="dokter_id" class="w-full px-3 py-2 border rounded-md focus:outline-none focus:ring focus:border-blue-300" required>
                                <option value="">Pilih Dokter</option>
                                @foreach($dokter as $d)
                                    <option value="{{ $d->id }}" {{ $d->id == $berobat->dokter_id ? 'selected' : '' }}>{{ $d->nama }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-4">
                            <label for="tanggal_berobat" class="block text-gray-700 dark:text-gray-300 font-semibold mb-2">Tanggal</label>
                            <select name="tanggal_berobat" id="tanggal_berobat" class="w-full px-3 py-2 border rounded-md focus:outline-none focus:ring focus:border-blue-300" required>
                                <option value="">Pilih Tanggal</option>
                                @for($i = 1; $i <= 31; $i++)
                                    <option value="{{ $i }}" {{ $i == $berobat->tanggal_berobat ? 'selected' : '' }}>{{ $i }}</option>
                                @endfor
                            </select>
                        </div>
                        <div class="mb-4">
                            <label for="bulan" class="block text-gray-700 dark:text-gray-300 font-semibold mb-2">Bulan</label>
                            <select name="bulan" id="bulan" class="w-full px-3 py-2 border rounded-md focus:outline-none focus:ring focus:border-blue-300" required>
                                <option value="">Pilih Bulan</option>
                                <option value="1" {{ $berobat->bulan == 1 ? 'selected' : '' }}>Januari</option>
                                <option value="2" {{ $berobat->bulan == 2 ? 'selected' : '' }}>Februari</option>
                                <option value="3" {{ $berobat->bulan == 3 ? 'selected' : '' }}>Maret</option>
                                <option value="4" {{ $berobat->bulan == 4 ? 'selected' : '' }}>April</option>
                                <option value="5" {{ $berobat->bulan == 5 ? 'selected' : '' }}>Mei</option>
                                <option value="6" {{ $berobat->bulan == 6 ? 'selected' : '' }}>Juni</option>
                                <option value="7" {{ $berobat->bulan == 7 ? 'selected' : '' }}>Juli</option>
                                <option value="8" {{ $berobat->bulan == 8 ? 'selected' : '' }}>Agustus</option>
                                <option value="9" {{ $berobat->bulan == 9 ? 'selected' : '' }}>September</option>
                                <option value="10" {{ $berobat->bulan == 10 ? 'selected' : '' }}>Oktober</option>
                                <option value="11" {{ $berobat->bulan == 11 ? 'selected' : '' }}>November</option>
                                <option value="12" {{ $berobat->bulan == 12 ? 'selected' : '' }}>Desember</option>
                            </select>
                        </div>
                        <div class="mb-4">
                            <label for="tahun" class="block text-gray-700 dark:text-gray-300 font-semibold mb-2">Tahun</label>
                            <select name="tahun" id="tahun" class="w-full px-3 py-2 border rounded-md focus:outline-none focus:ring focus:border-blue-300" required>
                                <option value="">Pilih Tahun</option>
                                @for($i = 2020; $i <= date('Y'); $i++)
                                    <option value="{{ $i }}" {{ $i == $berobat->tahun ? 'selected' : '' }}>{{ $i }}</option>
                                @endfor
                            </select>
                        </div>
                        <div class="mb-4">
                            <label for="keluhan" class="block text-gray-700 dark:text-gray-300 font-semibold mb-2">Keluhan</label>
                            <input type="text" name="keluhan" id="keluhan" class="w-full px-3 py-2 border rounded-md focus:outline-none focus:ring focus:border-blue-300" value="{{ $berobat->keluhan }}" required>
                        </div>
                        <button type="submit" class="px-4 py-2 bg-blue-500 text-white rounded">Simpan</button>
                    </form>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>