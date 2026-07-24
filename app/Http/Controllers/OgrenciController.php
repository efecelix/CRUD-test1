<?php

namespace App\Http\Controllers;

use App\Models\Ogrenci;
use Illuminate\Http\Request;

class OgrenciController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $ogrenciler = Ogrenci::latest()->paginate(10);

        return view('ogrenciler.index', compact('ogrenciler'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('ogrenciler.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'ogrenci_no' => 'required|string|max:20|unique:ogrencis,ogrenci_no',
            'ad' => 'required|string|max:100',
            'soyad' => 'required|string|max:100',
            'bolum' => 'required|string|max:100',
            'email' => 'required|email|max:150|unique:ogrencis,email',
        ]);

        Ogrenci::create($validated);

        return redirect()->route('ogrenciler.index')
            ->with('basari', 'Öğrenci başarıyla eklendi.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Ogrenci $ogrenci)
    {
        return view('ogrenciler.show', compact('ogrenci'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Ogrenci $ogrenci)
    {
        return view('ogrenciler.edit', compact('ogrenci'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Ogrenci $ogrenci)
    {
        $validated = $request->validate([
            'ogrenci_no' => 'required|string|max:20|unique:ogrencis,ogrenci_no,' . $ogrenci->id,
            'ad' => 'required|string|max:100',
            'soyad' => 'required|string|max:100',
            'bolum' => 'required|string|max:100',
            'email' => 'required|email|max:150|unique:ogrencis,email,' . $ogrenci->id,
        ]);

        $ogrenci->update($validated);

        return redirect()->route('ogrenciler.index')
            ->with('basari', 'Öğrenci bilgileri güncellendi.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Ogrenci $ogrenci)
    {
        $ogrenci->delete();

        return redirect()->route('ogrenciler.index')
            ->with('basari', 'Öğrenci silindi.');
    }
}
