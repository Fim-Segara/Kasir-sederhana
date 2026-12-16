<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Barang;

class BarangController extends Controller
{
    public function getBarang(){
        $barang = Barang::all();
        return view('welcome', compact('barang'));
    }

    public function formBarang(){
        return view('add');
    }

    public function postBarang(Request $request){
        $barang = $request->validate([
            'kode_barang' => 'required|string|max:255',
            'nama_barang' => 'required|string|max:255',
            'harga_barang' => 'required|numeric',
            'stok' => 'required|integer',
            'gambar' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        // Handle file upload
        $imgName = time() . '_' . $request->file('gambar')->getClientOriginalName();
        $imgPath = $request->file('gambar')->storeAs('images', $imgName, 'public');

        $brg = new Barang();
        $brg->kode_barang = $request->kode_barang;
        $brg->nama_barang = $request->nama_barang;
        $brg->harga_barang = $request->harga_barang;
        $brg->stok = $request->stok;
        $brg->gambar = $imgName;
        $brg->save();

        if($brg){
            return redirect('/');
        }else{
            return redirect('add-barang');
        }
    }

    public function editBarang($id){
        $barang = Barang::findOrFail($id);
        return view('edit', compact('barang'));
    }

    public function updateBarang(Request $request){
        $request->validate([
            'barang_id' => 'required|exists:barangs,id',
            'kode_barang' => 'required|string|max:255',
            'nama_barang' => 'required|string|max:255',
            'harga_barang' => 'required|numeric',
            'stok' => 'required|integer',
        ]);
        $barang = Barang::findOrFail($request->barang_id);
        $barang->kode_barang = $request->kode_barang;
        $barang->nama_barang = $request->nama_barang;
        $barang->harga_barang = $request->harga_barang;
        $barang->stok = $request->stok;
        $barang->save();
        return redirect('/');
    }

    public function deleteBarang($id){
        $barang = Barang::findOrFail($id);
        $barang->delete();
        return redirect('/');
    }

}
