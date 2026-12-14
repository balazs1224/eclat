# Éclat Events: útmutató

Ez egy kis WordPress-bővítmény az eclatwinetour.com oldalhoz. Létrehoz egy „Események” menüt a WordPress adminban. Az ott felvett események egy közös oldalon jelennek meg, az oldal arculatában: Parisienne kézírásos betűk, mélyzöld és arany színek, a képek mögött eltolt arany blokk.

- **Közelgő események:** képpel, dátummal, időponttal, helyszínnel, rövid leírással, „Részletek” és „Jelentkezés” gombbal.
- **Eseményoldal:** minden eseménynek saját oldala van a részletes leírással, a belépővel és a jelentkezési gombbal.
- **Archiválás:** a lezajlott események a dátumuk alapján maguktól átkerülnek a „Korábbi események” közé. Ehhez nem kell semmit csinálni.
- **Keresők:** az eseményoldalak a Google számára is olvasható eseményadatokat kapnak (schema.org/Event).

---

## 1. Telepítés (egyszer)

1. WordPress admin → **Bővítmények → Új bővítmény → Bővítmény feltöltése** → válaszd ki az `eclat-events.zip` fájlt → **Telepítés most** → **Bekapcsolás**.
2. Bal oldalt megjelenik az **Események** menü.
3. **Események → Beállítások** → *Az eseményoldal nyelve*. Az oldal angol nyelvű, az események viszont magyarok. Ha az eseményoldalt magyarul szeretnéd, válaszd a **Magyar** lehetőséget. Ilyenkor a dátumok („2027. január 5.”) és a gombok („Részletek”, „Jelentkezés”) is magyarul jelennek meg.

## 2. Az „Events” oldal és a menüpont (egyszer)

1. **Oldalak → Új oldal**. Cím: például *Events* vagy *Upcoming Events*. Webcím: `events` vagy `esemenyek`. Ebből tudja a bővítmény, hova vezessen a „Vissza az eseményekhez” link.
2. Divi Builderben: adj az oldalhoz egy **Szöveg** (vagy **Kód**) modult, és írd bele ezt az egy sort:

   ```
   [eclat_events]
   ```

   Ha nem akarod megjeleníteni a korábbi eseményeket: `[eclat_events past="no"]`. Ha többet szeretnél mutatni belőlük (alapból 6): `[eclat_events past_limit="12"]`.
3. **Megjelenés → Menük** → add hozzá az oldalt a főmenühöz, például a *Contact* elé → **Menü mentése**.

## 3. Új esemény felvétele (minden alkalommal)

**Események → Új esemény**

| Mező | Mit írj bele |
|---|---|
| Cím | Az esemény neve |
| Fő szövegmező | A részletes leírás (ez jelenik meg az esemény saját oldalán) |
| **Esemény adatai** doboz | Dátum (kötelező), Kezdés, Vége, Helyszín neve, Cím, Belépő, Jelentkezési link, Gomb felirata |
| Kivonat (jobb oldali panel) | 1–2 mondatos rövid leírás a listához. Ha üresen hagyod, a részletes leírás eleje jelenik meg. |
| Kiemelt kép (jobb oldali panel) | Az esemény képe. **Fekvő, 16:9 arányú** kép mutat a legjobban (pl. 1600×900 px), ilyenek a Facebook-eseményborítók is. |

Végül: **Közzététel**.

- **Archiválás:** automatikus. Az esemény napja után a „Korábbi események” közé kerül, a jelentkezés gomb eltűnik, és az eseményoldalon megjelenik: „Ez az esemény már lezajlott.”
- **Esemény teljes elrejtése:** állítsd vázlatra (vagy tedd a lomtárba).
- **Áttekintés:** az **Események** listában látszik minden esemény dátuma, helyszíne és státusza (Közelgő vagy Lezajlott).

## 4. Az első két esemény adatai

### Szivarest – Évindító Champagne-kóstoló

Forrás: a Millennium Szivarklub eseményoldala. A klub oldalán a hivatalos cím „XXXV. Évindító Champagne-kóstoló szivarest”, a fenti cím a te megfogalmazásod. Válaszd azt, amelyik jobban tetszik.

- **Dátum:** 2027-01-05 · **Kezdés:** 19:00 (érkezés 18:30)
- **Helyszín neve:** La Fumée Buda (Buda Tobacco & Cigar Shop)
- **Cím:** 1113 Budapest, Villányi út 74.
- **Belépő:** 15.000 Ft/fő
- **Jelentkezési link:** https://millenniumszivarklub.hu/esemenyek/szivarest-evindito-champagne-kostolo/
- **Kivonat:** Évindító champagne-kóstoló szivarest a Millennium Szivarklubban: négy Champagne két kisebb termelői háztól, a Champagne-régió déli részéről.
- **Részletes leírás (javaslat, a klub oldalán szereplő adatokból):**

  > A Millennium Szivarklub XXXV. évindító estjén négy Champagne-t kóstolunk két kisebb termelői (grower) háztól, a Paul-Marie Bertrand és a Patrice Huart pincészetből – mindkettő a Champagne-régió déli részéről. Szó lesz a régió sajátosságairól, a két pincészetről, a szőlőfajták szerepéről, a házasításokról és az egyes tételek karakteréről.
  >
  > **A kóstolósor**
  > 1. Paul-Marie Bertrand – Champagne Brut
  > 2. Paul-Marie Bertrand – Cuvée 154 Émotions 2018
  > 3. Patrice Huart – Grande Réserve
  > 4. Patrice Huart – Rosé
  >
  > Érkezés 18:30, kezdés 19:00. A belépő tartalmazza a négy kóstolt Champagne-t, mellé ajándékba egy kóstolható, különleges szivar jár.

- **Kép:** a klub borítóképét (a plakátot a fotóddal) a klubtól kérd el, vagy használd a saját fotódat.

### Champagne-kóstoló

Forrás: Facebook-esemény (https://facebook.com/events/s/champagne-kostolo/1171213315397475/). A Facebook bejelentkezés nélkül nem mutatja meg az esemény adatait, ezért ezeket nem tudtam kiolvasni. Kérlek, másold át őket a Facebook-eseményből:

- **Dátum / Kezdés / Vége:** [PLACEHOLDER: a Facebook-eseményből]
- **Helyszín neve / Cím:** [PLACEHOLDER: a Facebook-eseményből]
- **Belépő:** [PLACEHOLDER: ha van]
- **Jelentkezési link:** https://facebook.com/events/s/champagne-kostolo/1171213315397475/
- **Kivonat és részletes leírás:** [PLACEHOLDER: a Facebook-esemény leírása]
- **Kép:** a Facebook-esemény borítóképe

## 5. Apróságok

- **Bejegyzésadatok a Divi eseményoldalon:** ha a Divi a cím alatt a közzététel dátumát vagy a szerzőt is kiírja („by … | Dec 14, 2026”), az megtévesztő, mert nem az esemény dátuma. Kikapcsolása: **Divi → Témabeállítások → Elrendezés → Egyedi bejegyzés elrendezése → bejegyzés-információk** (szerző, dátum, kategóriák, megjegyzések kikapcsolása).
- **Színek:** a színek az `assets/eclat-events.css` fájl elején, egy helyen állíthatók. Ha a Divi Egyéni CSS-be teszel felülírást, az is működik.
- **Mobil:** mobilon a kép kerül felülre, alá a dátum, a cím és a gombok.
