<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    /**
     * Maakt de stored procedures voor pagination op de overzichten
     * uit opdracht 1 en 2 (opdracht 4, stap 16).
     */
    public function up(): void
    {
        // Eerst oude versies weghalen, zodat de migration opnieuw kan draaien
        $this->down();

        // Overzicht Magazijn Jamin: één pagina met actieve producten, gesorteerd op barcode.
        // LEFT JOIN, want niet elk product ligt in het magazijn (bijv. Drop ninja's).
        DB::unprepared("
            CREATE PROCEDURE sp_MagazijnPaginated(
                 IN p_Limit  INT UNSIGNED
                ,IN p_Offset INT UNSIGNED
            )
            BEGIN
                SELECT  P.Id
                       ,P.Naam
                       ,P.Barcode
                       ,M.VerpakkingsEenheid
                       ,M.AantalAanwezig
                FROM Product AS P
                LEFT JOIN Magazijn AS M ON M.ProductId = P.Id
                WHERE P.IsActief = 1
                ORDER BY P.Barcode ASC
                LIMIT p_Limit OFFSET p_Offset;
            END
        ");

        // Telt de actieve producten, voor het aantal pagina's
        DB::unprepared("
            CREATE PROCEDURE sp_TelMagazijn()
            BEGIN
                SELECT COUNT(*) AS Totaal
                FROM Product
                WHERE IsActief = 1;
            END
        ");

        // Overzicht leveranciers: één pagina met leveranciers en hun aantal verschillende producten.
        // Bij een gelijk aantal sorteren we op naam, zodat de volgorde over de pagina's vast blijft.
        // Voor het tellen gebruiken we sp_TelLeveranciers uit opdracht 3.
        DB::unprepared("
            CREATE PROCEDURE sp_OverzichtLeveranciersPaginated(
                 IN p_Limit  INT UNSIGNED
                ,IN p_Offset INT UNSIGNED
            )
            BEGIN
                SELECT  L.Id
                       ,L.Naam
                       ,L.ContactPersoon
                       ,L.LeverancierNummer
                       ,L.Mobiel
                       ,COUNT(DISTINCT PPL.ProductId) AS AantalVerschillendeProducten
                FROM Leverancier AS L
                LEFT JOIN ProductPerLeverancier AS PPL ON PPL.LeverancierId = L.Id
                WHERE L.IsActief = 1
                GROUP BY L.Id, L.Naam, L.ContactPersoon, L.LeverancierNummer, L.Mobiel
                ORDER BY AantalVerschillendeProducten DESC, L.Naam ASC
                LIMIT p_Limit OFFSET p_Offset;
            END
        ");

        // Geleverde producten: één pagina met de verschillende producten van een leverancier.
        // MAX(DatumLevering) geeft de laatste levering van dat product.
        DB::unprepared("
            CREATE PROCEDURE sp_GeleverdeProductenPaginated(
                 IN p_LeverancierId INT UNSIGNED
                ,IN p_Limit         INT UNSIGNED
                ,IN p_Offset        INT UNSIGNED
            )
            BEGIN
                SELECT  P.Id       AS ProductId
                       ,P.Naam     AS ProductNaam
                       ,P.IsActief AS ProductIsActief
                       ,M.AantalAanwezig
                       ,M.VerpakkingsEenheid
                       ,MAX(PPL.DatumLevering) AS LaatsteLevering
                FROM ProductPerLeverancier AS PPL
                INNER JOIN Product AS P ON P.Id = PPL.ProductId
                LEFT JOIN Magazijn AS M ON M.ProductId = P.Id
                WHERE PPL.LeverancierId = p_LeverancierId
                GROUP BY P.Id, P.Naam, P.IsActief, M.AantalAanwezig, M.VerpakkingsEenheid
                ORDER BY M.AantalAanwezig DESC, P.Naam ASC
                LIMIT p_Limit OFFSET p_Offset;
            END
        ");

        // Telt de verschillende producten van een leverancier, voor het aantal pagina's
        DB::unprepared("
            CREATE PROCEDURE sp_TelGeleverdeProducten(IN p_LeverancierId INT UNSIGNED)
            BEGIN
                SELECT COUNT(DISTINCT PPL.ProductId) AS Totaal
                FROM ProductPerLeverancier AS PPL
                WHERE PPL.LeverancierId = p_LeverancierId;
            END
        ");
    }

    /**
     * Haalt de stored procedures weer weg.
     */
    public function down(): void
    {
        DB::unprepared('DROP PROCEDURE IF EXISTS sp_MagazijnPaginated');
        DB::unprepared('DROP PROCEDURE IF EXISTS sp_TelMagazijn');
        DB::unprepared('DROP PROCEDURE IF EXISTS sp_OverzichtLeveranciersPaginated');
        DB::unprepared('DROP PROCEDURE IF EXISTS sp_GeleverdeProductenPaginated');
        DB::unprepared('DROP PROCEDURE IF EXISTS sp_TelGeleverdeProducten');
    }
};
