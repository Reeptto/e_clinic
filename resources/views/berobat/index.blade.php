<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200">
            {{ __('Data Berobat') }}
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
    
            {{-- Form  tambah berobat --}}
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <h3 class="font-semibold text-lg mb-4">Tambah Berobat</h3>
                    <a href="{{ route('berobat.create') }}" class="inline-block px-4 py-2 bg-blue-500 text-white rounded">Tambah Berobat</a>
                </div>
            </div>


            {{-- List berobat --}}
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <h3 class="font-semibold text-lg mb-4">List Berobat</h3>
                    <table class="table-auto w-full border">
                        <thead class="bg-gray-200 text-gray-700">
                            <tr>
                                <th class="px-4 py-2 border">No Transaksi</th>
                                <th class="px-4 py-2 border">Nama Pasien</th>
                                <th class="px-4 py-2 border">Tanggal Berobat</th>
                                <th class="px-4 py-2 border">Usia Pasien</th>
                                <th class="px-4 py-2 border">Nama Dokter</th>
                                <th class="px-4 py-2 border">Keluhan</th>
                                <th class="px-4 py-2 border">Biaya Admin</th>
                                <th class="px-4 py-2 border">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($berobat as $b)
                                <tr>
                                    <td class="border px-4 py-2 text-center"> {{ $loop->iteration }}</td>
                                    <td class="border px-4 py-2"> {{ $b->pasien->nama }}</td>
                                    <td class="border px-4 py-2"> {{ $b->tanggal_berobat }}</td>
                                    <td class="border px-4 py-2"> {{ $b->pasien->usia }}</td>
                                    <td class="border px-4 py-2"> {{ $b->dokter->nama }}</td>
                                    <td class="border px-4 py-2"> {{ $b->keluhan }}</td>
                                    <td class="border px-4 py-2"> {{ $b->biaya_admin }}</td>
                                    <td class="border px-4 py-2 text-center"> 
                                        <a href="{{ route('berobat.edit', $b->id) }}" class="inline-block px-3 py-1 bg-yellow-500 text-white rounded">Edit</a>
                                        
                                        <form action="{{ route('berobat.destroy', $b->id) }}" method="POST" class="inline-block">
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