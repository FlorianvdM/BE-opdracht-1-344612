<?php

namespace App\Http\Controllers;

use App\Models\Allergeen;
use App\Models\Product;

class AllergeenController extends Controller
{
    public function show($productId)
    {
        $product = Product::find($productId);

        $allergenen = Allergeen::whereHas('productAllergenen', fn ($query) => $query->where('ProductId', $productId))
            ->orderBy('Naam', 'asc')
            ->get();

        // Controleren of er allergenen zijn
        $heeftAllergenen = count($allergenen) > 0;
        $geenAllergenenMelding = '';

        if (! $heeftAllergenen) {
            $geenAllergenenMelding = 'In dit product zitten geen stoffen die een allergische reactie kunnen veroorzaken';
        }

        return view('allergeen.show', [
            'product' => $product,
            'allergenen' => $allergenen,
            'heeftAllergenen' => $heeftAllergenen,
            'geenAllergenenMelding' => $geenAllergenenMelding,
        ]);
    }
}
