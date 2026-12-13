<?php

namespace App\Http\Controllers;

use App\Models\Wisata;

class HomeController extends Controller
{
    public function index()
    {
        $wisatas = Wisata::latest('id_wisata')->get();

        return view('home', compact('wisatas'));
    }

    public function show(Wisata $wisata)
    {
        $lainnya = Wisata::where('id_wisata', '!=', $wisata->id_wisata)
            ->latest('id_wisata')->take(3)->get();

        return view('detail', compact('wisata', 'lainnya'));
    }
}