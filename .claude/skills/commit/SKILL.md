---
name: commit
description: Vytvoří git commit(y) v konvenci tohoto repa – `[TYP][Vrstva][Oblast]: Popis`. Použij, když uživatel chce commitnout změny ("commitni", "udělej commit", "commit", "/commit"), nebo rozdělit rozpracované změny do commitů.
---

# Commity v CVPage

Commituj jen na výslovný pokyn uživatele.

**Push vždy až po schválení commitů uživatelem.** I když uživatel napíše „commitni a pushni“:
1. Nejdřív jen commitni.
2. Ukaž mu, co se bude pushovat: `git log --stat origin/<větev>..HEAD` (zprávy + soubory každého commitu).
3. Zeptej se, jestli commity schvaluje a můžeš pushnout – a počkej na odpověď.
4. Pushni až po výslovném souhlasu („ano“, „pushni“, „ok“). Když chce něco změnit (zprávu, rozdělení, soubory), uprav commity (`git commit --amend`, `git reset --soft`) – jde to bez rizika, protože ještě nejsou pushnuté – a znovu je ukaž ke schválení.

Schválení platí jen pro ty konkrétní commity, které viděl; po každé další změně se ptej znovu.

## Formát zprávy

```
[TYP][Vrstva][Oblast]: Popis
```

- **TYP** (povinný) – co commit dělá, víc typů spoj `+`:
  - `FEAT` – nová funkce / nový obsah
  - `FIX` – oprava chyby
  - `REFACTOR` – přepis bez změny chování
  - `CHORE` – drobné úpravy, konfigurace, závislosti, skrytí/úprava textu, úklid
  - (`INIT` jen pro úplně první setup)
  - Pořadí při kombinaci: `FEAT+REFACTOR`, `FIX+FEAT`, `CHORE+FEAT`.
- **Vrstva** (volitelná, ale skoro vždy) – které části kódu se mění, víc vrstev spoj `+`.
  Používané názvy: `Templates`, `Styles`, `Assets`, `Admin`, `Controller`, `Service`, `Entity`, `Repository`,
  `Form`, `Enum`, `Migrations`, `Twig`, `Fixtures`, `Composer`, `Config`, `Security`.
  Pozor na překlepy (v historii je jednou `Tempaltes` – správně `Templates`).
- **Oblast** (volitelná) – které funkce / stránky / entity se to týká, víc spoj `+`:
  např. `Home`, `Project`, `Experience`, `Profile`, `Skill`, `Footer`, `Login`.
  Vynech, když změna prostupuje celou aplikací (např. `[FEAT][Templates+Controller+Entity+Service]: Add slug logic`).
- **Popis** – anglicky, rozkazovací způsob, velké první písmeno, bez tečky na konci, krátký
  (`Add slug logic`, `Hide job offer heading`, `Update security config`).
  Nikdy nenechávej zprávu bez popisu (v historii se to stalo – `[FEAT][Templates]` – nedělej to).

Příklady z historie repa:

```
[CHORE][Templates][Footer]: Hide job offer heading
[CHORE][Templates+Styles][Home]: Hide open-to-opportunities status in hero
[FEAT][Form][Experience+Project]: Add new inputs
[CHORE][Composer]: Add slug library
[FEAT+REFACTOR][Admin+Templates+Assets]: Update admin UI, forms and migrations
```

## Tělo zprávy

- U malého commitu žádné tělo.
- U většího commitu přes víc vrstev přidej odrážkový seznam (`- ` + anglicky, rozkazovací způsob), jedna odrážka = jedna logická část:

```
[FEAT+REFACTOR][Admin+Templates+Assets]: Update admin UI, forms and migrations

- Restyle admin and public templates, assets (JS/CSS)
- Update admin controllers, entities and form types
- Add database migrations
```

- Na konec přidej `Co-Authored-By` řádek podle aktuálních instrukcí harnessu (prázdný řádek před ním).

## Jak rozdělit změny

Uživatel preferuje víc menších commitů po logických celcích před jedním velkým:

1. Projdi `git status` a `git diff` (i nesledované soubory) a změny seskup podle funkce.
2. Závislosti (`composer.json` + `composer.lock`, `importmap.php`) jdou do samostatného `[CHORE][Composer]` commitu **před** funkcí, která je používá.
3. Migrace patří do stejného commitu jako změna entity, kvůli které vznikla.
4. Nesouvisející drobnosti (skrytý nadpis, úprava CSS) commituj zvlášť.
5. Stage-uj konkrétní soubory (`git add <soubory>`), ne `git add -A` / `git add .`.
6. Navrhni uživateli rozdělení a zprávy (seznam commit → soubory) a po odsouhlasení commituj postupně. Když je změna jednoznačně jeden celek, rovnou commitni.

## Co necommitovat

- `.idea/`, `.env.local`, `public/images/`, `var/`, `vendor/` – lokální / generované (většina je v `.gitignore`, `.idea/` ne – nikdy ji nestage-uj).
- `config/reference.php` – generuje ho Symfony při `cache:clear`. Pokud je změněný, nepřibaluj ho k funkčnímu commitu; zeptej se, nebo ho dej zvlášť jako `[CHORE][Config]: Regenerate config reference`.
- Soubory, které vypadají jako tajemství (`.env.*.local`, klíče).

## Po commitu

Ukaž `git log --oneline -n <počet nových commitů>` a krátce shrň, co šlo do kterého commitu a co zůstalo necommitnuté.
Pokud uživatel chce push, pokračuj schvalovacím krokem výše – nepushuj bez jeho souhlasu.
