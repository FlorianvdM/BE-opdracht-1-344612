# Database Specificatie Tabel - Magazijn Jamin

**Opdracht:** BE-opdracht 04 (User Stories en Testen) – bijgewerkt na opdracht 03 en 04  
**Auteur:** MeulenF  
**Klas:** IO-SD-2509AB  
**Database:** `Jamin`  

---

## 1. Stamtabellen

### 1.1 Tabel: `Product`
Beschrijving: Bevat de basisgegevens van alle snoepgoedproducten.

| Veldnaam | Datatype | Lengte / Precisie | Nullable | Sleutel | Standaardwaarde | Beschrijving |
|---|---|---|---|---|---|---|
| `Id` | INT UNSIGNED | 10 | Nee | PK (Auto Increment) | - | Unieke identifier van het product |
| `Naam` | VARCHAR | 100 | Nee | - | - | Naam van het snoepgoedproduct |
| `Barcode` | VARCHAR | 20 | Nee | - | - | Unieke streepjescode (EAN) |
| `IsActief` | BIT | 1 | Nee | - | 1 | Geeft aan of het product nog wordt gemaakt (0 = niet meer) |
| `Opmerking` | VARCHAR | 250 | Ja | - | NULL | Optionele opmerkingen |
| `DatumAangemaakt` | DATETIME | 6 | Nee | - | CURRENT_TIMESTAMP(6) | Tijdstip van creatie record |
| `DatumGewijzigd` | DATETIME | 6 | Nee | - | CURRENT_TIMESTAMP(6) | Tijdstip van laatste wijziging |

---

### 1.2 Tabel: `Leverancier`
Beschrijving: Bevat de contact- en identificatiegegevens van leveranciers.

| Veldnaam | Datatype | Lengte / Precisie | Nullable | Sleutel | Standaardwaarde | Beschrijving |
|---|---|---|---|---|---|---|
| `Id` | INT UNSIGNED | 10 | Nee | PK (Auto Increment) | - | Unieke identifier van de leverancier |
| `Naam` | VARCHAR | 100 | Nee | - | - | Naam van het leveranciersbedrijf |
| `ContactPersoon` | VARCHAR | 100 | Nee | - | - | Naam van de vaste contactpersoon |
| `LeverancierNummer` | VARCHAR | 20 | Nee | - | - | Uniek nummer van de leverancier (bijv. L1029384719) |
| `Mobiel` | VARCHAR | 20 | Nee | UNIQUE | - | Mobiel telefoonnummer contactpersoon (twee leveranciers mogen niet hetzelfde nummer hebben) |
| `ContactId` | INT UNSIGNED | 10 | Ja | FK naar `Contact(Id)` | NULL | Adres van de leverancier. NULL = er is geen adres bekend (bijv. Hom Ken Food) |
| `IsActief` | BIT | 1 | Nee | - | 1 | Geeft aan of record actief is |
| `Opmerking` | VARCHAR | 250 | Ja | - | NULL | Optionele opmerkingen |
| `DatumAangemaakt` | DATETIME | 6 | Nee | - | CURRENT_TIMESTAMP(6) | Tijdstip van creatie record |
| `DatumGewijzigd` | DATETIME | 6 | Nee | - | CURRENT_TIMESTAMP(6) | Tijdstip van laatste wijziging |

**Constraints:**
- `UQ_Leverancier_Mobiel`: het veld `Mobiel` moet uniek zijn.
- `FK_Leverancier_ContactId`: `ContactId` verwijst naar `Contact(Id)` met `ON DELETE CASCADE ON UPDATE CASCADE`.

---

### 1.3 Tabel: `Contact`
Beschrijving: Bevat de adresgegevens van een leverancier (nieuw in opdracht 03).

| Veldnaam | Datatype | Lengte / Precisie | Nullable | Sleutel | Standaardwaarde | Beschrijving |
|---|---|---|---|---|---|---|
| `Id` | INT UNSIGNED | 10 | Nee | PK (Auto Increment) | - | Unieke identifier van het contact |
| `Straat` | VARCHAR | 100 | Nee | - | - | Straatnaam |
| `Huisnummer` | VARCHAR | 10 | Nee | - | - | Huisnummer (tekst, zodat bijv. 12a ook kan) |
| `Postcode` | VARCHAR | 7 | Nee | - | - | Postcode |
| `Stad` | VARCHAR | 100 | Nee | - | - | Plaatsnaam |
| `IsActief` | BIT | 1 | Nee | - | 1 | Geeft aan of record actief is |
| `Opmerking` | VARCHAR | 250 | Ja | - | NULL | Optionele opmerkingen |
| `DatumAangemaakt` | DATETIME | 6 | Nee | - | CURRENT_TIMESTAMP(6) | Tijdstip van creatie record |
| `DatumGewijzigd` | DATETIME | 6 | Nee | - | CURRENT_TIMESTAMP(6) | Tijdstip van laatste wijziging |

