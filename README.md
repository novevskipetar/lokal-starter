# Lokal: starter kit za sajtove lokalnih biznisa

WordPress tema za male radnje: WooCommerce prodavnica, tri jezika (latinica, ćirilica, engleski), SEO, kontakt forma i demo plaćanje. Izvučena je iz demo sajtova **Medena priča** i **Cvetna dolina**.

## Kako je organizovano

```
starter/
├── lokal/                  roditeljska tema: sav zajednički kod (ne menja se po klijentu)
│   ├── config-defaults.php podrazumevana podešavanja (spisak svega što može da se menja)
│   ├── inc/lang.php        tri jezika, adrese /cir/ i /en/, preslovljavanje
│   ├── inc/theme.php       fontovi, boje kao CSS promenljive, naslovi, datumi
│   ├── inc/woo.php         WooCommerce: prevodi, kartice proizvoda, korpa
│   ├── inc/seo.php         naslovi, opisi, hreflang, Open Graph, schema.org, sitemap.xml, robots.txt
│   ├── inc/strings.php     podrazumevani tekstovi (TODO = mora da se napiše)
│   ├── inc/features/       funkcije koje se uključuju po klijentu
│   ├── parts/section-*.php sekcije naslovne (hero, featured, products, categories, story, steps, contact)
│   └── style.css           ceo izgled; boje i fontovi su promenljive
├── _sablon-klijent/        šablon za novog klijenta
├── cvetna-dolina-lokal/    primer: Cvetna dolina napravljena na starteru
├── auto-komerc/            primer: prodaja automobila i delova, više stranica, tamni izgled
├── novi-klijent.ps1        pravi novog klijenta iz šablona (Windows PowerShell)
└── novi-klijent.sh         isto, za Git Bash / Linux / Mac
```

Svaki klijent je **child tema** sa samo nekoliko fajlova:

| Fajl | Šta je u njemu |
|---|---|
| `site-config.php` | boje, fontovi, kontakt, radno vreme, izdvojeni proizvod, kategorije, meni, redosled sekcija, uključene funkcije |
| `strings.php` | svi tekstovi sajta: `[latinica, engleski]` (ćirilica se pravi sama) |
| `parts/icons.php` | ikonica brenda (`#lk-icon`): logo i zamena za proizvod bez slike |
| `parts/section-*.php` | po želji: sopstvena verzija neke sekcije (npr. koraci sa ilustracijama) |
| `site-extra.php` | po želji: dodatni PHP samo za tog klijenta |
| `style.css` | zaglavlje teme i po želji dodatni CSS |

Popravka u `lokal/` važi za sve klijente odjednom: kopiraš novu `lokal/` fasciklu na njihove sajtove.

## Novi klijent, korak po korak

1. U Local-u napravi novi sajt i instaliraj WooCommerce, SureForms i SureCookie.
2. Napravi child temu i kopiraj je na sajt. Na Windows-u, u PowerShell-u iz foldera `starter`:
   ```powershell
   powershell -ExecutionPolicy Bypass -File .\novi-klijent.ps1 pekara-zrno "Pekara Zrno" "$HOME\Local Sites\pekara-zrno\app\public\wp-content\themes"
   ```
   U Git Bash-u, na Linux-u ili Mac-u:
   ```bash
   ./novi-klijent.sh pekara-zrno "Pekara Zrno" "$HOME/Local Sites/pekara-zrno/app/public/wp-content/themes"
   ```
3. U WordPress-u aktiviraj temu **Pekara Zrno** (Izgled → Teme).
4. U `site-config.php` podesi boje, fontove (sa ćirilicom), kontakt i tip radnje za schema.org.
5. U `strings.php` napiši sve `TODO` tekstove, na srpskom i engleskom.
6. Promeni ikonicu u `parts/icons.php`.
7. Dodaj proizvode. Engleski naziv i opis idu u meta polja `_mp_en_name`, `_mp_en_short` i `_mp_en_desc`.
8. Dodaj slike. Hero i „O nama“ se biraju opcijama `mp_hero_img` i `mp_story_img` (ID slike):
   ```bash
   wp option update mp_hero_img 123
   ```
9. Napravi tri kontakt forme (SureForms) i upiši njihove ID-jeve:
   ```bash
   wp option update mp_contact_forms '{"sr-latn":1,"en":2,"sr-cyrl":3}' --format=json
   ```
10. Podesi permalinkove na `/%postname%/`, a bazu proizvoda na `proizvod` i kategorija na `kategorija`.
11. Proveri sva tri jezika, korpu, plaćanje, telefon i tamnu temu.

## Funkcije (`features` u site-config.php)

| Ključ | Podrazumevano | Šta radi |
|---|---|---|
| `demo_card` | uključeno | DEMO plaćanje karticom (4242… prolazi, 4000…0002 odbijena). **Isključi za pravi sajt.** |
| `demo_notice` | uključeno | napomena „Demo sajt“ u podnožju. **Isključi za pravi sajt.** |
| `delivery_date` | isključeno | datum dostave i poruka na kartici pri plaćanju (cvećara, torte) |
| `hide_paid_when_free` | uključeno | kad važi besplatna dostava, plaćena se ne prikazuje |
| `local_mail_fix` | uključeno | Avast sertifikat za slanje mejla, radi samo na `.local` adresama |

## Ostala podešavanja (site-config.php)

| Ključ | Šta radi |
|---|---|
| `nav` | stavke menija: `'shop'`, `'cart'`, sidro `'#id'` ili putanja `'/usluge/'` (dobija prefiks jezika) |
| `address` | `'ti'` (podrazumevano) ili `'vi'`: obraćanje u tekstovima engine-a (kolačići, forme, demo kartica) |
| `keep_latin` | marke i modeli koji na ćirilici ostaju latinicom; reči sa q, w, x, y ostaju same od sebe |
| `sitemap_pages` | slugovi običnih stranica za `sitemap.xml`; opis za Google je tekst `seo_<slug>_d` u `strings.php` |

Obična stranica dobija svoj izgled fajlom `page-<slug>.php` u child temi (primer: `auto-komerc/page-usluge.php`).

## Pre predaje klijentu

- [ ] `demo_card` i `demo_notice` su isključeni
- [ ] nijedan tekst nema `TODO` (proveri na sva tri jezika)
- [ ] pravi telefon, mejl, adresa i radno vreme
- [ ] Podešavanja → Čitanje: sajt je vidljiv pretraživačima
- [ ] probna porudžbina stiže mejlom i vlasniku i kupcu
- [ ] Google Search Console: prijavljen `sitemap.xml`

## Napomena o prefiksu `mp_`

Funkcije, opcije i meta polja imaju prefiks `mp_` (iz Medene priče). Zadržan je namerno: tako postojeći demo sajtovi rade na starteru bez ikakvih izmena u bazi.
