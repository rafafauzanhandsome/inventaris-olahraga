<?php

namespace App\Http\Controllers;

use App\Models\Alatolahraga;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class Alatcontroller extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
          $alat = Alatolahraga::all();
        return view('alat.index', compact('alat'));

    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('alat.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
          $validated = $request->validate([
        'nama_barang'   => 'required',
        'jumlah_barang' => 'required',
        'status_barang' => 'required|string',
        'gambar_barang' => 'image|mimes:jpg,jpeg,png|max:2048',
    ]);

    // upload file gambar kalau ada
    $path = null;
    if ($request->hasFile('gambar_barang')) {
        $path = $request->file('gambar_barang')->store('alat', 'public');
    }

    // simpan ke database
    $alat = new Alatolahraga();
    $alat->nama_barang   = $validated['nama_barang'];
    $alat->jumlah_barang = $validated['jumlah_barang'];
    $alat->status_barang = $validated['status_barang'];
    $alat->gambar_barang = $path;
    $alat->save();

    return redirect()->route('alat.index')->with('success', 'Data berhasil ditambahkan!');

    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
         $alat = Alatolahraga::findOrFail($id);
        return view('alat.show', compact('alat'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
         $alat = Alatolahraga::findOrFail($id);
        return view('alat.edit', compact('alat'));    
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $alat = Alatolahraga::findOrFail($id);

        // validasi input
        $request->validate([
            'nama_barang'   => 'required|string|max:255',
            'status_barang' => 'required|in:Baik,Buruk',
            'jumlah_barang' => 'required|integer|min:0',
            'gambar_barang' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        // handle upload gambar
        if ($request->hasFile('gambar_barang')) {
            // hapus gambar lama kalau ada
            if ($alat->gambar_barang && Storage::disk('public')->exists($alat->gambar_barang)) {
                Storage::disk('public')->delete($alat->gambar_barang);
            }

            $alat->gambar_barang = $request->file('gambar_barang')->store('uploads/alat', 'public');
        }

        // update data
        $alat->update([
            'nama_barang'   => $request->nama_barang,
            'status_barang' => $request->status_barang,
            'jumlah_barang' => $request->jumlah_barang,
            'gambar_barang' => $alat->gambar_barang,
        ]);

        return redirect()->route('alat.index')->with('success', 'Barang berhasil diperbarui!');
    

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
         $alat = Alatolahraga::findOrFail($id);

        // hapus gambar kalau ada
        if ($alat->gambar_barang && Storage::disk('public')->exists($alat->gambar_barang)) {
            Storage::disk('public')->delete($alat->gambar_barang);
        }

        $alat->delete();

        return redirect()->route('alat.index')->with('success', 'Barang berhasil dihapus!');
    
    }
}
