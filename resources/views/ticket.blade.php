<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tiket Saya - AmikomEventHub</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        /* Menyembunyikan elemen tertentu saat dicetak (print) */
        @media print {
            .no-print { display: none !important; }
            body { background: white; }
        }
    </style>
</head>
<body class="bg-indigo-600 min-h-screen flex flex-col items-center py-12 px-4">

    <!-- Header Sukses -->
    <div class="text-center mb-8 no-print">
        <div class="w-16 h-16 border-2 border-white rounded-full flex items-center justify-center mx-auto mb-4">
            <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
            </svg>
        </div>
        <h1 class="text-3xl font-bold text-white mb-2">Pembayaran Berhasil!</h1>
        <p class="text-indigo-200 text-sm">Tiket Anda telah terbit dan siap digunakan.</p>
    </div>

    <!-- Menampilkan Tiket -->
    <div class="w-full max-w-md space-y-8 mb-8">
        @forelse($tickets as $ticket)
        <div class="bg-white rounded-3xl w-full relative overflow-hidden shadow-2xl">
            
            <!-- Potongan Kertas Estetik Kiri & Kanan -->
            <div class="absolute -left-4 top-28 w-8 h-8 bg-indigo-600 rounded-full no-print"></div>
            <div class="absolute -right-4 top-28 w-8 h-8 bg-indigo-600 rounded-full no-print"></div>

            <!-- Header Tiket -->
            <div class="p-8 pb-6 text-center border-b-2 border-dashed border-slate-200">
                <span class="text-[10px] font-bold uppercase tracking-widest text-indigo-600 bg-indigo-50 px-3 py-1 rounded-full">E-Ticket Resmi</span>
                
                <!-- Perbaikan: Menampilkan Nama Event dari Relasi -->
                <h2 class="text-xl font-bold text-slate-800 mt-4">
                    {{ $ticket->event->title ?? $ticket->event->name ?? $ticket->event_name }}
                </h2>
                
                <!-- Perbaikan: Menampilkan Deskripsi Event -->
                <p class="text-sm text-slate-500 mt-2 line-clamp-2">
                    {{ $ticket->event->description ?? 'Deskripsi event tidak tersedia.' }}
                </p>
            </div>

            <!-- Detail Tiket -->
            <div class="p-8 pt-6">
                <div class="grid grid-cols-2 gap-y-6 gap-x-4 text-sm mb-8">
                    <div>
                        <p class="text-[10px] uppercase font-bold text-slate-400 mb-1 tracking-wider">Nama Pembeli</p>
                        <!-- Mengembalikan ketebalan (font-bold) seperti desain asli -->
                        <p class="font-bold text-slate-800">{{ Auth::user()->name }}</p>
                    </div>
                    <div>
                        <p class="text-[10px] uppercase font-bold text-slate-400 mb-1 tracking-wider">Tanggal & Waktu</p>
                        <p class="font-bold text-slate-800">Sesuai Jadwal Event</p>
                    </div>
                    <div>
                        <p class="text-[10px] uppercase font-bold text-slate-400 mb-1 tracking-wider">Order ID</p>
                        <p class="font-bold text-slate-800">TRX-{{ $ticket->id }}9210</p>
                    </div>
                    <div>
                        <p class="text-[10px] uppercase font-bold text-slate-400 mb-1 tracking-wider">Lokasi</p>
                        <p class="font-bold text-slate-800">Sesuai Event</p>
                    </div>
                </div>

                <!-- Area QR Code Dinamis -->
                <div class="bg-slate-50 rounded-2xl p-6 text-center mb-6 border border-slate-100">
                    <p class="text-[10px] uppercase font-bold text-slate-400 mb-4 tracking-widest">Scan QR untuk Check-in</p>
                    
                    <!-- Render QR Code Asli via External API -->
                    <div class="w-32 h-32 mx-auto bg-white p-2 border-2 border-slate-200 rounded-xl flex items-center justify-center mb-4">
                        <img src="https://api.qrserver.com/v1/create-qr-code/?size=120x120&data={{ $ticket->ticket_code }}" alt="QR Code Tiket" class="w-full h-full object-contain rounded-lg">
                    </div>
                    
                    <p class="font-mono font-bold text-slate-800 text-sm tracking-widest">{{ $ticket->ticket_code }}</p>
                </div>

                <!-- Tombol Cetak -->
                <button onclick="window.print()" class="w-full py-4 bg-indigo-600 text-white rounded-xl font-bold hover:bg-indigo-700 active:scale-95 transition-all no-print">
                    Cetak / Simpan PDF
                </button>

                <!-- --- FITUR UAS: FORM ULASAN & RATING --- -->
                <div class="mt-6 pt-6 border-t border-slate-100 no-print text-left">
                    <h4 class="font-bold text-sm text-slate-800 mb-3">Beri Ulasan Event Ini</h4>
                    
                    <!-- Menampilkan pesan sukses jika ulasan berhasil dikirim -->
                    @if(session('success'))
                        <div class="p-3 mb-4 text-sm text-green-700 bg-green-100 rounded-lg">
                            {{ session('success') }}
                        </div>
                    @endif

                    <form action="{{ route('review.store') }}" method="POST" class="space-y-3">
                        @csrf
                        <input type="hidden" name="event_id" value="{{ $ticket->event_id ?? $ticket->event->id ?? 1 }}">
                        
                        <div>
                            <select name="rating" class="w-full border border-slate-200 rounded-xl p-3 text-sm focus:ring-2 focus:ring-indigo-600 outline-none" required>
                                <option value="">-- Pilih Penilaian --</option>
                                <option value="5">⭐⭐⭐⭐⭐ - Sangat Puas</option>
                                <option value="4">⭐⭐⭐⭐ - Puas</option>
                                <option value="3">⭐⭐⭐ - Cukup</option>
                                <option value="2">⭐⭐ - Kurang</option>
                                <option value="1">⭐ - Sangat Kecewa</option>
                            </select>
                        </div>
                        
                        <div>
                            <textarea name="comment" rows="2" class="w-full border border-slate-200 rounded-xl p-3 text-sm focus:ring-2 focus:ring-indigo-600 outline-none" placeholder="Tulis pengalaman Anda mengikuti event ini..." required></textarea>
                        </div>
                        
                        <button type="submit" class="w-full py-3 bg-amber-500 text-white rounded-xl font-bold text-sm hover:bg-amber-600 transition-all shadow-lg shadow-amber-200">
                            Kirim Ulasan
                        </button>
                    </form>
                </div>
                <!-- --- AKHIR FORM ULASAN --- -->

            </div>
        </div>
        @empty
        <div class="bg-white rounded-3xl p-8 text-center w-full shadow-2xl">
            <p class="text-slate-500 font-medium mb-4">Belum ada tiket yang dibeli.</p>
        </div>
        @endforelse
    </div>

    <!-- Tombol Kembali -->
    <a href="{{ route('home') }}" class="text-indigo-200 hover:text-white font-bold text-sm transition mt-2 no-print">
        Kembali ke Beranda
    </a>

</body>
</html>