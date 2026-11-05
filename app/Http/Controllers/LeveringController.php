<?php

namespace App\Http\Controllers;

use App\Models\Magazijn;
use App\Models\Product;
use App\Models\ProductPerLeverancier;

class LeveringController extends Controller
{
    public function show($productId)
    {
        $product = Product::find($productId);
        $magazijn = Magazijn::where('ProductId', $productId)->first();

        $leveringen = ProductPerLeverancier::with('leverancier')
            ->where('ProductId', $productId)
            ->orderBy('DatumLevering', 'asc')
            ->get();

        $leverancier = $leveringen->first()?->leverancier;

        // Controleren of er voorraad is
        $heeftVoorraad = true;
        $geenVoorraadMelding = '';

        if (! $magazijn || $magazijn->AantalAanwezig === null || $magazijn->AantalAanwezig == 0) {
            $heeftVoorraad = false;
            $geenVoorraadMelding = 'Er is van dit product op dit moment geen voorraad aanwezig, de verwachte eerstvolgende levering is: 30-04-2023';
        }

        return view('levering.show', [
            'product' => $product,
            'magazijn' => $magazijn,
            'leveringen' => $leveringen,
            'leverancier' => $leverancier,
            'heeftVoorraad' => $heeftVoorraad,
            'geenVoorraadMelding' => $geenVoorraadMelding,
        ]);
    }
}
