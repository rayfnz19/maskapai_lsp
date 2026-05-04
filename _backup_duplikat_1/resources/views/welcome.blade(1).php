<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LSP Air - Cari Tiket Pesawat</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">

    <nav class="bg-blue-700 p-4 shadow-lg text-white">
        <div class="container mx-auto flex justify-between items-center">
            <h1 class="text-2xl font-extrabold tracking-tighter italic">LSP-AIR</h1>
            <div class="flex gap-4">
                @if (Route::has('login'))
                    @auth
                        <a href="{{ url('/dashboard') }}" class="hover:text-blue-200">Dashboard</a>
                        <a href="{{ route('my.bookings') }}" class="hover:text-blue-200 font-bold text-yellow-400">Tiket Saya</a>
                    @else
                        <a href="{{ route('login') }}" class="hover:underline">Masuk</a>
                        <a href="{{ route('register') }}" class="hover:underline">Daftar</a>
                    @endauth
                @endif
            </div>
        </div>
    </nav>

    <div class="bg-blue-600 pb-20 pt-10">
        <div class="container mx-auto px-4">
            <h2 class="text-white text-3xl font-bold mb-6 text-center">Mau terbang ke mana hari ini?</h2>
            
            <div class="bg-white p-6 rounded-xl shadow-2xl max-w-4xl mx-auto">
                <form action="{{ route('home') }}" method="GET" class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-sm text-gray-500 mb-1">Dari</label>
                        <input type="text" name="origin" placeholder="Kota Asal" 
                               class="w-full border p-3 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none" 
                               value="{{ request('origin') }}">
                    </div>
                    <div>
                        <label class="block text-sm text-gray-500 mb-1">Ke</label>
                        <input type="text" name="destination" placeholder="Kota Tujuan" 
                               class="w-full border p-3 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none" 
                               value="{{ request('destination') }}">
                    </div>
                    <div class="flex items-end">
                        <button type="submit" class="w-full bg-orange-500 hover:bg-orange-600 text-white font-bold py-3 rounded-lg transition duration-200">
                            CARI PENERBANGAN
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="container mx-auto px-4 -mt-10">
        <div class="max-w-4xl mx-auto">
            <h3 class="text-lg font-bold mb-4 text-gray-700 bg-gray-100 inline-block px-3 py-1 rounded">
                Tersedia {{ $flights->count() }} Jadwal
            </h3>

            @foreach($flights as $f)
            <div class="bg-white p-6 mb-4 rounded-xl shadow-md flex flex-wrap justify-between items-center border-l-8 border-orange-500 transition hover:shadow-xl">
                <div class="w-full md:w-1/2">
                    <div class="flex items-center gap-3 mb-2">
                        <span class="bg-blue-100 text-blue-800 text-xs font-bold px-2.5 py-0.5 rounded uppercase">
                            {{ $f->airline->code }}
                        </span>
                        <h4 class="font-black text-2xl text-gray-800">{{ $f->airline->name }}</h4>
                    </div>
                    <div class="flex items-center text-gray-600 gap-2">
                        <span class="font-semibold">{{ $f->origin }}</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="arrow-right"></path></svg>
                        <span class="font-semibold text-blue-600">{{ $f->destination }}</span>
                    </div>
                    <p class="text-sm text-gray-400 mt-1">Berangkat: {{ date('d M Y, H:i', strtotime($f->departure_time)) }}</p>
                </div>

                <div class="w-full md:w-1/2 text-right mt-4 md:mt-0">
                    <p class="text-sm text-gray-400">Harga per orang</p>
                    <p class="text-orange-600 font-black text-3xl mb-1">Rp {{ number_format($f->price) }}</p>
                    <p class="text-xs {{ $f->stock < 5 ? 'text-red-500' : 'text-green-600' }} font-bold mb-3">
                        Tersisa {{ $f->stock }} kursi!
                    </p>
                    
                    <form action="{{ route('ticket.book', $f->id) }}" method="POST">
                        @csrf
                        <button type="submit" 
                                class="bg-blue-600 hover:bg-blue-800 text-white font-bold py-2 px-8 rounded-full shadow-lg transition duration-300 transform hover:scale-105"
                                {{ $f->stock <= 0 ? 'disabled' : '' }}>
                            {{ $f->stock <= 0 ? 'HABIS' : 'PESAN SEKARANG' }}
                        </button>
                    </form>
                </div>
            </div>
            @endforeach

            @if($flights->isEmpty())
                <div class="bg-white p-10 rounded-xl shadow text-center">
                    <p class="text-gray-500 text-lg italic">Maaf, rute penerbangan belum tersedia.</p>
                </div>
            @endif
        </div>
    </div>

    <footer class="mt-20 py-10 text-center text-gray-400 text-sm">
        &copy; 2026 LSP-AIR. All Rights Reserved.
    </footer>
</body>
</html>