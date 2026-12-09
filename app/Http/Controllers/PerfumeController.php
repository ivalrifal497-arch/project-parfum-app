<?php

namespace App\Http\Controllers;

use App\Models\Perfume;

class PerfumeController extends Controller
{
    public function home()
    {
        $perfumes = Perfume::take(3)->get();
        return view('pages.home', compact('perfumes'));
    }

    public function profile()
    {
        return view('pages.profile');
    }

    public function about()
    {
        return view('pages.about');
    }

    public function produk()
    {
        $perfumes = Perfume::paginate(4);
        return view('pages.produk', compact('perfumes'));
    }

    public function show($id)
    {
        $perfume = Perfume::findOrFail($id);
        return view('pages.detail', compact('perfume'));
    }
}