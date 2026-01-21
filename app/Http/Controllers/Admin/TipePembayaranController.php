<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TipePembayaran;
use Illuminate\Http\Request;

class TipePembayaranController extends Controller
{
    public function index()
    {
        $data = TipePembayaran::all();
        return view('admin.tipe-pembayaran.index', compact('data'));
    }

    public function create()
    {
        return view('admin.tipe-pembayaran.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:100|unique:tipe_pembayaran,nama_tipe_pembayaran',
        ]);

        TipePembayaran::create([
            'nama_tipe_pembayaran' => $request->nama,
        ]);

        return redirect()
            ->route('admin.tipe-pembayaran.index')
            ->with('success', 'Tipe pembayaran berhasil ditambahkan');
    }
}
