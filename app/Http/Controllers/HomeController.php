<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Event;

class HomeController extends Controller
{
    public function index()
    {
        // Mengambil semua data event dari database
        $events = Event::all();

        // Mengirim data event ke halaman welcome
        return view('welcome', compact('events'));
    }
}