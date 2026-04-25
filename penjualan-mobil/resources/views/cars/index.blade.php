@extends('layouts.app')

@section('content')

<div class="max-w-5xl mx-auto">

    <!-- Header -->
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Data Mobil</h1>

        <a href="{{ route('cars.create') }}"
           class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700">
            Tambah Mobil
        </a>
    </div>

    <!-- Card Table -->
    <div class="bg-white rounded-lg shadow overflow-hidden">

        <table class="w-full text-sm">
            <thead class="bg-gray-100 text-gray-700">
                <tr>
                    <th class="p-4 text-left">Nama</th>
                    <th class="p-4 text-left">Merk</th>
                    <th class="p-4 text-left">Harga</th>
                    <th class="p-4 text-left">Stok</th>
                    <th class="p-4 text-center">Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse($cars as $car)
                <tr class="border-t hover:bg-gray-50">
                    <td class="p-4">{{ $car->nama_mobil }}</td>
                    <td class="p-4">{{ $car->merk }}</td>
                    <td class="p-4 text-green-600 font-semibold">
                        Rp {{ number_format($car->harga, 0, ',', '.') }}
                    </td>
                    <td class="p-4">{{ $car->stok }}</td>

                    <td class="p-4 text-center space-x-2">

                        <!-- Edit -->
                        <a href="{{ route('cars.edit', $car->id) }}"
                           class="bg-yellow-400 text-black px-3 py-1 rounded-md text-sm hover:bg-yellow-500">
                            Edit
                        </a>

                        <!-- Hapus -->
                        <form action="{{ route('cars.destroy', $car->id) }}" 
                              method="POST" class="inline">
                            @csrf
                            @method('DELETE')
                            <button 
                                onclick="return confirm('Yakin hapus data?')"
                                class="bg-red-500 text-white px-3 py-1 rounded-md text-sm hover:bg-red-600">
                                Hapus
                            </button>
                        </form>

                    </td>
                </tr>

                @empty
                <tr>
                    <td colspan="5" class="text-center p-6 text-gray-500">
                        Belum ada data mobil
                    </td>
                </tr>
                @endforelse
            </tbody>

        </table>

    </div>

</div>

@endsection