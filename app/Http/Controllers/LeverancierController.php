<?php

namespace App\Http\Controllers;

use App\Models\Leverancier;
use Illuminate\Http\Request;

class LeverancierController extends Controller
{
    // Wireframe 01: overzicht van alle leveranciers, met pagination (max 4 per pagina)
    public function index(Request $request)
    {
        $totaal = Leverancier::telLeveranciers();
        [$pagina, $aantalPaginas, $offset] = $this->berekenPaginering($request, $totaal);

        // Het model roept de stored procedure sp_OverzichtLeveranciersPaginated aan
        $leveranciers = Leverancier::getLeveranciersOverzichtPaginated(self::RECORDS_PER_PAGINA, $offset);

        return view('leverancier.index', [
            'leveranciers'  => $leveranciers,
            'pagina'        => $pagina,
            'aantalPaginas' => $aantalPaginas,
        ]);
    }

    // Wireframe 02 en 03: geleverde producten van één leverancier, met pagination
    public function producten(Request $request, int $id)
    {
        $leverancier = Leverancier::getLeverancierById($id);

        // Bestaat de leverancier niet? Dan een 404-pagina tonen
        abort_if($leverancier === null, 404);

        $totaal = Leverancier::telGeleverdeProducten($id);
        [$pagina, $aantalPaginas, $offset] = $this->berekenPaginering($request, $totaal);

        $producten = Leverancier::getGeleverdeProductenPaginated($id, self::RECORDS_PER_PAGINA, $offset);

        return view('leverancier.producten', [
            'leverancier'   => $leverancier,
            'producten'     => $producten,
            'pagina'        => $pagina,
            'aantalPaginas' => $aantalPaginas,
        ]);
    }
}
