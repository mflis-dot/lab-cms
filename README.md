# KompSerwis - Serwis komputerowy w Poznaniu

## 1. Opis projektu

Projekt strony internetowej stworzonej w oparciu o WordPress, przeznaczonej dla fikcyjnej firmy świadczącej usługi diagnostyki i naprawy sprzętu komputerowego na terenie Poznania i okolic.

## 2. Oferta

Firma KompSerwis specjalizuje się w diagnozowaniu i usuwaniu usterek sprzętowych oraz programowych następujących urządzeń:

- Komputery stacjonarne
- Laptopy i notebooki
- Drukarki
- Konsole do gier

## 3. Grupa docelowa

Główną grupą docelową są osoby prywatne oraz właściciele małych firm z Poznania i okolic, którzy potrzebują profesjonalnej pomocy w przypadku awarii sprzętu komputerowego lub problemów z oprogramowaniem.

### Persona 1 - Anna, osoba prywatna

**Profil:** 29 lat, pracownik biurowy, mieszka w Poznaniu.

| Kryterium | Charakterystyka |
| --- | --- |
| Cel | Szybka naprawa laptopa potrzebnego do pracy i codziennego użytkowania. |
| Problem | Laptop działa bardzo wolno, przegrzewa się i niespodziewanie wyłącza się podczas pracy. |
| Urządzenie | Laptop z systemem Windows. |
| Potrzeby | Szybka diagnoza, jasna informacja o kosztach i terminie naprawy. |
| Oczekiwana akcja (CTA) | „Zgłoś naprawę” lub „Zadzwoń do serwisu”. |

### Persona 2 - Michał, właściciel małej firmy

**Profil:** 41 lat, przedsiębiorca prowadzący niewielkie biuro w okolicach Poznania.

| Kryterium | Charakterystyka |
| --- | --- |
| Cel | Zapewnienie sprawności sprzętu komputerowego wykorzystywanego w firmie. |
| Problem | Drukarka przestała druklować, a komputer pracownika zgłasza błędy systemowe. |
| Urządzenie | Komputer stacjonarny i drukarka laserowa. |
| Potrzeby | Profesjonalna diagnoza, sprawna obsługa i możliwość uzyskania wyceny. |
| Oczekiwana akcja (CTA) | „Poproś o wycenę” lub „Skontaktuj się z nami”. |

## 4. Mapa strony

```text
Strona główna (/)
├── Usługi (/uslugi)
│   ├── Naprawa komputerów i laptopów (/uslugi/naprawa-komputerow-i-laptopow)
│   ├── Naprawa drukarek (/uslugi/naprawa-drukarek)
│   └── Naprawa konsol (/uslugi/naprawa-konsol)
├── Aktualności (/aktualnosci)
├── FAQ (/faq)
├── Kontakt (/kontakt)
└── Polityka prywatności (/polityka-prywatnosci)
```

## 5. Wybór systemu CMS - WordPress

Do realizacji projektu wybrano system WordPress zamiast Wix, Shopify lub Drupal.

Uzasadnienie wyboru:

1. Według danych W3Techs z 14 listopada 2026 roku WordPress obsługuje 38,7% wszystkich stron internetowych i posiada 57,6% udziału w rynku systemów CMS, co potwierdza jego dużą popularność i rozwinięty ekosystem.
2. W przeciwieństwie do Shopify, które koncentruje się przede wszystkim na handlu elektronicznym, WordPress zapewnia elastyczne narzędzia do tworzenia strony usługowej, zarządzania treścią, rozbudowy formularzy kontaktowych i optymalizacji SEO bez konieczności budowania sklepu internetowego.
3. W porównaniu z Wix i Drupal WordPress stanowi odpowiedni kompromis między łatwością obsługi, możliwościami rozbudowy i kosztami utrzymania, dzięki czemu odpowiada potrzebom lokalnego serwisu KompSerwis, który chce samodzielnie aktualizować ofertę i pozyskiwać klientów.

## 6. Tabela kontrastu kolorów

| Tekst | Tło | Kontrast | Rezultat |
| :--- | :--- | :--- | :--- |
| #111111 |	#FFFFFF |	18.88:1 |	PASS |
| #0B5D7A |	#FFFFFF |	7.34:1 |	PASS |
| #111111 | #EAF3F6 |	16.76:1 | PASS |
| #FFFFFF |	#0B5D7A |	7.34:1 |	PASS |

