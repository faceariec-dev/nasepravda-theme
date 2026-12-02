# Naše pravda – demoverze nového webu

Statická demoverze redesignu webu Naše pravda. Jen HTML, CSS, JavaScript a obrázky, bez WordPressu a bez serveru. Do WordPressu se web převede později.

## Jak demoverzi otevřít

- **Online (GitHub Pages):** https://faceariec-dev.github.io/nasepravda-theme/
  Pages je potřeba jednou zapnout v *Settings → Pages*: zdroj „Deploy from a branch“, větev `main`, složka `/docs`.
- **Na počítači:** stáhněte repozitář (*Code → Download ZIP*), rozbalte ho a otevřete `docs/index.html` v prohlížeči. Všechny cesty jsou relativní, takže vše funguje i bez internetu.

## Co v demoverzi je

| Stránka | Soubor |
|---|---|
| Titulní strana | `docs/index.html` |
| Rubriky (Aktuálně s podrubrikami, Komentáře, Rozhovory, Kultura a historie, Na levou míru, Cestujete s námi, Videa) | `docs/rubrika-*.html` |
| Články (31) | `docs/clanek-*.html` |
| Archiv tištěných čísel a detail čísla | `docs/cisla.html`, `docs/cislo-*.html` |
| Hledání (funguje přímo v prohlížeči) | `docs/hledani.html` |
| Stránka 404 | `docs/404.html` |
| Předplatné, E-shop, Podpořte nás, O nás, Ochrana osobních údajů, O demoverzi | `docs/*.html` |

Sdílené soubory jsou v `docs/assets/`: styly (`css/`), skripty (`js/`), písma Archivo a Newsreader (`fonts/`, licence SIL OFL) a ukázkové fotografie a obálky (`img/`).

Web se přizpůsobí mobilu i počítači a má tmavý režim podle nastavení zařízení.

## Co je jen ukázka

Titulky článků odpovídají současnému webu. Texty článků, data a ceny jsou ukázkové. Fotografie jsou ilustrační z Wikimedia Commons (viz `docs/zdroje-fotografii.html`), když se nenačtou, ukáže se záložní grafika. Videa, e-shop, platby a komentáře čtenářů budou fungovat až na ostrém webu ve WordPressu.
