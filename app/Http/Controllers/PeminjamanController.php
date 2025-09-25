<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Form; // model peminjaman kamu

class PeminjamanController extends Controller
{
    // user submit form pinjam
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_peminjam'   => 'required|string|max:255',
            'nama_barang'     => 'required|string|max:255',
            'jumlah_barang'   => 'required|integer|min:1',
            'tanggal_pinjam'  => 'required|date',
            'tanggal_kembali' => 'required|date|after_or_equal:tanggal_pinjam',
        ]);

        $validated['status'] = 'pending'; // default status

        Form::create($validated);

        return redirect()->back()->with('success', 'Permintaan peminjaman berhasil dikirim, tunggu persetujuan admin.');
    }

    // admin lihat semua data peminjaman
    public function index()
    {
        $peminjaman = Form::all();
        return view('peminjaman.index', compact('peminjaman'));
    }

    // admin ubah status (approve / decline)
    public function updateStatus($id, $status)
    {
        $peminjaman = Form::findOrFail($id);
        $peminjaman->status = $status;
        $peminjaman->save();

        return redirect()->back()->with('success', 'Status peminjaman diperbarui.');
    }
}
