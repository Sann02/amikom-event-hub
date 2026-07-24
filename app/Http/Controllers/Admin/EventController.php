<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Event;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\File; // Tambahan untuk memanipulasi file/menghapus gambar

class EventController extends Controller
{
    /**
     * Menampilkan daftar event HANYA milik panitia yang sedang login.
     */
    public function index()
    {
        $events = Event::where('user_id', Auth::id())->paginate(10);
        return view('admin.events.index', compact('events'));
    }

    /**
     * Menampilkan form untuk membuat event baru.
     */
    public function create()
    {
        $categories = [
            (object)['id' => 1, 'name' => 'Musik'],
            (object)['id' => 2, 'name' => 'Technology'],
            (object)['id' => 3, 'name' => 'Coding'],
            (object)['id' => 4, 'name' => 'General'],
        ];
        return view('admin.events.create', compact('categories'));
    }

    /**
     * Menyimpan event baru ke database (termasuk upload gambar).
     */
    public function store(Request $request)
    {
        $request->validate([
            'title'       => 'required|string|max:255',
            'category_id' => 'required',
            'date'        => 'required',
            'location'    => 'required|string',
            'price'       => 'required|numeric',
            'stock'       => 'required|integer',
            'image'       => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048', // Validasi file gambar maksimal 2MB
        ]);

        // FITUR CRUD: Proses Upload Gambar Baru
        $imagePath = 'assets/concert.png'; // Gambar default jika tidak ada unggahan
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('assets/events'), $filename); // Simpan ke public/assets/events
            $imagePath = 'assets/events/' . $filename;
        }

        Schema::disableForeignKeyConstraints();

        Event::create([
            'user_id'     => Auth::id(), 
            'title'       => $request->title,
            'name'        => $request->title, 
            'category_id' => $request->category_id,
            'category'    => $request->category_id,
            'description' => $request->description ?? '-', 
            'date'        => $request->date,
            'location'    => $request->location,
            'price'       => $request->price,
            'stock'       => $request->stock,
            'image'       => $imagePath, // Menyimpan path/nama gambar ke database
        ]);

        Schema::enableForeignKeyConstraints();

        return redirect()->route('admin.events.index')->with('success', 'Event beserta poster berhasil ditambahkan!');
    }

    /**
     * Menampilkan detail event spesifik.
     */
    public function show($id)
    {
        $event = Event::where('id', $id)->where('user_id', Auth::id())->firstOrFail();
        return view('admin.events.show', compact('event'));
    }

    /**
     * Menampilkan form edit event.
     */
    public function edit($id)
    {
        $event = Event::where('id', $id)->where('user_id', Auth::id())->firstOrFail();
        $categories = [
            (object)['id' => 1, 'name' => 'Musik'],
            (object)['id' => 2, 'name' => 'Technology'],
            (object)['id' => 3, 'name' => 'Coding'],
            (object)['id' => 4, 'name' => 'General'],
        ];
        return view('admin.events.edit', compact('event', 'categories'));
    }

    /**
     * Mengupdate data event dan mengganti poster (jika ada).
     */
    public function update(Request $request, $id)
    {
        $event = Event::where('id', $id)->where('user_id', Auth::id())->firstOrFail();

        $request->validate([
            'title'       => 'required|string|max:255',
            'category_id' => 'required',
            'date'        => 'required',
            'location'    => 'required|string',
            'price'       => 'required|numeric',
            'stock'       => 'required|integer',
            'image'       => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        // FITUR CRUD: Proses Update Gambar
        $imagePath = $event->image; // Secara default, pertahankan gambar yang sudah ada
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('assets/events'), $filename);
            $imagePath = 'assets/events/' . $filename;

            // Hapus gambar lama dari direktori fisik jika gambar diganti (dan bukan gambar default)
            if ($event->image && $event->image !== 'assets/concert.png' && File::exists(public_path($event->image))) {
                File::delete(public_path($event->image));
            }
        }

        Schema::disableForeignKeyConstraints();

        $event->update([
            'title'       => $request->title,
            'name'        => $request->title,
            'category_id' => $request->category_id,
            'category'    => $request->category_id,
            'description' => $request->description ?? '-',
            'date'        => $request->date,
            'location'    => $request->location,
            'price'       => $request->price,
            'stock'       => $request->stock,
            'image'       => $imagePath, // Update database dengan path gambar baru
        ]);

        Schema::enableForeignKeyConstraints();

        return redirect()->route('admin.events.index')->with('success', 'Event berhasil diperbarui!');
    }

    /**
     * Menghapus event beserta file posternya.
     */
    public function destroy($id)
    {
        $event = Event::where('id', $id)->where('user_id', Auth::id())->firstOrFail();
        
        // FITUR CRUD: Hapus file gambar dari penyimpanan saat event dihapus
        if ($event->image && $event->image !== 'assets/concert.png' && File::exists(public_path($event->image))) {
            File::delete(public_path($event->image));
        }

        $event->delete();

        return redirect()->route('admin.events.index')->with('success', 'Event berhasil dihapus!');
    }
}