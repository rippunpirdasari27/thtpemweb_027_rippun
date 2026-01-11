<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TicketController extends Controller
{
    /**
     * Menampilkan form untuk membuat laporan baru.
     */
    public function create()
    {
        // Mengambil semua kategori untuk pilihan di form
        $categories = Category::all();
        
        return view('laporan.create', compact('categories')); 
    }

    /**
     * Menyimpan data laporan ke database.
     */
    public function store(Request $request)
    {
        // 1. Validasi input dari form
        $request->validate([
            'title' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'message' => 'required',
        ]);

        // 2. Simpan ke database
        // Pastikan kolom kiri (database) dan kanan (input form) sudah sinkron
        Ticket::create([
            'user_id'     => Auth::id(),
            'category_id' => $request->category_id,
            'title'       => $request->title,
            'description' => $request->message, // 'description' adalah nama kolom di database Anda
            'status'      => 'pending',
            'location'    => 'Tidak ditentukan', // Mengatasi error field 'location'
            'image_path'  => '',                 // Mengatasi error field 'image_path'
        ]);

        // 3. Redirect ke dashboard dengan pesan sukses
        return redirect()->route('dashboard')->with('success', 'Laporan berhasil dikirim!');
    }
}