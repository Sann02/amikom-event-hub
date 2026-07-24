@extends('layouts.admin')
@section('title', 'Laporan Transaksi - Admin')
@section('page_title', 'Laporan Transaksi')
@section('page_subtitle', 'Pantau arus kas dan penjualan tiket Anda.')

@section('content')

<!-- Form Input Verifikasi Tiket Check-in -->
<div class="mb-6 bg-white p-6 rounded-[2rem] border border-slate-100 shadow-sm">
    <h3 class="font-bold text-slate-800 mb-3">Verifikasi Tiket Masuk</h3>
    
    <!-- Menampilkan pesan sukses/error saat check-in -->
    @if(session('success'))
        <div class="p-4 mb-4 text-sm text-green-700 bg-green-100 rounded-2xl font-bold">
            {{ session('success') }}
        </div>
    @endif
    @if(session('error'))
        <div class="p-4 mb-4 text-sm text-red-700 bg-red-100 rounded-2xl font-bold">
            {{ session('error') }}
        </div>
    @endif

    <form action="{{ route('admin.tickets.verify') }}" method="POST" class="flex gap-3">
        @csrf
        <!-- Ubah name="code" menjadi name="ticket_code" agar terbaca oleh Controller -->
        <input type="text" name="ticket_code" placeholder="Masukkan atau scan kode tiket di sini..." class="flex-1 px-5 py-3 bg-slate-50 border-2 border-slate-100 rounded-2xl focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-600 outline-none transition font-medium" required>
        <button type="submit" class="px-6 py-3 bg-indigo-600 text-white rounded-2xl font-bold shadow-lg shadow-indigo-100 hover:bg-indigo-700 transition">
            Check-in
        </button>
    </form>
</div>

<div class="bg-white rounded-[2.5rem] border border-slate-100 shadow-sm overflow-hidden">
    <div class="px-8 py-6 bg-slate-50/50 border-b flex flex-wrap gap-4 items-center">
        <div class="flex-1 min-w-[300px] flex gap-2">
            <input type="text" placeholder="Cari Order ID, Nama, atau Email..."
                class="flex-1 px-5 py-3 rounded-xl border-slate-200 border bg-white focus:ring-2 focus:ring-indigo-500 outline-none transition uppercase text-sm font-medium tracking-wide">
        </div>
        <div class="flex gap-2">
            <select
                class="px-5 py-3 rounded-xl border-slate-200 border bg-white outline-none text-sm font-bold">
                <option>Semua Status</option>
                <option class="text-green-600">Success</option>
                <option class="text-orange-600">Pending</option>
                <option class="text-rose-600">Expired</option>
            </select>
            <select
                class="px-5 py-3 rounded-xl border-slate-200 border bg-white outline-none text-sm font-bold">
                <option>Bulan Ini</option>
                <option>Bulan Lalu</option>
                <option>Tahun 2024</option>
            </select>
        </div>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead class="bg-slate-50 text-slate-400 uppercase text-[10px] font-black tracking-widest">
                <tr>
                    <th class="px-8 py-4">Order ID</th>
                    <th class="px-8 py-4">Detail Pembeli</th>
                    <th class="px-8 py-4">Event</th>
                    <th class="px-8 py-4">Tgl Transaksi</th>
                    <th class="px-8 py-4">Status</th>
                    <th class="px-8 py-4 text-right">Total Tagihan</th>
                </tr>
            </thead>
            <tbody class="divide-y border-t">
                <!-- Data Dinamis dari Database -->
                @forelse ($transactions as $trx)
                <tr class="hover:bg-slate-50/50 transition">
                    <td class="px-8 py-6">
                        <span class="font-mono font-bold text-indigo-600 bg-indigo-50 px-3 py-1 rounded-lg text-sm">#{{ $trx->ticket_code }}</span>
                    </td>
                    <td class="px-8 py-6">
                        <p class="font-bold text-slate-800">{{ $trx->user->name ?? 'Guest / Tanpa Nama' }}</p>
                        <p class="text-xs text-slate-500">{{ $trx->user->email ?? '-' }}</p>
                    </td>
                    <td class="px-8 py-6">
                        <p class="font-medium text-slate-700">{{ $trx->event->title ?? $trx->event_name ?? 'Event Telah Dihapus' }}</p>
                    </td>
                    <td class="px-8 py-6 text-sm text-slate-500">
                        {{ $trx->created_at->format('d M Y, H:i') }}
                    </td>
                    <td class="px-8 py-6">
                        @if($trx->status == 'active' || $trx->status == 'SUCCESS' || $trx->status == 'success')
                            <span class="px-3 py-1 bg-green-100 text-green-700 rounded-lg text-xs font-bold uppercase ring-1 ring-green-200">Success</span>
                        @elseif($trx->status == 'used')
                            <span class="px-3 py-1 bg-blue-100 text-blue-700 rounded-lg text-xs font-bold uppercase ring-1 ring-blue-200">Used</span>
                        @else
                            <span class="px-3 py-1 bg-orange-100 text-orange-700 rounded-lg text-xs font-bold uppercase ring-1 ring-orange-200">{{ $trx->status }}</span>
                        @endif
                    </td>
                    <td class="px-8 py-6 text-right font-black text-slate-900">
                        Rp {{ number_format($trx->price, 0, ',', '.') }}
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="px-8 py-10 text-center text-slate-500 font-medium">
                        Belum ada transaksi atau tiket yang dipesan.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Bagian Footer / Pagination (Dibiarkan persis seperti aslinya) -->
    <div class="px-8 py-6 bg-slate-50/50 border-t flex justify-between items-center">
        <p class="text-sm text-slate-500 font-medium">Menampilkan 3 dari 124 transaksi</p>
        <div class="flex gap-2">
            <button
                class="px-4 py-2 border rounded-xl hover:bg-white transition text-sm font-bold opacity-50 cursor-not-allowed">Previous</button>
            <button class="px-4 py-2 bg-indigo-600 text-white rounded-xl shadow-md text-sm font-bold">1</button>
            <button class="px-4 py-2 border rounded-xl hover:bg-white transition text-sm font-bold">2</button>
            <button
                class="px-4 py-2 border rounded-xl hover:bg-white transition text-sm font-bold">Next</button>
        </div>
    </div>
</div>
@endsection