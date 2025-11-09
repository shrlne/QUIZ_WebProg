<?php

namespace App\Http\Controllers;

use App\Models\Writer;

class WriterController extends Controller
{
    // Menampilkan semua writer
    public function index()
    {
        $writers = Writer::all();
        return view('writer.index', compact('writers'));
    }

    // Menampilkan subject yang ditulis oleh writer tertentu
    public function show($id)
    {
        $writer = Writer::with('subjects.category')->findOrFail($id);
        return view('writer.show', compact('writer'));
    }
}