---

### 1.4 Tabel: `Allergeen`
Beschrijving: Bevat de lijst met bekende allergenen die in snoepgoed kunnen voorkomen.

| Veldnaam | Datatype | Lengte / Precisie | Nullable | Sleutel | Standaardwaarde | Beschrijving |
|---|---|---|---|---|---|---|
| `Id` | INT UNSIGNED | 10 | Nee | PK (Auto Increment) | - | Unieke identifier van het allergeen |
| `Naam` | VARCHAR | 100 | Nee | - | - | Naam van het allergeen (bijv. Gluten, Soja) |
| `Omschrijving` | VARCHAR | 255 | Nee | - | - | Beschrijving van het allergeen |
| `IsActief` | BIT | 1 | Nee | - | 1 | Geeft aan of record actief is |
| `Opmerking` | VARCHAR | 250 | Ja | - | NULL | Optionele opmerkingen |
| `DatumAangemaakt` | DATETIME | 6 | Nee | - | CURRENT_TIMESTAMP(6) | Tijdstip van creatie record |
| `DatumGewijzigd` | DATETIME | 6 | Nee | - | CURRENT_TIMESTAMP(6) | Tijdstip van laatste wijziging |

---

## 2. Koppeltabellen en Afhankelijke Tabellen

### 2.1 Tabel: `Magazijn`
Beschrijving: Bevat de actuele voorraad en verpakkingseenheid van producten in het magazijn.

| Veldnaam | Datatype | Lengte / Precisie | Nullable | Sleutel | Standaardwaarde | Beschrijving |
|---|---|---|---|---|---|---|
| `Id` | INT UNSIGNED | 10 | Nee | PK (Auto Increment) | - | Unieke identifier voorraadregel |
| `ProductId` | INT UNSIGNED | 10 | Nee | FK naar `Product(Id)` | - | Referentie naar het gekoppelde product |
| `VerpakkingsEenheid` | DECIMAL | 4,1 | Nee | - | - | Gewicht per verpakkingseenheid in kg |
| `AantalAanwezig` | INT | 10 | Ja | - | NULL | Aantal verpakkingen op voorraad (NULL wordt in de website als 0 getoond) |
| `IsActief` | BIT | 1 | Nee | - | 1 | Geeft aan of record actief is |
| `Opmerking` | VARCHAR | 250 | Ja | - | NULL | Optionele opmerkingen |
| `DatumAangemaakt` | DATETIME | 6 | Nee | - | CURRENT_TIMESTAMP(6) | Tijdstip van creatie record |
| `DatumGewijzigd` | DATETIME | 6 | Nee | - | CURRENT_TIMESTAMP(6) | Tijdstip van laatste wijziging |

**Foreign Keys:**
- `FK_Magazijn_ProductId`: `ProductId` verwijst naar `Product(Id)` met `ON DELETE CASCADE ON UPDATE CASCADE`.

---

### 2.2 Tabel: `ProductPerAllergeen`
Beschrijving: Koppeltabel tussen producten en allergenen (veel-op-veel relatie).

| Veldnaam | Datatype | Lengte / Precisie | Nullable | Sleutel | Standaardwaarde | Beschrijving |
|---|---|---|---|---|---|---|
| `Id` | INT UNSIGNED | 10 | Nee | PK (Auto Increment) | - | Unieke identifier koppelregel |
| `ProductId` | INT UNSIGNED | 10 | Nee | FK naar `Product(Id)` | - | Referentie naar product |
| `AllergeenId` | INT UNSIGNED | 10 | Nee | FK naar `Allergeen(Id)` | - | Referentie naar allergeen |
| `IsActief` | BIT | 1 | Nee | - | 1 | Geeft aan of record actief is |
| `Opmerking` | VARCHAR | 250 | Ja | - | NULL | Optionele opmerkingen |
| `DatumAangemaakt` | DATETIME | 6 | Nee | - | CURRENT_TIMESTAMP(6) | Tijdstip van creatie record |
| `DatumGewijzigd` | DATETIME | 6 | Nee | - | CURRENT_TIMESTAMP(6) | Tijdstip van laatste wijziging |

