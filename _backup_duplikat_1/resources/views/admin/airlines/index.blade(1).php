<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Daftar Maskapai
            </h2>
            <a href="{{ route('airlines.create') }}" class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded text-sm">
                + Tambah Maskapai
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                @if(session('success'))
                    <div class="mb-4 text-green-600 font-bold">
                        {{ session('success') }}
                    </div>
                @endif

                <table class="min-w-full border-collapse border border-gray-300">
                    <thead>
                        <tr class="bg-gray-100">
                            <th class="border border-gray-300 px-4 py-2">Logo</th>
                            <th class="border border-gray-300 px-4 py-2">Nama Maskapai</th>
                            <th class="border border-gray-300 px-4 py-2">Kode</th>
                            <th class="border border-gray-300 px-4 py-2">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($airlines as $airline)
                        <tr class="text-center">
                            <td class="border border-gray-300 px-4 py-2">
                                @if($airline->logo)
                                    <img src="{{ asset('logos/' . $airline->logo) }}" width="50" class="mx-auto">
                                @else
                                    -
                                @endif
                            </td>
                            <td class="border border-gray-300 px-4 py-2">{{ $airline->name }}</td>
                            <td class="border border-gray-300 px-4 py-2">{{ $airline->code }}</td>
                            <td class="border border-gray-300 px-4 py-2">
                                <button class="text-red-500 hover:underline">Hapus</button>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>