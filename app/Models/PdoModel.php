<?php

namespace App\Models;

use Illuminate\Support\Facades\DB;
use PDO;

/**
 * Basisklasse voor alle models die met PDO en stored procedures werken.
 * De code die anders in elk model terug zou komen, staat hier één keer.
 */
abstract class PdoModel
{
    // Voert een query of stored procedure uit en geeft ALLE rijen terug
    protected static function haalAlles(string $sql, array $parameters = []): array
    {
        // Laravel heeft de PDO-verbinding al opgebouwd, die gebruiken we hier
        $statement = DB::connection()->getPdo()->prepare($sql);
        $statement->execute($parameters);

        $rijen = $statement->fetchAll(PDO::FETCH_OBJ);
        $statement->closeCursor(); // nodig na een stored procedure

        return $rijen;
    }

    // Voert een query of stored procedure uit en geeft de EERSTE rij terug (of null)
    protected static function haalEen(string $sql, array $parameters = []): ?object
    {
        $rijen = self::haalAlles($sql, $parameters);

        return $rijen[0] ?? null;
    }
}