## 7. Tabela źródeł i licencji (MP1)

| Typ zasobu | Nazwa | Autor | Licencja | Link/Źródło |
| :--- | :--- | :--- | :--- | :--- |
| Motyw |	Twenty Twenty-Five |	WordPress.org |	GPLv2 lub nowsza | https://wordpress.org/themes/twentytwentyfive/ |
| Font | Fira Code | The Mozilla Foundation, Telefonica S.A., Nikita Prokopov | SIL Open Font License | https://fonts.google.com/specimen/Fira+Code |
| Font | Vollkorn | Friedrich Althausen | SIL Open Font License | https://fonts.google.com/specimen/Vollkorn |
| Wtyczka | Contact Form 7 | Rock Lobster Inc. | GPLv2 | https://pl.wordpress.org/plugins/contact-form-7/ |
| Zdjęcia | Brak (nie wykorzystano zdjęć stockowych ani zewnętrznych) | - | - | - |
| Ikony | Brak (nie wykorzystano ikon zewnętrznych | - | - | - |

## 8. Formularz kontaktowy (WCAG 2.2)

* **Etykiety i autouzupełnianie:** każde pole ma widoczny znacznik `<label>`, wymagane pola są oznaczone tekstem (`wymagane`), a pola danych osobowych wykorzystują atrybuty `autocomplete="name"` oraz `autocomplete="email"`. Zgoda RODO jest domyślnie niezaznaczona.
* **WCAG 3.3.8 Accessible Authentication (Minimum):** formularz nie wykorzystuje testów poznawczych (łamigłówek CAPTCHA ani przepisywania znaków), a użytkownik może swobodnie wklejać dane i korzystać z menedżerów haseł/autouzupełniania.
* **WCAG 2.5.8 Target Size (Minimum):** przycisk wysyłania (`Wyślij wiadomość`) oraz pole zgody RODO mają zapewniony obszar klikalny/dotykowy co najmniej `24×24 px` (z zachowaniem czytelnego odstępu i widocznego fokusu klawiatury).

## 9. Użycie AI

- **Narzędzie:** Asystent AI
- **Zakres wsparcia:** pomoc w pisaniu i redagowaniu treści (wpisów, podstron, opisów), sekcji dokumentacji (README.md).

## 10. Hierarchia szablonów (`wp-content/themes/mojafirma/templates/`)

| Widok / typ treści | Używany szablon | Uwagi z Edytora witryny |
| :--- | :--- | :--- |
| Strona główna / lista wpisów | `templates/index.html` | Fallback na końcu hierarchii (brak `front-page.html` / `home.html`) |
| Pojedynczy wpis | `templates/single.html` | Wyświetla tytuł, datę, autora, miniaturę, treść i taksonomie |
| Strona statyczna | `templates/page.html` | Wyświetla tytuł, miniaturę i treść strony |
| Archiwum (kategoria, tag, autor, data) | `templates/archive.html` | Nagłówek archiwum, opis oraz pętla zapytań (`inherit: true`) |
| Nieistniejący adres (404) | `templates/404.html` | Komunikat o błędzie 404 oraz blok wyszukiwarki |

## 11. Blok `mf-child/info-firmy`

### Dlaczego blok `mf-child/info-firmy` jest dynamiczny?

Blok korzysta z `render.php` (zamiast statycznego zapisu HTML w bazie przez `save()`), ponieważ:
- **Aktualne dane z bazy:** nazwa witryny (`get_bloginfo( 'name' )`) i ewentualny numer z opcji motywu (`get_theme_mod()`) odświeżają się na wszystkich stronach i w stopce od razu po zmianie ustawień, bez konieczności ręcznej reedycji każdego wpisu.
- **Spójność i bezpieczeństwo:** logika formatowania linku `tel:` oraz escaping (`esc_html()`, `esc_html_e()`, `esc_url()`) są utrzymywane w jednym miejscu po stronie serwera.
- **Brak kroku budowania:** podgląd w edytorze przez `ServerSideRender` i render na froncie używają tej samej funkcji PHP.