<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Maakt de stored procedures voor opdracht 4 (Overzicht Allergenen).
     */
    public function up(): void
    {
        // Eerst oude versies weghalen, zodat de migration opnieuw kan draaien
        $this->down();

        // Wireframe-02: alle allergenen voor de keuzelijst
        DB::unprepared("
            CREATE PROCEDURE sp_GetAllergenen()
            BEGIN
                SELECT  A.Id
                       ,A.Naam
                FROM Allergeen AS A
                WHERE A.IsActief = 1
                ORDER BY A.Naam ASC;
            END
        ");

        // Wireframe-02: producten met allergenen, gesorteerd op productnaam (A-Z).
        // p_AllergeenId = NULL geeft alles, anders alleen dat allergeen.
        // p_Limit en p_Offset zijn voor de pagination (max 4 per pagina).
        DB::unprepared("
            CREATE PROCEDURE sp_GetProductenMetAllergenen(
                 IN p_AllergeenId INT UNSIGNED
                ,IN p_Limit       INT UNSIGNED
                ,IN p_Offset      INT UNSIGNED
            )
            BEGIN
                SELECT  P.Id           AS ProductId
                       ,P.Naam         AS ProductNaam
                       ,A.Naam         AS AllergeenNaam
                       ,A.Omschrijving
                       ,M.AantalAanwezig
                FROM ProductPerAllergeen AS PPA
                INNER JOIN Product   AS P ON P.Id = PPA.ProductId
                INNER JOIN Allergeen AS A ON A.Id = PPA.AllergeenId
                LEFT JOIN  Magazijn  AS M ON M.ProductId = P.Id
                WHERE PPA.IsActief = 1
                  AND P.IsActief   = 1
                  AND A.IsActief   = 1
                  AND (p_AllergeenId IS NULL OR PPA.AllergeenId = p_AllergeenId)
                ORDER BY P.Naam ASC, A.Naam ASC
                LIMIT p_Limit OFFSET p_Offset;
            END
        ");

        // Telt de regels van het overzicht (zelfde filter), voor het aantal pagina's
        DB::unprepared("
            CREATE PROCEDURE sp_TelProductenMetAllergenen(IN p_AllergeenId INT UNSIGNED)
            BEGIN
                SELECT COUNT(*) AS Totaal
                FROM ProductPerAllergeen AS PPA
                INNER JOIN Product   AS P ON P.Id = PPA.ProductId
                INNER JOIN Allergeen AS A ON A.Id = PPA.AllergeenId
                WHERE PPA.IsActief = 1
                  AND P.IsActief   = 1
                  AND A.IsActief   = 1
                  AND (p_AllergeenId IS NULL OR PPA.AllergeenId = p_AllergeenId);
            END
        ");

        // Wireframe-03 en 04: leverancier van een product met zijn adres.
        // LEFT JOIN op Contact, want een leverancier kan geen adres hebben.
        DB::unprepared("
            CREATE PROCEDURE sp_GetLeverancierVanProduct(IN p_ProductId INT UNSIGNED)
            BEGIN
                SELECT  P.Naam AS ProductNaam
                       ,L.Id   AS LeverancierId
                       ,L.Naam AS LeverancierNaam
                       ,L.ContactPersoon
                       ,L.Mobiel
                       ,C.Stad
                       ,C.Straat
                       ,C.Huisnummer
                FROM ProductPerLeverancier AS PPL
                INNER JOIN Product     AS P ON P.Id = PPL.ProductId
                INNER JOIN Leverancier AS L ON L.Id = PPL.LeverancierId
                LEFT JOIN  Contact     AS C ON C.Id = L.ContactId
                WHERE PPL.ProductId = p_ProductId
                ORDER BY PPL.DatumLevering DESC
                LIMIT 1;
            END
        ");
    }

    /**
     * Haalt de stored procedures weer weg.
     */
    public function down(): void
    {
        DB::unprepared('DROP PROCEDURE IF EXISTS sp_GetAllergenen');
        DB::unprepared('DROP PROCEDURE IF EXISTS sp_GetProductenMetAllergenen');
        DB::unprepared('DROP PROCEDURE IF EXISTS sp_TelProductenMetAllergenen');
        DB::unprepared('DROP PROCEDURE IF EXISTS sp_GetLeverancierVanProduct');
    }
};
