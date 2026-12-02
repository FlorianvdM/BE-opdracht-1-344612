<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

abstract class Controller
{
    // Maximaal aantal records per pagina (eis uit de opdracht)
    protected const RECORDS_PER_PAGINA = 4;

    // Rekent uit welke pagina getoond wordt, hoeveel pagina's er zijn
    // en hoeveel records de stored procedure moet overslaan (offset).
    protected function berekenPaginering(Request $request, int $totaal): array
    {
        $aantalPaginas = max(1, (int) ceil($totaal / self::RECORDS_PER_PAGINA));

        // Paginanummer uit de url (?pagina=2), altijd tussen 1 en het laatste nummer
        $pagina = (int) $request->query('pagina', 1);
        $pagina = min(max($pagina, 1), $aantalPaginas);

        // Pagina 2 → de eerste 4 records overslaan
        $offset = ($pagina - 1) * self::RECORDS_PER_PAGINA;

        return [$pagina, $aantalPaginas, $offset];
    }
}
