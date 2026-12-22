<?php

namespace App\Http\Controllers;

use App\Models\Penerbit;
use Illuminate\Http\Request;

class PenerbitController extends Controller
{
    public function index()
    {
        $penerbit = Penerbit::with('buku')->get();

        return view('penerbit.index', compact('penerbit'));
    }

    public function create()
    {
        return view('penerbit.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required',
            'kota' => 'required'
        ]);

        Penerbit::create([
            'nama' => $request->nama,
            'kota' => $request->kota
        ]);

        return redirect('/penerbit');
    }

    public function edit($id)
    {
        $penerbit = Penerbit::findOrFail($id);

        return view('penerbit.edit', compact('penerbit'));
    }

    public function update(Request $request, $id)
    {
        $penerbit = Penerbit::findOrFail($id);

        $request->validate([
            'nama' => 'required',
            'kota' => 'required'
        ]);

        $penerbit->update($request->all());

        return redirect('/penerbit');
    }

    public function destroy($id)
    {
        $penerbit = Penerbit::findOrFail($id);

        $penerbit->delete();

        return redirect('/penerbit');
    }
}