**Foreign Keys:**
- `FK_ProductPerAllergeen_ProductId`: `ProductId` verwijst naar `Product(Id)` met `ON DELETE CASCADE ON UPDATE CASCADE`.
- `FK_ProductPerAllergeen_AllergeenId`: `AllergeenId` verwijst naar `Allergeen(Id)` met `ON DELETE CASCADE ON UPDATE CASCADE`.

---

### 2.3 Tabel: `ProductPerLeverancier`
Beschrijving: Registreert leveringen van producten door leveranciers inclusief verwachte vervolglevering.

| Veldnaam | Datatype | Lengte / Precisie | Nullable | Sleutel | Standaardwaarde | Beschrijving |
|---|---|---|---|---|---|---|
| `Id` | INT UNSIGNED | 10 | Nee | PK (Auto Increment) | - | Unieke identifier leveringsregel |
| `LeverancierId` | INT UNSIGNED | 10 | Nee | FK naar `Leverancier(Id)` | - | Referentie naar de leverancier |
| `ProductId` | INT UNSIGNED | 10 | Nee | FK naar `Product(Id)` | - | Referentie naar het geleverde product |
| `DatumLevering` | DATE | - | Nee | - | - | Datum van levering |
| `Aantal` | INT | 10 | Nee | - | - | Aantal geleverde eenheden |
| `DatumEerstVolgendeLevering` | DATE | - | Ja | - | NULL | Verwachte datum van eerstvolgende levering |
| `IsActief` | BIT | 1 | Nee | - | 1 | Geeft aan of record actief is |
| `Opmerking` | VARCHAR | 250 | Ja | - | NULL | Optionele opmerkingen |
| `DatumAangemaakt` | DATETIME | 6 | Nee | - | CURRENT_TIMESTAMP(6) | Tijdstip van creatie record |
| `DatumGewijzigd` | DATETIME | 6 | Nee | - | CURRENT_TIMESTAMP(6) | Tijdstip van laatste wijziging |

**Foreign Keys:**
- `FK_ProductPerLeverancier_LeverancierId`: `LeverancierId` verwijst naar `Leverancier(Id)` met `ON DELETE CASCADE ON UPDATE CASCADE`.
- `FK_ProductPerLeverancier_ProductId`: `ProductId` verwijst naar `Product(Id)` met `ON DELETE CASCADE ON UPDATE CASCADE`.

---

## 3. Relaties tussen de tabellen

