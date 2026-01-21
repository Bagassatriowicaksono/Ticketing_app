<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\Kategori;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class EventController extends Controller
{
    /**
     * Menampilkan daftar event
     */
    public function index()
    {
        $events = Event::with('kategori')->latest()->get();

        return view('admin.event.index', compact('events'));
    }

    /**
     * Menampilkan form tambah event
     */
    public function create()
    {
        $categories = Kategori::all();

        return view('admin.event.create', compact('categories'));
    }

    /**
     * Menyimpan event baru
     */
    public function store(Request $request)
    {
        $request->validate([
            'judul'          => 'required|string|max:255',
            'deskripsi'      => 'required|string',
            'tanggal_waktu'  => 'required|date',
            'lokasi'         => 'required|string|max:255',
            'kategori_id'    => 'required|exists:kategoris,id',
            'gambar'         => 'required|image|mimes:jpg,jpeg,png|max:5120',
        ]);

        $gambarName = null;

        if ($request->hasFile('gambar')) {
            $gambar = $request->file('gambar');
            $gambarName = time() . '_' . $gambar->getClientOriginalName();
            $gambar->move(public_path('images/events'), $gambarName);
        }

        Event::create([
            'judul'         => $request->judul,
            'deskripsi'     => $request->deskripsi,
            'tanggal_waktu' => $request->tanggal_waktu,
            'lokasi'        => $request->lokasi,
            'kategori_id'   => $request->kategori_id,
            'gambar'        => $gambarName,
        ]);

        return redirect()
            ->route('admin.events.index')
            ->with('success', 'Event berhasil ditambahkan');
    }

    /**
     * Menampilkan detail event
     */
    public function show(Event $event)
    {
        $event->load('kategori');

        return view('admin.event.show', compact('event'));
    }

    /**
     * Menampilkan form edit event
     */
    public function edit(Event $event)
    {
        $categories = Kategori::all();

        return view('admin.event.edit', compact('event', 'categories'));
    }

    /**
     * Mengupdate event
     */
    public function update(Request $request, Event $event)
    {
        $request->validate([
            'judul'          => 'required|string|max:255',
            'deskripsi'      => 'required|string',
            'tanggal_waktu'  => 'required|date',
            'lokasi'         => 'required|string|max:255',
            'kategori_id'    => 'required|exists:kategoris,id',
            'gambar'         => 'nullable|image|mimes:jpg,jpeg,png|max:5120',
        ]);

        if ($request->hasFile('gambar')) {
            // Hapus gambar lama
            if ($event->gambar && File::exists(public_path('images/events/' . $event->gambar))) {
                File::delete(public_path('images/events/' . $event->gambar));
            }

            $gambar = $request->file('gambar');
            $gambarName = time() . '_' . $gambar->getClientOriginalName();
            $gambar->move(public_path('images/events'), $gambarName);

            $event->gambar = $gambarName;
        }

        $event->update([
            'judul'         => $request->judul,
            'deskripsi'     => $request->deskripsi,
            'tanggal_waktu' => $request->tanggal_waktu,
            'lokasi'        => $request->lokasi,
            'kategori_id'   => $request->kategori_id,
        ]);

        return redirect()
            ->route('admin.events.index')
            ->with('success', 'Event berhasil diperbarui');
    }

    /**
     * Menghapus event
     */
    public function destroy(Event $event)
    {
        if ($event->gambar && File::exists(public_path('images/events/' . $event->gambar))) {
            File::delete(public_path('images/events/' . $event->gambar));
        }

        $event->delete();

        return redirect()
            ->route('admin.events.index')
            ->with('success', 'Event berhasil dihapus');
    }
}
