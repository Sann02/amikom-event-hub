<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Event;
use App\Models\Transaction; // Pastikan model Transaction dipanggil
use App\Models\Ticket;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        // 1. Ambil ID panitia/organizer yang sedang login
        $userId = Auth::id();

        // 2. Hitung jumlah event yang HANYA dimiliki oleh panitia ini
        $totalEvents = Event::where('user_id', $userId)->count();

        // 3. Hitung total pendapatan dari transaksi pada event milik panitia ini
        // (Menggunakan whereHas untuk memfilter transaksi berdasarkan relasi event)
        $totalPendapatan = Transaction::whereHas('event', function ($query) use ($userId) {
            $query->where('user_id', $userId);
        })->where('status', 'success')->sum('total');

        // 4. Ambil 5 transaksi terakhir dari event milik panitia ini
        $recentTransactions = Transaction::whereHas('event', function ($query) use ($userId) {
            $query->where('user_id', $userId);
        })->latest()->take(5)->get();

        // Kirim data dinamis tersebut ke halaman view
        return view('admin.dashboard', compact('totalEvents', 'totalPendapatan', 'recentTransactions'));
    }

    public function indexEvent()
    {
        $userId = Auth::id();
        
        // Hanya tarik data event milik panitia yang sedang login
        $events = Event::where('user_id', $userId)->get();

        return view('admin.events', compact('events'));
    }

    // Menampilkan halaman Laporan Transaksi
    public function transactions()
    {
        // Mengambil semua data tiket beserta relasi user dan event, diurutkan dari yang terbaru
        $transactions = \App\Models\Ticket::with(['user', 'event'])->latest()->get();
        
        // Mengirim data ke file view
        return view('admin.transactions', compact('transactions'));
    }

    public function verifyTicket(Request $request)
    {
        $request->validate([
            'ticket_code' => 'required|exists:tickets,ticket_code'
        ]);

        $ticket = Ticket::where('ticket_code', $request->ticket_code)->first();

        if ($ticket->status == 'used') {
            return back()->with('error', 'Tiket sudah pernah digunakan sebelumnya!');
        }

        $ticket->update(['status' => 'used']);

        return back()->with('success', 'Tiket berhasil diverifikasi! Silakan persilakan pengunjung masuk.');
    }
}