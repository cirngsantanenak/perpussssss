<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use App\Models\Penerbit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BukuController extends Controller
{
    public function index()
    {
        $buku = Buku::with('penerbit')->get();

        return view('buku.index', compact('buku'));
    }

    public function create()
    {
        $penerbit = Penerbit::all();

        return view('buku.create', compact('penerbit'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'penerbit_id' => 'required',
            'judul' => 'required',
            'tahun_terbit' => 'required|integer',
            'stok' => 'required|integer|min:0',
            'cover' => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
        ]);

        $data = $request->except('cover');

        if ($request->hasFile('cover')) {
            $data['cover'] = $request->file('cover')
                ->store('cover-buku', 'public');
        }

        Buku::create($data);

        return redirect('/buku');
    }

    public function edit($id)
    {
        $buku = Buku::findOrFail($id);
        $penerbit = Penerbit::all();

        return view('buku.edit', compact('buku', 'penerbit'));
    }

    public function update(Request $request, $id)
    {
        $buku = Buku::findOrFail($id);

        $request->validate([
            'penerbit_id' => 'required',
            'judul' => 'required',
            'tahun_terbit' => 'required|integer',
            'stok' => 'required|integer|min:0',
            'cover' => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
        ]);

        $data = $request->except('cover');

        if ($request->hasFile('cover')) {

            if ($buku->cover) {
                Storage::disk('public')->delete($buku->cover);
            }

            $data['cover'] = $request->file('cover')
                ->store('cover-buku', 'public');
        }

        $buku->update($data);

        return redirect('/buku');
    }

    public function destroy($id)
    {
        $buku = Buku::findOrFail($id);

        if ($buku->cover) {
            Storage::disk('public')->delete($buku->cover);
        }

        $buku->delete();

        return redirect('/buku');
    }
}
