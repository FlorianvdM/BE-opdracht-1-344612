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

/********************************************************************************
-- Doel : Stored procedures voor user story 01 Overzicht Allergenen (opdracht 4)
-- ******************************************************************************
-- Versie     Datum          Auteur			Omschrijving
-- ******     **********     **********		**************
-- 01         27-11-2026     FlorianvdM		4 stored procedures aangemaakt
*********************************************************************************/

DROP PROCEDURE IF EXISTS sp_GetAllergenen;
DROP PROCEDURE IF EXISTS sp_GetProductenMetAllergenen;
DROP PROCEDURE IF EXISTS sp_TelProductenMetAllergenen;
DROP PROCEDURE IF EXISTS sp_GetLeverancierVanProduct;

DELIMITER $$

-- Wireframe-02: alle allergenen voor de keuzelijst
CREATE PROCEDURE sp_GetAllergenen()
BEGIN
    SELECT  A.Id
           ,A.Naam
    FROM Allergeen AS A
    WHERE A.IsActief = 1
    ORDER BY A.Naam ASC;
END $$

-- Wireframe-02: producten met allergenen, gesorteerd op productnaam (A-Z).
-- p_AllergeenId = NULL geeft alle allergenen, anders alleen dat allergeen.
-- p_Limit en p_Offset zijn voor de pagination (max 4 per pagina).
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
    LEFT JOIN  Magazijn  AS M ON M.ProductId = P.Id   -- LEFT JOIN: niet elk product ligt in het magazijn
    WHERE PPA.IsActief = 1
      AND P.IsActief   = 1
      AND A.IsActief   = 1
      AND (p_AllergeenId IS NULL OR PPA.AllergeenId = p_AllergeenId)
    ORDER BY P.Naam ASC, A.Naam ASC
    LIMIT p_Limit OFFSET p_Offset;
END $$

-- Telt de regels van het overzicht (zelfde filter), voor het aantal pagina's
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
END $$

-- Wireframe-03 en 04: de leverancier van een product met zijn adres.
-- LEFT JOIN op Contact, want een leverancier kan geen adres hebben (Stad enz. is dan NULL).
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
    ORDER BY PPL.DatumLevering DESC   -- de leverancier van de laatste levering
    LIMIT 1;
END $$

DELIMITER ;
