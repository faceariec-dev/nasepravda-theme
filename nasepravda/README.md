# Šablona Naše pravda

Vlastní šablona pro WordPress. Bez page builderu, bez jQuery a bez povinných pluginů.

## Co šablona umí

- **Titulní strana** se skládá sama: titulní zpráva (poslední připnutý článek, jinak nejnovější), karta nového čísla, pás „Nejnovější“, Aktuálně, banner daru, Komentáře, Tištěné vydání, Rozhovory, Videa, upoutávka e-shopu, Kultura a historie s „Nejčtenějšími“, Na levou míru, předplatné a Cestujete s námi. Článek se na titulní straně neopakuje. Na mobilu se bloky zkracují.
- **Tištěné vydání**: menu *Tištěná čísla* v administraci. Každé číslo má obálku (náhledový obrázek), hlavní téma (výňatek), obsah čísla (text) a odkaz „Koupit toto číslo“. Nejnovější číslo se samo ukáže na titulce i v horní liště, starší jsou v archivu `/cisla/`.
- **E-shop**: tlačítko v hlavičce a upoutávka s obrázkem na titulce (Přizpůsobit → Naše pravda → E-shop).
- **Dary**: banner na titulce a pod každým článkem, zvlášť obrázek pro počítač a mobil. Bez obrázku se zobrazí textový banner (Přizpůsobit → Naše pravda → Dary).
- **Videa**: nejnovější videa z YouTube kanálu se načítají automaticky (stačí vyplnit ID kanálu). Přehrávač YouTube se načte až po kliknutí, takže web nezpomalí. Stejně se chovají videa vložená do článků.
- **Štítky typu textu**: v editoru článku pole „Typ textu“ (Zpráva, Komentář, Rozhovor, Reportáž, Analýza, Stanovisko strany). Štítek je nad titulkem.
- **Autor fotografie**: v knihovně médií u každého obrázku pole „Autor fotografie“. Pod hlavní fotkou článku se zobrazí „Foto: …“.
- **Profil autora** s fotkou a medailonkem (Uživatelé → Profil).
- **Článek**: drobečková navigace, perex, autor, datum a doba čtení, tlačítka pro sdílení (Facebook, X, WhatsApp, Telegram, e-mail, kopírovat odkaz), odkaz „Čtěte také“ uprostřed textu, související články a nejčtenější v postranním panelu.
- **Nejčtenější** bez pluginu. Zobrazení se počítají po 4 sekundách na článku, takže počítadlo funguje i s cache a nepočítá roboty.
- **Autor textu**: v editoru článku je vpravo pole „Autor textu“. Hostující autoři (např. Caitlin Johnstoneová) tak nepotřebují vlastní účet. Prázdné pole = podpis „Redakce NP“.
- **SEO**: popisy stránek, Open Graph a Twitter karty pro sdílení, strukturovaná data pro Google (NewsArticle, drobečky, vyhledávání). Pokud zapnete Yoast nebo Rank Math, šablona své značky sama vypne.
- **Rychlost**: titulní strana načte 1 CSS (asi 30 kB, gzip 7 kB), 1 malý skript (1,5 kB) a 2–4 písma z vlastního serveru. Žádné Google Fonts, emoji skripty ani styly bloků na titulce.
- **Tmavý režim** podle nastavení telefonu nebo počítače.

## Instalace

1. Nahrajte `nasepravda.zip` ve **Vzhled → Šablony → Přidat novou → Nahrát šablonu** a aktivujte.
2. **Vzhled → Přizpůsobit → Naše pravda**:
   - *Předplatné a nové číslo*: odkaz a ceny předplatného.
   - *E-shop*, *Dary*, *Videa*: viz výše.
   - *Kontakty a vydavatel*: Facebook, YouTube, e-mail redakce, vydavatel a IČO.
   - *Titulní strana*: která rubrika patří do kterého bloku. Výchozí nastavení hledá rubriky podle adres `aktualne`, `komentare`, `rozhovory`, `kultura-a-historie`, `na-levou-miru`, `cestujete-s-nami`.
3. **Vzhled → Menu**: vytvořte menu s rubrikami a přiřaďte ho k pozici „Hlavní menu“. Bez menu se zobrazí rubriky automaticky.
4. Logo: **Přizpůsobit → Identita webu → Logo**. Bez loga se zobrazí textové logo.
5. **Nastavení → Obecné → Jazyk webu: Čeština**, aby byly česky i texty WordPressu (formulář komentářů apod.).
6. Stránka **O nás** s adresou `o-nas` a stránka zásad ochrany osobních údajů (Nastavení → Soukromí) se samy objeví v patičce.
7. **Vzhled → Widgety**: postranní panel článku nechte prázdný, pokud tam nechcete nic navíc.

## Před spuštěním na ostrém webu

- **Neměňte nastavení trvalých odkazů.** Adresy článků zůstanou stejné a Google o nic nepřijde.
- **WPBakery** můžete vypnout. Šablona ze starších článků odstraní jeho zkratky (`[vc_row]` apod.) a text zůstane. Zkontrolujte ale pár starších článků se složitějším rozložením.
- **Náhledové obrázky**: nové ořezy (16:9, 3:2, čtverec) se vytvoří u nově nahraných obrázků. Pro staré obrázky spusťte jednou `wp media regenerate --yes` (WP-CLI) nebo dočasně plugin Regenerate Thumbnails. Bez toho se použije původní obrázek, jen bude větší.
- **Cache**: pro rychlost doporučujeme cache celých stránek na hostingu nebo jeden plugin (např. WP Super Cache). Šablona s cache počítá.

## Struktura

```
style.css            hlavička šablony
functions.php        načte soubory z inc/
inc/setup.php        menu, velikosti obrázků, styly a skripty
inc/cleanup.php      odstranění nepotřebných skriptů a značek WordPressu
inc/customizer.php   nastavení v Přizpůsobit
inc/template-tags.php pomocné funkce (karty, datum, sdílení…)
inc/byline.php       pole „Autor textu“
inc/popular.php      počítadlo zobrazení a „Nejčtenější“
inc/seo.php          popisy, Open Graph, strukturovaná data
inc/content.php      „Čtěte také“, odstranění zkratek WPBakery
inc/issues.php       tištěná čísla a archiv
inc/promo.php        upoutávka e-shopu a banner daru
inc/video.php        videa z YouTube s rychlým náhledem
inc/media.php        autor fotografie
front-page.php       titulní strana
single.php           článek
archive.php          rubrika, štítek, autor
archive-np_issue.php, single-np_issue.php  archiv a detail čísla
author.php           profil autora
search.php, 404.php, page.php, comments.php
template-parts/      karty článků, karta nového čísla, pás předplatného
assets/              CSS, JS, písma (Archivo, Newsreader – licence OFL)
```
