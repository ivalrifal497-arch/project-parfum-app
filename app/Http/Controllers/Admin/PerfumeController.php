<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Perfume;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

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
            $destinationPath = public_path('uploads/perfumes');
            File::ensureDirectoryExists($destinationPath);

            $file = $request->file('image');
            $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $file->move($destinationPath, $filename);

            $validated['image_url'] = 'uploads/perfumes/' . $filename;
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
            if ($produk->image_url && File::exists(public_path($produk->image_url))) {
                File::delete(public_path($produk->image_url));
            }

            $destinationPath = public_path('uploads/perfumes');
            File::ensureDirectoryExists($destinationPath);

            $file = $request->file('image');
            $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $file->move($destinationPath, $filename);

            $validated['image_url'] = 'uploads/perfumes/' . $filename;
        }

        unset($validated['image']);
        $produk->update($validated);

        return redirect()->route('admin.produk.index')->with('success', 'Produk berhasil diperbarui.');
    }

    public function destroy(Perfume $produk)
    {
        if ($produk->image_url && File::exists(public_path($produk->image_url))) {
            File::delete(public_path($produk->image_url));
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