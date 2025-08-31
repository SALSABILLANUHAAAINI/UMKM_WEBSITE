<?php

namespace App\Http\Controllers;

use App\Models\Umkm;
use Illuminate\Http\Request;

class UmkmController extends Controller
{
    public function index()
    {
        $umkms = Umkm::all(); // Ambil semua UMKM
        return view('user.umkm.index', compact('umkms'));
    }

    // Tampilkan detail UMKM berdasarkan id
    public function show($id)
    {
        $umkm = Umkm::findOrFail($id);
        return view('user.umkm.show', compact('umkm'));
    }
}
