# Naše pravda – WordPress šablona

Vlastní šablona pro web Naše pravda. Bez page builderu, bez jQuery a bez povinných pluginů.

## Obsah repozitáře

| Složka / soubor | Co obsahuje |
|---|---|
| `nasepravda/` | samotná šablona WordPressu (podrobný návod v [`nasepravda/README.md`](nasepravda/README.md)) |
| `docs/` | statický náhled titulní strany a snímky obrazovky |
| `bin/build-zip.sh` | skript, který sestaví instalační balíček `dist/nasepravda.zip` |

## Náhled

- [Přehled náhledů](docs/index.html)
- [Interaktivní náhled titulní strany](docs/nase-pravda-homepage.html)
- Snímky: [titulka – počítač](docs/nahledy/titulka-pocitac.png), [titulka – mobil](docs/nahledy/titulka-mobil.png), [článek](docs/nahledy/clanek-pocitac.png), [rubrika](docs/nahledy/rubrika-pocitac.png), [archiv čísel](docs/nahledy/archiv-cisel.png), [detail čísla](docs/nahledy/detail-cisla.png)

![Titulní strana](docs/nahledy/titulka-pocitac.png)

## Sestavení a instalace

```bash
./bin/build-zip.sh
```

Vznikne `dist/nasepravda.zip`. Ten nahrajte ve WordPressu přes **Vzhled → Šablony → Přidat novou → Nahrát šablonu** a šablonu aktivujte. Bez skriptu stačí složku `nasepravda/` zabalit do zipu tak, aby byla v archivu jako kořenová složka.

Další nastavení (Přizpůsobit, menu, logo, co zkontrolovat před spuštěním) popisuje [`nasepravda/README.md`](nasepravda/README.md).

## Písma

Archivo a Newsreader jsou ve šabloně uložené lokálně, licence SIL Open Font License (`nasepravda/assets/fonts/OFL-*.txt`).
