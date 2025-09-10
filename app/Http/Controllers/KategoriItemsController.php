<?php

namespace App\Http\Controllers;

use App\Models\KategoriItem;
use App\Models\MasterItem;
use Illuminate\Http\Request;

class KategoriItemsController extends Controller
{
    public function index(Request $request)
    {
        $query = KategoriItem::query();

        if ($request->filled('kode')) {
            $query->where('kode', 'like', "%{$request->kode}%");
        }
        if ($request->filled('nama')) {
            $query->where('nama', 'like', "%{$request->nama}%");
        }

        $kategori = $query->with('items')->paginate(10);

        return view('kategori_items.index', compact('kategori'));
    }

    public function create()
    {
        $items = MasterItem::all();
        return view('kategori_items.form', ['kategori' => new KategoriItem(), 'items' => $items]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'kode' => 'required|unique:kategori_items,kode',
            'nama' => 'required',
            'items' => 'array'
        ]);

        $kategori = KategoriItem::create($data);
        $kategori->items()->sync($request->items ?? []);

        return redirect()->route('kategori-items.index');
    }

    public function edit(KategoriItem $kategoriItem)
{
    $items = MasterItem::all();
    return view('kategori_items.form', [
        'kategori' => $kategoriItem,
        'items' => $items
    ]);
}


    public function update(Request $request, KategoriItem $kategoriItem)
    {
        $data = $request->validate([
            'kode' => 'required|unique:kategori_items,kode,' . $kategoriItem->id,
            'nama' => 'required',
            'items' => 'array'
        ]);

        $kategoriItem->update($data);
        $kategoriItem->items()->sync($request->items ?? []);

        return redirect()->route('kategori-items.index');
    }

    public function show(KategoriItem $kategoriItem)
    {
        $kategoriItem->load('items');
        return view('kategori_items.show', compact('kategoriItem'));
    }

    public function destroy(KategoriItem $kategoriItem)
    {
        $kategoriItem->delete();
        return redirect()->route('kategori-items.index');
    }
}

