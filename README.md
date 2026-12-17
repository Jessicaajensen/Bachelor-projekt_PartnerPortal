# Partner upload-prototype

Prototype af en redesignet produktdata-upload til en partnerportal, lavet til mit bachelorprojekt på PBA Webudvikling, Erhvervsakademi Aarhus.

Prototypen undersøger, om en tydeligere upload med validering får leverandører til at levere komplette og korrekte produktdata første gang.

Al data i dette repo er fiktiv, og prototypen har ingen forbindelse til Diturs systemer.

Udviklet af: Jessica Ann Jensen

## Hvad kan prototypen?

Leverandøren logger ind, uploader en CSV-fil med produktdata og får straks at vide, hvilke rækker der har fejl. Fejlene står i selve feltet sammen med en forklaring og et forslag til rettelse. Leverandøren retter direkte i tabellen, gemmer rettelserne og sender filen. Knappen "Send til Ditur" vises først, når alle fejl er rettet. Afsendelsen er ikke rigtig: den markerer kun uploaden som sendt og sender ikke data videre.

Hver leverandør kan kun se sine egne uploads og produkter. Åbner man en anden leverandørs upload eller produkt, får man "siden findes ikke" (404) og ikke "ingen adgang".

Valideringsreglerne (krævede felter, EAN på 13 cifre, ingen dubletter, pris som tal over 0 med højst to decimaler) ligger i `app/Services/RowValidator.php`.

## Sådan kører du prototypen lokalt

Krav: Git, PHP 8.3 eller nyere (jeg har brugt 8.5), Composer og Node.js.

1. `git clone https://github.com/Jessicaajensen/Bachelor-projekt_PartnerPortal`
2. `cd Bachelor-projekt_PartnerPortal`
3. `composer install`
4. Opret `.env` ud fra eksemplet. På Windows: `copy .env.example .env`. På Mac og Linux: `cp .env.example .env`
5. `php artisan key:generate`
6. `npm install`
7. `php artisan migrate --seed` (svar ja, hvis den spørger, om databasefilen skal oprettes). `--seed` lægger de fiktive leverandører, brugere og produkter ind. Uden den kan du ikke logge ind.
8. `composer run dev`
9. Åbn http://127.0.0.1:8000 i browseren (localhost kan være langsom på Windows)

Stop appen med Ctrl+C. Vil du starte forfra med frisk data, kan du køre `php artisan migrate:fresh --seed`.

## Log ind

Alle brugere har adgangskoden `password`. Der er to fiktive leverandører med hver to brugere:

| Leverandør | Bruger | E-mail |
|------------|--------|--------|
| Nordlys Ure | Anna Nordlys | anna@nordlys.test |
| Nordlys Ure | Mads Nordlys | mads@nordlys.test |
| Fjordhaven Time | Sofie Fjordhaven | sofie@fjordhaven.test |
| Fjordhaven Time | Lars Fjordhaven | lars@fjordhaven.test |

Vil du se, at leverandørernes data er adskilt, kan du uploade en fil som Anna, logge ud, logge ind som Sofie og se, at uploaden ikke findes under "Mine uploads".

## Prøv uploaden

1. Log ind, og vælg "Upload fil" i menuen.
2. Vælg filen `tests/Fixtures/excel-blandet.csv` og tryk på Upload. Filen har seks rækker, hvoraf fire har en fejl: manglende brand, for kort EAN, en SKU med fejl og en pris med fejl.
3. Rækkerne med fejl er røde. Ret værdierne direkte i tabellen, og tryk på "Gem rettelser". Fanerne Alle, Fejl, Advarsler og Klar viser kun de rækker, du vil se.
4. Når alle rækker er klar, vises "Send til Ditur". Tryk på den for at afslutte forløbet.
5. Under "Mine uploads" kan du se tidligere uploads.

Filen skal være CSV (komma eller semikolon som skilletegn) og højst 5 MB. De krævede kolonner er `sku`, `name`, `brand`, `ean` og `recommended_price`. Priser må have både komma og punktum som decimaltegn.

## Tests

Kør alle automatiske tests med `composer test` (eller `php artisan test`). De dækker:

- valideringsreglerne (`tests/Unit/RowValidatorTest.php`)
- at eksempelfilen giver præcis de forventede fejl (`tests/Unit/EksempelfilTest.php`)
- at en leverandør kun kan se sine egne uploads og produkter (`tests/Feature/UploadIsolationTest.php` og `ProductIsolationTest.php`)
- afsendelsen af en upload (`tests/Feature/UploadSendTest.php`)

## Mapper

- `app/Http/Controllers`: login, produkter og uploads
- `app/Services`: læsning af CSV-filer og validering af rækker
- `database/migrations`: databasens tabeller
- `database/seeders`: fiktive leverandører, brugere og produkter
- `resources`: siderne og stylingen
- `routes/web.php`: adresserne i prototypen
- `tests`: automatiske tests og eksempelfilen

## Versioner

Testpersonerne brugte `prototype-v1`. Den nuværende og afleverede version er `prototype-v3`, som har ny styling, hovedmenu og en trinindikator. Versionerne er markeret med tags i Git.

## Begrænsninger

Det er en prototype og ikke et produkt i drift. Den tager kun imod CSV, forhåndsvisningen viser højst de første 100 rækker ad gangen, rettelser kan kun laves under fanen Fejl, afsendelsen er ikke koblet til Diturs PIM-system, databasen er SQLite, og tilgængeligheden har kendte mangler, som er beskrevet i rapporten (kapitel 8 og bilag E). Valideringsreglerne ligger i prototypen, men hører til i PIM.

## Arbejdsregler

- Jeg arbejder alene og bruger kun branchen main. Versionerne er mærket med tags (prototype-v1, -v2 og -v3).
- Små commits med korte beskrivelser. Der lægges aldrig rigtige data eller .env i nogen commit.
