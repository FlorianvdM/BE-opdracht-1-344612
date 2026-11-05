<?php

namespace App\Models;

use Illuminate\Support\Facades\DB;

/**
 * Levering: een levering van een leverancier aan het magazijn.
 * Gebruikt de tabel van ProductPerLeverancier (tabel, velden en relaties worden geërfd).
 */
class Levering extends ProductPerLeverancier
{
    /**
     * Haalt de gegevens op voor het formulier "Levering product" (wireframe 04).
     * Geeft null terug als er niets gevonden is.
     */
    public static function getProductLeveringDetails(int $leverancierId, int $productId): ?object
    {
        $resultaat = DB::select('CALL spGetProductLeveringDetails(?, ?)', [$leverancierId, $productId]);

        return $resultaat[0] ?? null;
    }

    /**
     * Slaat een nieuwe levering op en verhoogt de voorraad in het magazijn.
     * Dit gebeurt allebei in de stored procedure.
     */
    public static function voegLeveringToe(
        int $leverancierId,
        int $productId,
        int $aantal,
        ?string $datumEerstvolgende = null,
    ): bool {
        return DB::statement('CALL spVoegProductLeveringToe(?, ?, ?, ?)', [
            $leverancierId,
            $productId,
            $aantal,
            $datumEerstvolgende,
        ]);
    }
}
