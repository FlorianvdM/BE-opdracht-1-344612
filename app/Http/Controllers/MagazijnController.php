<?php

namespace App\Http\Controllers;

use App\Models\Product;

class MagazijnController extends Controller
{
    public function index()
    {
        $producten = Product::with('magazijn')
            ->where('IsActief', 1)
            ->orderBy('Barcode', 'asc')
            ->get();

        return view('magazijn.index', [
            'producten' => $producten,
        ]);
    }
}
