<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Perfume;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PerfumeController extends Controller
{
    public function index()
    {
        $perfumes = Perfume::latest()->get();
        return view('admin.produk.index', compact('perfumes'));
    }

    public function create()
    {
        return view('admin.produk.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'        => ['required', 'string', 'max:150'],
            'brand'       => ['required', 'string', 'max:100'],
            'category'    => ['required', 'string', 'max:100'],
            'volume'      => ['required', 'string', 'max:50'],
            'gender'      => ['required', 'string', 'max:50'],
            'price'       => ['required', 'numeric', 'min:0'],
            'description' => ['required', 'string'],
            'image'       => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('perfumes', 'public');
            $validated['image_url'] = 'storage/' . $path;
        }

        unset($validated['image']);
        Perfume::create($validated);

        return redirect()->route('admin.produk.index')->with('success', 'Produk berhasil ditambahkan.');
    }

    public function edit(Perfume $produk)
    {
        return view('admin.produk.edit', compact('produk'));
    }

    public function update(Request $request, Perfume $produk)
    {
        $validated = $request->validate([
            'name'        => ['required', 'string', 'max:150'],
            'brand'       => ['required', 'string', 'max:100'],
            'category'    => ['required', 'string', 'max:100'],
            'volume'      => ['required', 'string', 'max:50'],
            'gender'      => ['required', 'string', 'max:50'],
            'price'       => ['required', 'numeric', 'min:0'],
            'description' => ['required', 'string'],
            'image'       => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        if ($request->hasFile('image')) {
            if ($produk->image_url && str_starts_with($produk->image_url, 'storage/')) {
                $oldPath = str_replace('storage/', '', $produk->image_url);
                Storage::disk('public')->delete($oldPath);
            }

            $path = $request->file('image')->store('perfumes', 'public');
            $validated['image_url'] = 'storage/' . $path;
        }

        unset($validated['image']);
        $produk->update($validated);

        return redirect()->route('admin.produk.index')->with('success', 'Produk berhasil diperbarui.');
    }

    public function destroy(Perfume $produk)
    {
        if ($produk->image_url && str_starts_with($produk->image_url, 'storage/')) {
            $oldPath = str_replace('storage/', '', $produk->image_url);
            Storage::disk('public')->delete($oldPath);
        }

        $produk->delete();

        return redirect()->route('admin.produk.index')->with('success', 'Produk berhasil dihapus.');
    }

    public function exportPdf()
    {
        $perfumes = Perfume::latest()->get();
        $pdf = Pdf::loadView('admin.produk.pdf', compact('perfumes'))->setPaper('a4', 'landscape');

        return $pdf->download('laporan-data-produk-parfume.pdf');
    }
}