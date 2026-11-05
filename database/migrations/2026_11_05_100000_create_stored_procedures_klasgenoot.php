<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * De stored procedures van de klasgenoot (spGet... en spVoegProductLeveringToe).
 * Letterlijk overgenomen uit zijn Database_jamin.sql, zodat de code met zijn models werkt.
 */
return new class extends Migration
{
    public function up(): void
    {
        // spGetLeveranciersOverzicht
        DB::unprepared('DROP PROCEDURE IF EXISTS spGetLeveranciersOverzicht');
        DB::unprepared(<<<'SQL'
CREATE PROCEDURE spGetLeveranciersOverzicht()
BEGIN
    SELECT 
         l.Id
        ,l.Naam
        ,l.ContactPersoon
        ,l.LeverancierNummer
        ,l.Mobiel
        ,COUNT(DISTINCT ppl.ProductId) AS AantalVerschillendeProducten
    FROM Leverancier l
    LEFT JOIN ProductPerLeverancier ppl ON l.Id = ppl.LeverancierId
    GROUP BY l.Id, l.Naam, l.ContactPersoon, l.LeverancierNummer, l.Mobiel
    ORDER BY AantalVerschillendeProducten DESC;
END
SQL);

        // spGetLeverancierById
        DB::unprepared('DROP PROCEDURE IF EXISTS spGetLeverancierById');
        DB::unprepared(<<<'SQL'
CREATE PROCEDURE spGetLeverancierById(IN p_LeverancierId INT)
BEGIN
    SELECT 
         Id
        ,Naam
        ,ContactPersoon
        ,LeverancierNummer
        ,Mobiel
    FROM Leverancier
    WHERE Id = p_LeverancierId;
END
SQL);

        // spGetGeleverdeProductenByLeverancierId
        DB::unprepared('DROP PROCEDURE IF EXISTS spGetGeleverdeProductenByLeverancierId');
        DB::unprepared(<<<'SQL'
CREATE PROCEDURE spGetGeleverdeProductenByLeverancierId(IN p_LeverancierId INT)
BEGIN
    SELECT 
         p.Id AS ProductId
        ,p.Naam AS ProductNaam
        ,p.IsActief AS ProductIsActief
        ,m.AantalAanwezig
        ,m.VerpakkingsEenheid
        ,MAX(ppl.DatumLevering) AS LaatsteLevering
    FROM ProductPerLeverancier ppl
    INNER JOIN Product p ON ppl.ProductId = p.Id
    LEFT JOIN Magazijn m ON p.Id = m.ProductId
    WHERE ppl.LeverancierId = p_LeverancierId
    GROUP BY p.Id, p.Naam, p.IsActief, m.AantalAanwezig, m.VerpakkingsEenheid
    ORDER BY m.AantalAanwezig DESC;
END
SQL);

        // spGetProductLeveringDetails
        DB::unprepared('DROP PROCEDURE IF EXISTS spGetProductLeveringDetails');
        DB::unprepared(<<<'SQL'
CREATE PROCEDURE spGetProductLeveringDetails(IN p_LeverancierId INT, IN p_ProductId INT)
BEGIN
    SELECT 
         p.Id AS ProductId
        ,p.Naam AS ProductNaam
        ,p.IsActief AS ProductIsActief
        ,l.Id AS LeverancierId
        ,l.Naam AS LeverancierNaam
        ,l.ContactPersoon
        ,l.Mobiel
    FROM Product p
    CROSS JOIN Leverancier l
    WHERE p.Id = p_ProductId AND l.Id = p_LeverancierId;
END
SQL);

        // spVoegProductLeveringToe
        DB::unprepared('DROP PROCEDURE IF EXISTS spVoegProductLeveringToe');
        DB::unprepared(<<<'SQL'
CREATE PROCEDURE spVoegProductLeveringToe(
    IN p_LeverancierId INT,
    IN p_ProductId INT,
    IN p_Aantal INT,
    IN p_DatumEerstVolgendeLevering DATE
)
BEGIN
    INSERT INTO ProductPerLeverancier (
         LeverancierId
        ,ProductId
        ,DatumLevering
        ,Aantal
        ,DatumEerstVolgendeLevering
        ,IsActief
        ,DatumAangemaakt
        ,DatumGewijzigd
    ) VALUES (
         p_LeverancierId
        ,p_ProductId
        ,CURDATE()
        ,p_Aantal
        ,p_DatumEerstVolgendeLevering
        ,1
        ,NOW(6)
        ,NOW(6)
    );

    UPDATE Magazijn
    SET AantalAanwezig = COALESCE(AantalAanwezig, 0) + p_Aantal,
        DatumGewijzigd = NOW(6)
    WHERE ProductId = p_ProductId;
END
SQL);

    }

    public function down(): void
    {
        DB::unprepared('DROP PROCEDURE IF EXISTS spGetLeveranciersOverzicht');
        DB::unprepared('DROP PROCEDURE IF EXISTS spGetLeverancierById');
        DB::unprepared('DROP PROCEDURE IF EXISTS spGetGeleverdeProductenByLeverancierId');
        DB::unprepared('DROP PROCEDURE IF EXISTS spGetProductLeveringDetails');
        DB::unprepared('DROP PROCEDURE IF EXISTS spVoegProductLeveringToe');
    }
};
