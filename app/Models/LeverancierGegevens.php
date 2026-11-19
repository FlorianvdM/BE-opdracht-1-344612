<?php

namespace App\Models;

use Illuminate\Support\Facades\DB;

/**
 * Model voor user story 01 (Wijzigen leverancier).
 * Alle data gaat via stored procedures en PDO.
 * Gewone (niet-static) methodes, zodat we het model in een unit-test kunnen mocken.
 */
class LeverancierGegevens extends PdoModel
{
    // Wireframe-02: een pagina met leveranciers (bijv. 4 stuks, vanaf record 0)
    public function getLeveranciers(int $limit, int $offset): array
    {
        return self::haalAlles('CALL sp_LeveranciersPaginated(?, ?)', [$limit, $offset]);
    }

    // Totaal aantal leveranciers, om het aantal pagina's te berekenen
    public function telLeveranciers(): int
    {
        $rij = self::haalEen('CALL sp_TelLeveranciers()');

        return (int) ($rij->Totaal ?? 0);
    }

    // Wireframe-03 en 04: één leverancier met zijn adres (of null als hij niet bestaat)
    public function getDetails(int $leverancierId): ?object
    {
        return self::haalEen('CALL sp_LeverancierDetails(?)', [$leverancierId]);
    }

    // Wireframe-04: slaat de wijzigingen op.
    // Gaat het mis (bijv. dubbel mobiel nummer), dan gooit PDO een exception.
    public function wijzig(int $leverancierId, array $gegevens): void
    {
        $statement = DB::connection()->getPdo()->prepare(
            'CALL sp_WijzigLeverancier(?, ?, ?, ?, ?, ?, ?, ?, ?)'
        );

        $statement->execute([
            $leverancierId,
            $gegevens['naam'],
            $gegevens['contactpersoon'],
            $gegevens['leveranciernummer'],
            $gegevens['mobiel'],
            $gegevens['straat'],
            $gegevens['huisnummer'],
            $gegevens['postcode'],
            $gegevens['stad'],
        ]);

        $statement->closeCursor(); // nodig na een stored procedure
    }
}