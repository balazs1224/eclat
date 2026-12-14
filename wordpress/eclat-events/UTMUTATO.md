# Éclat Events: útmutató

Ez egy kis WordPress-bővítmény az eclatwinetour.com oldalhoz. Létrehoz egy „Események” menüt a WordPress adminban. Az ott felvett események egy közös oldalon jelennek meg, ugyanabban a stílusban, mint a „My Services” oldal sorai:
- Parisienne kézírásos címek;
- türkiz, nagybetűs dátumsor;
- arany, lekerekített gombok;
- a képek felváltva menta, illetve arany eltolt blokkon ülnek.

- **Közelgő események:** képpel, dátummal, időponttal, helyszínnel, rövid leírással, „Részletek” és „Jelentkezés” gombbal.
- **Eseményoldal:** minden eseménynek saját oldala van a részletes leírással, a belépővel és a jelentkezési gombbal.
- **Archiválás:** a lezajlott események a dátumuk alapján maguktól átkerülnek a „Korábbi események” közé. Ehhez nem kell semmit csinálni.
- **Keresők:** az eseményoldalak a Google számára is olvasható eseményadatokat kapnak (schema.org/Event).

---

## 1. Telepítés (egyszer)

1. WordPress admin → **Bővítmények → Új bővítmény → Bővítmény feltöltése** → válaszd ki az `eclat-events.zip` fájlt → **Telepítés most** → **Bekapcsolás**.
2. Bal oldalt megjelenik az **Események** menü.
3. **Események → Beállítások** → *Az eseményoldal nyelve*. Hagyd **Automatikus** beállításon. Az oldal a Polylang bővítménnyel háromnyelvű (EN/HU/FR), így a magyar oldalon magyarul jelennek meg a dátumok és a gombok („2027. január 5., kedd”, „Jelentkezés”), az angolon angolul. A francia oldalon franciául („mardi 5 janvier 2027”, „Inscription”). Ha mindenhol ugyanazt a nyelvet szeretnéd, válaszd ki itt. Az esemény saját oldala is a látogató nyelvén jelenik meg, ha a listából érkezik.

## 2. Az „Events” oldal és a menüpont (egyszer)

1. **Oldalak → Új oldal**. Cím: *Events* (a magyar változat: *Események*). Webcím: `events`, illetve `esemenyek`. Ebből tudja a bővítmény, hova vezessen a „Vissza az eseményekhez” link.
2. Az oldal tartalma **egyetlen sor** (sima szerkesztőben, Divi Builder nélkül):

   ```
   [eclat_events title="Upcoming Events" subtitle="Champagne tastings & events"]
   ```

   A magyar oldalon például: `[eclat_events title="Közelgő események" subtitle="Champagne-kóstolók és rendezvények"]`.

   A bővítmény ekkor maga rendezi el az oldalt, mint a *My Services* oldalt: teljes szélességű fejlécképet tesz a tetejére, rá a `title` szövegét fehér, kézírásos betűkkel, alá a `subtitle`-t türkiz, nagybetűs alcímként. Az üres oldalsávot és a Divi sima oldalcímét elrejti.
   - **Fejléckép:** alapból a napfényes szőlőhegyi terasz pezsgőspoharakkal. Másikat úgy választhatsz, hogy az oldalnak **kiemelt képet** adsz (fekvő, széles kép, pl. 1920×600 px).
   - Ha nem akarod megjeleníteni a korábbi eseményeket, add hozzá ezt: `past="no"`. Ha többet szeretnél mutatni belőlük (alapból 6): `past_limit="12"`.
   - Ha az oldalt mégis Divi Builderrel építed, a bővítmény nem nyúl az elrendezéshez. Ilyenkor tedd a sort egy **Szöveg** modulba, a fejlécet pedig a Divi adja.
3. **Megjelenés → Menük** → add hozzá az oldalt a főmenühöz, például a *Contact* elé, és a magyar menüben a *Kapcsolat* elé → **Menü mentése**.

**Polylang (többnyelvűség):** alapból minden esemény minden nyelvű eseményoldalon megjelenik. Ez a legegyszerűbb, mert elég egyszer felvenni őket. Ha nyelvenként külön eseményeket szeretnél: **Nyelvek → Beállítások → Egyedi bejegyzéstípusok** → pipáld be az **Események** típust. Ettől kezdve minden eseménynek nyelvet kell adni, és mindegyik csak a saját nyelvű oldalon jelenik meg.

## 3. Új esemény felvétele (minden alkalommal)

**Események → Új esemény**

| Mező | Mit írj bele |
|---|---|
| Cím | Az esemény neve |
| Fő szövegmező | A részletes leírás (ez jelenik meg az esemény saját oldalán) |
| **Esemény adatai** doboz | Dátum (kötelező), Kezdés, Vége, Helyszín neve, Cím, Belépő, Jelentkezési link, Gomb felirata |
| Kivonat (jobb oldali panel) | 1–2 mondatos rövid leírás a listához. Ha üresen hagyod, a részletes leírás eleje jelenik meg. |
| Kiemelt kép (jobb oldali panel) | Az esemény képe. A bővítmény nem vágja meg, így a plakátok felirata is megmarad. Egységes látványhoz fekvő, 16:9 arányú kép javasolt (pl. 1600×900 px), ilyenek a Facebook-eseményborítók is. |

Végül: **Közzététel**.

- **Archiválás:** automatikus. Az esemény napja után a „Korábbi események” közé kerül, a jelentkezés gomb eltűnik, és az eseményoldalon megjelenik: „Ez az esemény már lezajlott.”
- **Esemény teljes elrejtése:** állítsd vázlatra (vagy tedd a lomtárba).
- **Áttekintés:** az **Események** listában látszik minden esemény dátuma, helyszíne és státusza (Közelgő vagy Lezajlott).

## 4. Az első két esemény adatai

**Gyors út: import.** Az `eclat-esemenyek-import.xml` fájl mindkét eseményt tartalmazza. **Eszközök → Importálás → WordPress** (első alkalommal: *Telepítés most*, majd *Importőr futtatása*) → válaszd ki a fájlt → *Fájl feltöltése és importálás* → a szerzőnél válaszd ki a saját felhasználódat → pipáld be: **Csatolmányok letöltése és importálása** → *Küldés*.
- A *Szivarest* azonnal megjelenik, a borítóképpel együtt.
- A *Champagne-kóstoló* **vázlatként** érkezik. Töltsd ki a Facebook-esemény adataival (dátum, helyszín, leírás, kép), majd *Közzététel*.
- Egyszer importáld. Ha kétszer futtatod, az események nem duplázódnak, de felesleges adatsorok keletkezhetnek.

Kézzel felvéve az adatok:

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

- **Eseményoldal:** a bővítmény a Divi bejegyzés-információit (közzététel dátuma, szerző) automatikusan elrejti, mert az nem az esemény dátuma. Az esemény címe kézírásos, a kiemelt kép arany eltolt blokkot kap, mint a főoldalon.
- **Színek:** az oldal saját színei (arany #E2AB2D, türkiz #71AAAD, menta, krém) az `assets/eclat-events.css` fájl elején, egy helyen állíthatók. Ha a Divi Egyéni CSS-be teszel felülírást, az is működik.
- **Mobil:** mobilon a kép kerül felülre, alá a dátum, a cím és a gombok.
