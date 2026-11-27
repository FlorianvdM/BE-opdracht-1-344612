<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Maakt de stored procedures voor opdracht 3 (Wijzigen leverancier).
     */
    public function up(): void
    {
        // Eerst oude versies weghalen, zodat de migration opnieuw kan draaien
        $this->down();

        // Wireframe-02: leveranciers per pagina (server-side pagination).
        // p_Limit = hoeveel records (4), p_Offset = hoeveel records overslaan.
        DB::unprepared("
            CREATE PROCEDURE sp_LeveranciersPaginated(
                 IN p_Limit  INT UNSIGNED
                ,IN p_Offset INT UNSIGNED
            )
            BEGIN
                SELECT  L.Id
                       ,L.Naam
                       ,L.ContactPersoon
                       ,L.LeverancierNummer
                       ,L.Mobiel
                FROM Leverancier AS L
                WHERE L.IsActief = 1
                ORDER BY L.Id ASC
                LIMIT p_Limit OFFSET p_Offset;
            END
        ");

        // Telt alle actieve leveranciers, nodig om het aantal pagina's te berekenen
        DB::unprepared("
            CREATE PROCEDURE sp_TelLeveranciers()
            BEGIN
                SELECT COUNT(*) AS Totaal
                FROM Leverancier
                WHERE IsActief = 1;
            END
        ");

        // Wireframe-03 en 04: één leverancier met zijn contactgegevens (adres)
        DB::unprepared("
            CREATE PROCEDURE sp_LeverancierDetails(IN p_LeverancierId INT UNSIGNED)
            BEGIN
                SELECT  L.Id
                       ,L.Naam
                       ,L.ContactPersoon
                       ,L.LeverancierNummer
                       ,L.Mobiel
                       ,C.Id AS ContactId
                       ,C.Straat
                       ,C.Huisnummer
                       ,C.Postcode
                       ,C.Stad
                FROM Leverancier AS L
                    LEFT JOIN Contact AS C ON C.Id = L.ContactId  -- LEFT JOIN: ook leveranciers zonder adres
                WHERE L.Id = p_LeverancierId;
            END
        ");

        // Wireframe-04: wijzigt Leverancier en Contact in één keer.
        // Gaat er iets fout (bijv. dubbel mobiel nummer), dan wordt alles
        // teruggedraaid en gaat de fout door naar PHP (RESIGNAL).
        DB::unprepared("
            CREATE PROCEDURE sp_WijzigLeverancier(
                 IN p_LeverancierId     INT UNSIGNED
                ,IN p_Naam              VARCHAR(100)
                ,IN p_ContactPersoon    VARCHAR(100)
                ,IN p_LeverancierNummer VARCHAR(20)
                ,IN p_Mobiel            VARCHAR(20)
                ,IN p_Straat            VARCHAR(100)
                ,IN p_Huisnummer        VARCHAR(10)
                ,IN p_Postcode          VARCHAR(7)
                ,IN p_Stad              VARCHAR(100)
            )
            BEGIN
                DECLARE EXIT HANDLER FOR SQLEXCEPTION
                BEGIN
                    ROLLBACK;
                    RESIGNAL;
                END;

                START TRANSACTION;

                -- Gegevens van de leverancier zelf
                UPDATE Leverancier
                SET  Naam              = p_Naam
                    ,ContactPersoon    = p_ContactPersoon
                    ,LeverancierNummer = p_LeverancierNummer
                    ,Mobiel            = p_Mobiel
                    ,DatumGewijzigd    = NOW(6)
                WHERE Id = p_LeverancierId;

                -- Adresgegevens in de tabel Contact van deze leverancier
                UPDATE Contact
                SET  Straat         = p_Straat
                    ,Huisnummer     = p_Huisnummer
                    ,Postcode       = p_Postcode
                    ,Stad           = p_Stad
                    ,DatumGewijzigd = NOW(6)
                WHERE Id = (SELECT ContactId FROM Leverancier WHERE Id = p_LeverancierId);

                COMMIT;
            END
        ");
    }

    /**
     * Haalt de stored procedures weer weg.
     */
    public function down(): void
    {
        DB::unprepared('DROP PROCEDURE IF EXISTS sp_LeveranciersPaginated');
        DB::unprepared('DROP PROCEDURE IF EXISTS sp_TelLeveranciers');
        DB::unprepared('DROP PROCEDURE IF EXISTS sp_LeverancierDetails');
        DB::unprepared('DROP PROCEDURE IF EXISTS sp_WijzigLeverancier');
    }
};