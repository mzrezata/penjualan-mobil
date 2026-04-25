@extends('layouts.app')

@section('content')

<div class="max-w-md mx-auto">

    <div class="bg-white p-6 rounded-lg shadow">

        <h1 class="text-2xl font-bold mb-6 text-gray-800 text-center">
            ➕ Tambah Mobil
        </h1>

        {{-- Error --}}
        @if ($errors->any())
            <div class="bg-red-100 border border-red-300 text-red-700 p-3 mb-4 rounded">
                <ul class="text-sm list-disc pl-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('cars.store') }}" method="POST" class="space-y-4">
            @csrf

            <!-- Nama -->
            <div>
                <label class="block text-sm font-medium mb-1">Nama Mobil</label>
                <input type="text" name="nama_mobil"
                    value="{{ old('nama_mobil') }}"
                    placeholder="Contoh: Avanza"
                    class="w-full border p-2 rounded focus:ring-2 focus:ring-blue-400">
            </div>

            <!-- Merk -->
            <div>
                <label class="block text-sm font-medium mb-1">Merk</label>
                <input type="text" name="merk"
                    value="{{ old('merk') }}"
                    placeholder="Contoh: Toyota"
                    class="w-full border p-2 rounded focus:ring-2 focus:ring-blue-400">
            </div>

            <!-- Harga -->
            <div>
                <label class="block text-sm font-medium mb-1">Harga</label>
                <input type="number" name="harga"
                    value="{{ old('harga') }}"
                    placeholder="Contoh: 200000000"
                    class="w-full border p-2 rounded focus:ring-2 focus:ring-blue-400">
            </div>

            <!-- Stok -->
            <div>
                <label class="block text-sm font-medium mb-1">Stok</label>
                <input type="number" name="stok"
                    value="{{ old('stok') }}"
                    placeholder="Contoh: 5"
                    class="w-full border p-2 rounded focus:ring-2 focus:ring-blue-400">
            </div>

            <!-- Button -->
            <div class="flex justify-between items-center pt-2">
                <a href="{{ route('cars.index') }}"
                   class="bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600">
                    ← Kembali
                </a>

                <button type="submit"
                    class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                    Simpan
                </button>
            </div>

        </form>

    </div>

</div>

@endsection