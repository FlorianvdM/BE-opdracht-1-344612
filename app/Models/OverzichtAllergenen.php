<?php

namespace App\Models;

/**
 * Model voor user story 01 (Overzicht Allergenen, opdracht 4).
 * Alle data gaat via stored procedures en PDO (zie PdoModel).
 * Gewone (niet-static) methodes, zodat we het model in een unit-test kunnen mocken.
 */
class OverzichtAllergenen extends PdoModel
{
    // Wireframe-02: alle allergenen voor de keuzelijst
    public function getAllergenen(): array
    {
        return self::haalAlles('CALL sp_GetAllergenen()');
    }

    // Wireframe-02: één pagina met producten die allergenen bevatten.
    // $allergeenId = null betekent: alle allergenen laten zien.
    public function getProducten(?int $allergeenId, int $limit, int $offset): array
    {
        return self::haalAlles(
            'CALL sp_GetProductenMetAllergenen(?, ?, ?)',
            [$allergeenId, $limit, $offset]
        );
    }

    // Totaal aantal regels in het overzicht, om het aantal pagina's te berekenen
    public function telProducten(?int $allergeenId): int
    {
        $rij = self::haalEen('CALL sp_TelProductenMetAllergenen(?)', [$allergeenId]);

        return (int) ($rij->Totaal ?? 0);
    }

    // Wireframe-03 en 04: leverancier van een product (of null als die er niet is)
    public function getLeverancierVanProduct(int $productId): ?object
    {
        return self::haalEen('CALL sp_GetLeverancierVanProduct(?)', [$productId]);
    }
}
