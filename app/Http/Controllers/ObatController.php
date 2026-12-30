<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Obat;
use App\Models\Kategori;

class ObatController extends Controller
{
    public function index()
    {
        $obats = Obat::with('kategori')->get();
        return view('obat.index', compact('obats'));
    }

    public function create()
    {
        $kategoris = Kategori::all();
        return view('obat.create', compact('kategoris'));
    }

    public function store(Request $request)
    {
        Obat::create($request->all());
        return redirect()->route('obat.index');
    }

    public function edit($id)
    {
        $obat = Obat::findOrFail($id);
        $kategoris = Kategori::all();
        return view('obat.update', compact('obat', 'kategoris'));
    }

    public function update(Request $request, $id)
    {
        $obat = Obat::findOrFail($id);
        $obat->update($request->all());
        return redirect()->route('obat.index');
    }

    public function destroy($id)
    {
        $obat = Obat::findOrFail($id);
        $obat->delete();
        return redirect()->route('obat.index');
    }
}