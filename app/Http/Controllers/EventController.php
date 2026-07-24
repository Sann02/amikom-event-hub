<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Event;
use App\Models\Ticket;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class EventController extends Controller
{
    // Menampilkan detail event berdasarkan ID dari database
    public function show($id)
    {
        $event = Event::findOrFail($id);
        $eventId = $id;
        
        return view('events.show', compact('event', 'eventId'));
    }

    // Menampilkan halaman checkout berdasarkan ID dari database
    public function checkout($id)
    {
        // Pengecekan: Jika user belum login, lemparkan kembali ke beranda
        if (!Auth::check()) {
            return redirect()->route('home')->with('error', 'Silakan login terlebih dahulu untuk memesan tiket.');
        }

        $event = Event::findOrFail($id);
        $eventId = $id;

        return view('checkout', compact('event', 'eventId'));
    }

    // Menyimpan pemesanan tiket sesuai event yang dipilih dari database
    public function store(Request $request, $id)
    {
        // Pengecekan: Mencegah user mengakali form lewat URL jika belum login
        if (!Auth::check()) {
            return redirect()->route('home');
        }

        $event = Event::findOrFail($id);
        $eventName = $event->title ?? $event->name;
        $eventPrice = $event->price ?? 0;
        
        // --- FITUR UAS: BYPASS TRANSAKSI UNTUK ACARA GRATIS (FREE EVENTS) ---
        if ($eventPrice == 0) {
            $ticketCode = 'AMIKOM-FREE-' . strtoupper(Str::random(6));

            Ticket::create([
                'user_id' => Auth::id(),
                'event_id' => $event->id, // Perbaikan: Menyimpan relasi ID Event
                'event_name' => $eventName,
                'ticket_code' => $ticketCode,
                'price' => 0,
                'status' => 'active',
            ]);

            return redirect()->route('ticket')->with('success', 'Pendaftaran acara gratis berhasil! E-Ticket telah diterbitkan.');
        }

        // Alur untuk event berbayar
        $ticketCode = 'AMIKOM-' . strtoupper(Str::random(6));

        Ticket::create([
            'user_id' => Auth::id(),
            'event_id' => $event->id, // Perbaikan: Menyimpan relasi ID Event
            'event_name' => $eventName,
            'ticket_code' => $ticketCode,
            'price' => $eventPrice,
            'status' => 'active',
        ]);

        return redirect()->route('ticket')->with('success', 'Tiket berhasil dipesan!');
    }

    // Menampilkan daftar tiket milik user yang login
    public function ticket()
    {
        // Pengecekan: Cegah akses halaman tiket jika belum login
        if (!Auth::check()) {
            return redirect()->route('home');
        }

        // Perbaikan: Memanggil relasi dengan with('event')
        $tickets = Ticket::with('event')->where('user_id', Auth::id())->get();
        return view('ticket', compact('tickets'));
    }

    // --- FITUR UAS: SISTEM ULASAN & PENILAIAN BINTANG ---
    public function storeReview(Request $request)
    {
        // Pengecekan login
        if (!Auth::check()) {
            return redirect()->route('home');
        }

        $request->validate([
            'event_id' => 'required|exists:events,id',
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'required|string'
        ]);

        // Simpan data ulasan ke tabel reviews
        \App\Models\Review::create([
            'user_id' => Auth::id(),
            'event_id' => $request->event_id,
            'rating' => $request->rating,
            'comment' => $request->comment,
        ]);

        return back()->with('success', 'Terima kasih! Ulasan dan rating Anda telah berhasil dikirim.');
    }
}