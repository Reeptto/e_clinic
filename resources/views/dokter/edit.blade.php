<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200">
            {{ __('Edit dokter') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-width-7xl mx-auto sm:px-6 lg:px-8">

            {{-- Form edit dokter --}}
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <form action="{{ route('dokter.update', $dokter->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="mb-4">
                            <label for="nama" class="block text-gray-700 dark:text-gray-300 font-semibold mb-2">Nama Dokter</label>
                            <input type="text" name="nama" id="nama" value="{{ $dokter->nama }}" class="w-full px-3 py-2 border rounded-md focus:outline-none focus:ring focus:border-blue-300" required>
                        </div>
                        <div class="mb-4">
                            <label for="poli_id" class="block text-gray-700 dark:text-gray-300 font-semibold mb-2">Poli</label>
                            <select name="poli_id" id="poli_id" class="w-full px-3 py-2 border rounded-md focus:outline-none focus:ring focus:border-blue-300" required>
                                <option value="">Pilih Poli</option>
                                @foreach($poli as $p)
                                    <option value="{{ $p->id }}" {{ $dokter->poli_id == $p->id ? 'selected' : '' }}>
                                        {{ $p->nama_poli }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <button type="submit" class="px-4 py-2 bg-blue-500 text-white rounded">Simpan</button>
                    </form>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>