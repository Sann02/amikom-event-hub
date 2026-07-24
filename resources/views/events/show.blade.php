@extends('layouts.app')

@section('content')
<main class="max-w-4xl mx-auto px-6 py-12">
    <!-- Bagian Judul Event -->
    <div class="mb-8">
        <h1 class="text-4xl font-extrabold text-slate-800">{{ $event['name'] }}</h1>
        <p class="text-slate-500 mt-2">{{ $event['date'] }} • {{ $event['location'] }}</p>
    </div>

    <!-- Kotak Konten -->
    <div class="bg-white rounded-3xl border border-slate-200 p-8 shadow-sm grid grid-cols-1 md:grid-cols-2 gap-8 items-center">
        
        <!-- Menampilkan Gambar Sesuai Event -->
        <div class="relative overflow-hidden aspect-[3/4] rounded-2xl shadow-md">
            <img src="{{ asset($event['image'] ?? $event->image ?? 'assets/concert.png') }}" alt="{{ $event['name'] }}" class="w-full h-full object-cover">
        </div>

        <!-- Deskripsi dan Checkout -->
        <div>
            <h3 class="text-2xl font-bold mb-4 text-slate-800">Deskripsi Event</h3>
            <p class="text-slate-600 mb-6 leading-relaxed">{{ $event['description'] ?? $event->description }}</p>
            <div class="text-4xl font-black text-indigo-600 mb-8">
                {{ $event['price'] == 0 ? 'Gratis' : 'Rp ' . number_format($event['price'], 0, ',', '.') }}
            </div>
            
            <a href="{{ route('checkout', $eventId) }}" class="block text-center w-full py-4 bg-indigo-600 text-white rounded-2xl font-black text-lg shadow-xl shadow-indigo-200 hover:bg-indigo-700 active:scale-95 transition-all">
                Pesan Tiket Sekarang
            </a>
        </div>
    </div>
</main>
@endsection