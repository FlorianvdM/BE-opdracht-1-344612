<?php

namespace App\Http\Controllers;

use App\Models\Magazijn;
use Illuminate\Http\Request;

class MagazijnController extends Controller
{
    // Overzicht Magazijn Jamin, met pagination (max 4 producten per pagina)
    public function index(Request $request)
    {
        // Eerst tellen, dan weten we hoeveel pagina's er zijn
        $totaal = Magazijn::telProducten();
        [$pagina, $aantalPaginas, $offset] = $this->berekenPaginering($request, $totaal);

        // De stored procedure geeft alleen de producten van deze pagina terug
        $producten = Magazijn::getOverzicht(self::RECORDS_PER_PAGINA, $offset);

        return view('magazijn.index', [
            'producten'     => $producten,
            'pagina'        => $pagina,
            'aantalPaginas' => $aantalPaginas,
        ]);
    }
}
