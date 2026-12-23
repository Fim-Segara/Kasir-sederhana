<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Models\Barang;

class BarangController extends Controller
{
    //nampilkan
    public function getBarang()
    {
        $barang = Barang::all();
        return view('welcome', compact('barang'));
    }

    //form nambah
    public function formBarang()
    {
        return view('add');
    }

    //proses nambah
    public function postBarang(Request $request)
    {
        $request->validate([
            'kode_barang' => 'required|string|max:255',
            'nama_barang' => 'required|string|max:255',
            'harga_barang' => 'required|numeric',
            'stok' => 'required|integer',
            'gambar' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        $imgName = time() . '_' . $request->file('gambar')->getClientOriginalName();
        $request->file('gambar')->storeAs('images', $imgName, 'public');

        $brg = new Barang();
        $brg->kode_barang = $request->kode_barang;
        $brg->nama_barang = $request->nama_barang;
        $brg->harga_barang = $request->harga_barang;
        $brg->stok = $request->stok;
        $brg->gambar = $imgName;
        $brg->save();

        if ($brg) {
            return redirect('/');
        } else {
            return redirect('add-barang');
        }
    }

    //form edit
    public function editBarang($id)
    {
        $barang = Barang::findOrFail($id);
        return view('edit', compact('barang'));
    }

    //pross ngedit
    public function updateBarang(Request $request)
    {
        $request->validate([
            'barang_id' => 'required|exists:barangs,id',
            'kode_barang' => 'required|string|max:255',
            'nama_barang' => 'required|string|max:255',
            'harga_barang' => 'required|numeric',
            'stok' => 'required|integer',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        $barang = Barang::findOrFail($request->barang_id);
        if ($request->hasFile('gambar')) {
            if ($barang->gambar && Storage::disk('public')->exists('images/' . $barang->gambar)) {
                Storage::disk('public')->delete('images/' . $barang->gambar);
            }

            $imgName = time() . '_' . $request->file('gambar')->getClientOriginalName();
            $request->file('gambar')->storeAs('images', $imgName, 'public');
            $barang->gambar = $imgName;
        }

        $barang->kode_barang = $request->kode_barang;
        $barang->nama_barang = $request->nama_barang;
        $barang->harga_barang = $request->harga_barang;
        $barang->stok = $request->stok;
        $barang->save();

        return redirect('/');
    }

    //hapus
    public function deleteBarang($id)
    {
        $barang = Barang::findOrFail($id);
        if ($barang->gambar && Storage::disk('public')->exists('images/' . $barang->gambar)) {
            Storage::disk('public')->delete('images/' . $barang->gambar);
        }
        $barang->delete();
        return redirect('/');
    }
}
