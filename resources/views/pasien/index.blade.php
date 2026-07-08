<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200">
            {{ __('Data Pasien') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-width-7xl mx-auto sm:px-6 lg:px-8">

            {{-- Form  tambah pasien --}}
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <h3 class="font-semibold text-lg mb-4">Tambah Pasien</h3>
                    <a href="{{ route('pasien.create') }}" class="inline-block px-4 py-2 bg-blue-500 text-white rounded">Tambah Pasien</a>
                </div>
            </div>


            {{-- List pasien --}}
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <h3 class="font-semibold text-lg mb-4">List Pasien</h3>
                    <table class="table-auto w-full border">
                        <thead class="bg-gray-200 text-gray-700">
                            <tr>
                                <th class="px-4 py-2 border">Id</th>
                                <th class="px-4 py-2 border">Nama Pasien</th>
                                <th class="px-4 py-2 border">Tanggal Lahir</th>
                                <th class="px-4 py-2 border">Usia</th>
                                <th class="px-4 py-2 border">Jenis Kelamin</th>
                                <th class="px-4 py-2 border">Alamat</th>
                                <th class="px-4 py-2 border">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($pasiens as $pasien)
                                <tr>
                                    <td class="border px-4 py-2 text-center"> {{ $loop->iteration }}</td>
                                    <td class="border px-4 py-2"> {{ $pasien->nama }}</td>
                                    <td class="border px-4 py-2 text-center"> {{ $pasien->tanggal_lahir }}</td>
                                    <td class="border px-4 py-2 text-center"> {{ $pasien->usia }}</td>
                                    <td class="border px-4 py-2 text-center"> {{ $pasien->jenis_kelamin }}</td>
                                    <td class="border px-4 py-2"> {{ $pasien->alamat }}</td>
                                    <td class="border px-4 py-2 text-center"> 
                                        <a href="{{ route('pasien.edit', $pasien->id) }}" class="inline-block px-3 py-1 bg-yellow-500 text-white rounded">Edit</a>
                                        
                                        <form action="{{ route('pasien.destroy', $pasien->id) }}" method="POST" class="inline-block">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" onclick="return confirm('Hapus data ini?')" class="px-3 py-1 bg-red-600 text-white rounded">Delete</button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>