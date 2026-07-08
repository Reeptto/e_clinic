<?php

namespace App\Http\Controllers;

use App\Models\Berobat;
use Illuminate\Http\Request;

class BerobatController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $berobat = Berobat::all();
        return view('berobat.index', compact('berobat'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $pasien = \App\Models\Pasien::all();
        $dokter = \App\Models\Dokter::all();
        return view('berobat.create', compact('pasien', 'dokter'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'no_transaksi' => 'required|string|max:255|unique:berobat,no_transaksi',
            'pasien_id' => 'required|exists:pasien,id',
            'dokter_id' => 'required|exists:dokter,id',
            'tanggal_berobat' => 'required|date',
            'keluhan' => 'required|string|max:255',
            'biaya_admin' => 'required|numeric|min:0',
        ]);

        Berobat::create($request->all());
        return redirect()->route('berobat.index')->with('success', 'Berobat berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Berobat $berobat)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Berobat $berobat)
    {
        $berobat = Berobat::findOrFail($berobat->id);
        return view('berobat.edit', compact('berobat'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Berobat $berobat)
    {
        $request->validate([
            'no_transaksi' => 'required|string|max:255|unique:berobat,no_transaksi',
            'pasien_id' => 'required|exists:pasien,id',
            'dokter_id' => 'required|exists:dokter,id',
            'tanggal_berobat' => 'required|date',
            'keluhan' => 'required|string|max:255',
            'biaya_admin' => 'required|numeric|min:0',
        ]);

        $berobat = Berobat::findOrFail($berobat->id);
        $berobat->update($request->all());
        return redirect()->route('berobat.index')->with('success', 'Berobat berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Berobat $berobat)
    {
        $berobat = Berobat::findOrFail($berobat->id);
        $berobat->delete();
        return redirect()->route('berobat.index')->with('success', 'Berobat berhasil dihapus.');
    }
}