| Relatie | Soort | Uitleg |
|---|---|---|
| `Product` en `Magazijn` | 1 op 0 of 1 | Een product heeft geen of één voorraadregel in het magazijn (Drop ninja's ligt niet in het magazijn) |
| `Product` en `Allergeen` | veel op veel | Via de koppeltabel `ProductPerAllergeen` |
| `Leverancier` en `Contact` | veel op 1 (optioneel) | Een leverancier heeft nul of één adres in `Contact`. Is `ContactId` NULL, dan is er geen adres bekend |
| `Product` en `Leverancier` | veel op veel | Via de koppeltabel `ProductPerLeverancier`, met per levering een datum en aantal |

---

## 4. Stored procedures

Alle gegevens voor de website worden opgehaald of gewijzigd met stored procedures. Ze worden aangeroepen met PDO vanuit de models. De procedures staan in de migrations van opdracht 1 t/m 4 (`create_stored_procedures_...`) en in de scripts `db/storedprocedures.sql` en `db/storedprocedures_pagination.sql`.

| Procedure | Parameters | Doel | Gebruikte tabellen |
|---|---|---|---|
| `sp_OverzichtLeveranciers` | geen | Alle leveranciers met het aantal verschillende producten, aflopend gesorteerd op dat aantal (User story 1, scenario 01) | `Leverancier`, `ProductPerLeverancier` |
| `sp_GetLeverancier` | `p_LeverancierId` | Haalt de gegevens van één leverancier op | `Leverancier` |
| `sp_GeleverdeProducten` | `p_LeverancierId` | Verschillende producten van een leverancier met aantal in het magazijn en datum van de laatste levering, aflopend gesorteerd op aantal in het magazijn (User story 1, scenario 01 en 02) | `ProductPerLeverancier`, `Product`, `Magazijn` |
| `sp_GetProductVanLeverancier` | `p_LeverancierId`, `p_ProductId` | Haalt leverancier- en productgegevens op voor het formulier "Levering product" | `Leverancier`, `ProductPerLeverancier`, `Product`, `Magazijn` |
| `sp_LeveranciersPaginated` | `p_Limit`, `p_Offset` | Opdracht 03: één pagina met leveranciers (max 4) | `Leverancier` |
| `sp_TelLeveranciers` | geen | Opdracht 03: telt de actieve leveranciers voor de pagination | `Leverancier` |
| `sp_LeverancierDetails` | `p_LeverancierId` | Opdracht 03: één leverancier met adres (LEFT JOIN, dus ook zonder adres) | `Leverancier`, `Contact` |
| `sp_WijzigLeverancier` | `p_LeverancierId` + 8 velden | Opdracht 03: wijzigt leverancier en adres in één transactie | `Leverancier`, `Contact` |
| `sp_GetAllergenen` | geen | Opdracht 04: alle actieve allergenen voor de keuzelijst (A-Z) | `Allergeen` |
| `sp_GetProductenMetAllergenen` | `p_AllergeenId` (NULL = alle), `p_Limit`, `p_Offset` | Opdracht 04: producten met allergenen, gesorteerd op productnaam (A-Z), max 4 per pagina | `ProductPerAllergeen`, `Product`, `Allergeen`, `Magazijn` |
| `sp_TelProductenMetAllergenen` | `p_AllergeenId` | Opdracht 04: telt de regels van het overzicht voor de pagination | `ProductPerAllergeen`, `Product`, `Allergeen` |
| `sp_GetLeverancierVanProduct` | `p_ProductId` | Opdracht 04: leverancier van een product met adres (LEFT JOIN op `Contact`) | `ProductPerLeverancier`, `Product`, `Leverancier`, `Contact` |
| `sp_MagazijnPaginated` | `p_Limit`, `p_Offset` | Opdracht 04 (pagination): één pagina van Overzicht Magazijn Jamin, gesorteerd op barcode (max 4) | `Product`, `Magazijn` |
| `sp_TelMagazijn` | geen | Opdracht 04 (pagination): telt de actieve producten | `Product` |
| `sp_OverzichtLeveranciersPaginated` | `p_Limit`, `p_Offset` | Opdracht 04 (pagination): één pagina van Overzicht leveranciers met het aantal verschillende producten (max 4) | `Leverancier`, `ProductPerLeverancier` |
| `sp_GeleverdeProductenPaginated` | `p_LeverancierId`, `p_Limit`, `p_Offset` | Opdracht 04 (pagination): één pagina met geleverde producten van een leverancier (max 4) | `ProductPerLeverancier`, `Product`, `Magazijn` |
| `sp_TelGeleverdeProducten` | `p_LeverancierId` | Opdracht 04 (pagination): telt de verschillende producten van een leverancier | `ProductPerLeverancier` |
| `sp_NieuweLevering` | `p_LeverancierId`, `p_ProductId`, `p_Aantal`, `p_DatumEerstVolgendeLevering` | Controleert of het product actief is. Zo ja: slaat de levering op en verhoogt de voorraad in één transactie (User story 2, scenario 01). Zo nee: slaat niets op en geeft `Gelukt = 0` terug (User story 2, scenario 02) | `Product`, `ProductPerLeverancier`, `Magazijn` |

---

## 5. Wijzigingen per opdracht

**Opdracht 02**
- Het veld `Opmerking` is van `VARCHAR(250)` naar `VARCHAR(255)` gewijzigd, zoals de opdracht vraagt.
- Er is een zesde leverancier toegevoegd: **Quality Street** (nog geen leveringen, nodig voor user story 1, scenario 02).
- Het product **Winegums** staat op `IsActief = 0` (nodig voor user story 2, scenario 02).
- De leverdata in `ProductPerLeverancier` staan in november 2024, zoals in de opdracht.
- Alle tabellen gebruiken de opslagmethode InnoDB, zodat de Foreign Keys werken.

**Opdracht 03**
- Nieuwe tabel `Contact` met de adressen van de leveranciers.
- `Leverancier` heeft een `ContactId` (FK) en `Mobiel` is uniek.

**Opdracht 04**
- Product 14 **Drop ninja's** toegevoegd, met het allergeen Soja (`ProductPerAllergeen` rij 13).
- Leverancier 7 **Hom Ken Food** toegevoegd zonder adres, dus `ContactId` mag nu NULL zijn.
- `ProductPerLeverancier` rij 18: Hom Ken Food levert Drop ninja's.
- In de stored procedures wordt `IsActief` gebruikt: alleen actieve producten, allergenen en koppelingen komen in het overzicht.
- Pagination (max 4 per pagina) toegevoegd aan Overzicht Magazijn Jamin, Overzicht leveranciers en Geleverde producten, met 5 nieuwe stored procedures.
- Opmerking is weer `VARCHAR(250)` in alle tabellen, zoals opdracht 4 vraagt.
- De leverdata in `ProductPerLeverancier` staan nu in april 2023, net als in de testdata van opdracht 4.
