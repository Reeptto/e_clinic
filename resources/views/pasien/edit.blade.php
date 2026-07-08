<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200">
            {{ __('Edit Pasien') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-width-7xl mx-auto sm:px-6 lg:px-8">

            {{-- Form edit pasien --}}
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <form action="{{ route('pasien.update', $pasien->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="mb-4">
                            <label for="nama" class="block text-gray-700 dark:text-gray-300 font-semibold mb-2">Nama</label>
                            <input type="text" name="nama" id="nama" class="w-full px-3 py-2 border rounded-md focus:outline-none focus:ring focus:border-blue-300" value="{{ $pasien->nama }}" required>
                        </div>
                        <div class="mb-4">
                            <label for="tanggal_lahir" class="block text-gray-700 dark:text-gray-300 font-semibold mb-2">Tanggal Lahir</label>
                            <input type="date" name="tanggal_lahir" id="tanggal_lahir" class="w-full px-3 py-2 border rounded-md focus:outline-none focus:ring focus:border-blue-300" value="{{ $pasien->tanggal_lahir }}" required>
                        </div>
                        <div class="mb-4">
                            <label for="usia" class="block text-gray-700 dark:text-gray-300 font-semibold mb-2">Usia</label>
                            <input type="number" name="usia" id="usia" class="w-full px-3 py-2 border rounded-md focus:outline-none focus:ring focus:border-blue-300" value="{{ $pasien->usia }}" required>
                        </div>
                        <div class="mb-4">
                            <label for="jenis_kelamin" class="block text-gray-700 dark:text-gray-300 font-semibold mb-2">Jenis Kelamin</label>
                            <select name="jenis_kelamin" id="jenis_kelamin" class="w-full px-3 py-2 border rounded-md focus:outline-none focus:ring focus:border-blue-300" required>
                                <option value="L" {{ $pasien->jenis_kelamin === 'L' ? 'selected' : '' }}>Laki-laki</option>
                                <option value="P" {{ $pasien->jenis_kelamin === 'P' ? 'selected' : '' }}>Perempuan</option>
                            </select>
                        </div>
                        <div class="mb-4">
                            <label for="alamat" class="block text-gray-700 dark:text-gray-300 font-semibold mb-2">Alamat</label>
                            <input type="text" name="alamat" id="alamat" class="w-full px-3 py-2 border rounded-md focus:outline-none focus:ring focus:border-blue-300" value="{{ $pasien->alamat }}" required>
                        </div>
                        <button type="submit" class="px-4 py-2 bg-blue-500 text-white rounded">Simpan</button>
                    </form>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>