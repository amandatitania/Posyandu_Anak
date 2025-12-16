<?php

namespace App\Http\Controllers;

use App\Models\OrangTua;
use Illuminate\Http\Request;

class OrangTuaController extends Controller
{
    /**
     * Display a listing of the resource.
     * Menampilkan semua data orang tua.
     */
    public function index()
    {
        $orangTuas = OrangTua::latest()->paginate(10);
        return view('orangtua.index', compact('orangTuas'));
    }

    /**
     * Show the form for creating a new resource.
     * Menampilkan form tambah data orang tua.
     */
    public function create()
    {
        return view('orangtua.create');
    }

    /**
     * Store a newly created resource in storage.
     * Menyimpan data baru ke database.
     */
    public function store(Request $request)
    {

        $request->validate([
            'no_kk' => 'required|unique:orang_tuas',
            'nik_ibu' => 'required|unique:orang_tuas',
            'nama_ibu' => 'required',
            'golongan_darah_ibu' => 'nullable',
            'tempat_lahir_ibu' => 'nullable',
            'tanggal_lahir_ibu' => 'nullable|date',
            'nik_ayah' => 'required|unique:orang_tuas',
            'nama_ayah' => 'required',
            'alamat' => 'required',
            'no_telp' => 'nullable',
        ]);

        OrangTua::create($request->all());

        return redirect()->route('orangtua.index')
            ->with('success', 'Data orang tua berhasil ditambahkan!');

    }

    /**
     * Display the specified resource.
     * Menampilkan detail data orang tua.
     */
    public function show(OrangTua $orangTua)
    {
        return view('orangtua.show', compact('orangTua'));
    }

    /**
     * Show the form for editing the specified resource.
     * Menampilkan form edit data orang tua.
     */
    public function edit(OrangTua $orangTua)
    {
        return view('orangtua.edit', compact('orangTua'));
    }

    /**
     * Update the specified resource in storage.
     * Menyimpan perubahan data ke database.
     */
    public function update(Request $request, OrangTua $orangTua)
    {
        $request->validate([
            'no_kk' => 'required|unique:orang_tuas,no_kk,' . $orangTua->id,
            'nik_ibu' => 'required|unique:orang_tuas,nik_ibu,' . $orangTua->id,
            'nama_ibu' => 'required',
            'golongan_darah_ibu' => 'nullable',
            'tempat_lahir_ibu' => 'nullable',
            'tanggal_lahir_ibu' => 'nullable|date',
            'nik_ayah' => 'required|unique:orang_tuas,nik_ayah,' . $orangTua->id,
            'nama_ayah' => 'required',
            'alamat' => 'required',
            'no_telp' => 'nullable',
        ]);

        $orangTua->update($request->all());

        return redirect()->route('orangtua.index')
            ->with('success', 'Data orang tua berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     * Menghapus data dari database.
     */
    public function destroy(OrangTua $orangTua)
    {
        $orangTua->delete();

        return redirect()->route('orangtua.index')
            ->with('success', 'Data orang tua berhasil dihapus!');
    }
}
