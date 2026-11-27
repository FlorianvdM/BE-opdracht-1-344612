/********************************************************************************
-- Doel : Stored procedures voor user story 01 Wijzigen leverancier (opdracht 3)
-- ******************************************************************************
-- Versie     Datum          Auteur			Omschrijving
-- ******     **********     **********		**************
-- 01         19-11-2026     FlorianvdM		4 stored procedures aangemaakt
*********************************************************************************/

USE Jamin;

DROP PROCEDURE IF EXISTS sp_LeveranciersPaginated;
DROP PROCEDURE IF EXISTS sp_TelLeveranciers;
DROP PROCEDURE IF EXISTS sp_LeverancierDetails;
DROP PROCEDURE IF EXISTS sp_WijzigLeverancier;

DELIMITER $$

-- Wireframe-02: leveranciers per pagina (server-side pagination)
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
END $$

-- Telt alle actieve leveranciers (voor het aantal pagina's)
CREATE PROCEDURE sp_TelLeveranciers()
BEGIN
    SELECT COUNT(*) AS Totaal
    FROM Leverancier
    WHERE IsActief = 1;
END $$

-- Wireframe-03 en 04: één leverancier met zijn contactgegevens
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
END $$

-- Wireframe-04: wijzigt Leverancier en Contact, bij een fout alles terugdraaien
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

    UPDATE Leverancier
    SET  Naam              = p_Naam
        ,ContactPersoon    = p_ContactPersoon
        ,LeverancierNummer = p_LeverancierNummer
        ,Mobiel            = p_Mobiel
        ,DatumGewijzigd    = NOW(6)
    WHERE Id = p_LeverancierId;

    UPDATE Contact
    SET  Straat         = p_Straat
        ,Huisnummer     = p_Huisnummer
        ,Postcode       = p_Postcode
        ,Stad           = p_Stad
        ,DatumGewijzigd = NOW(6)
    WHERE Id = (SELECT ContactId FROM Leverancier WHERE Id = p_LeverancierId);

    COMMIT;
END $$

DELIMITER ;