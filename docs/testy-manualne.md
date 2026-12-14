# Manualne przypadki testowe – interfejs PassGuard

Dokument opisuje manualne przypadki testowe dla interfejsu użytkownika (`GET /`, widok `resources/views/password.blade.php`).
Obejmują zachowanie po stronie przeglądarki (JavaScript), którego nie da się sprawdzić testami PHPUnit:
przełączanie widoczności hasła, renderowanie wyniku i błędów, generowanie hasła oraz układ strony.

## Środowisko

- Aplikacja uruchomiona lokalnie: `php artisan serve`, adres `http://127.0.0.1:8000/`.
- Aktualna wersja przeglądarki Chrome lub Firefox z włączonym JavaScriptem.
- Narzędzia deweloperskie przeglądarki (F12) – zakładka „Sieć” oraz tryb widoku urządzeń mobilnych.

## Odniesienie – oczekiwane etykiety

| Siła (`strength` z API) | Etykieta w UI | Kolor etykiety |
|---|---|---|
| `weak` (wynik 0–2) | Słabe | czerwony (`#dc2626`) |
| `medium` (wynik 3–4) | Średnie | pomarańczowy (`#f59e0b`) |
| `strong` (wynik 5) | Silne | zielony (`#16a34a`) |

Komunikaty niespełnionych reguł: „Hasło musi mieć co najmniej 8 znaków”, „Hasło musi zawierać cyfrę”,
„Hasło musi zawierać małą literę”, „Hasło musi zawierać wielką literę”, „Hasło musi zawierać znak specjalny”.

## Podsumowanie

| ID | Tytuł | Status |
|---|---|---|
| TC-01 | Przełączanie widoczności hasła | |
| TC-02 | Sprawdzenie słabego hasła i lista niespełnionych reguł | |
| TC-03 | Sprawdzenie silnego hasła | |
| TC-04 | Sprawdzenie pustego pola hasła | |
| TC-05 | Generowanie hasła i wstawienie go do pola | |
| TC-06 | Długość poza zakresem w polu „Długość” | |
| TC-07 | Długość poza zakresem bezpośrednio w API | |
| TC-08 | Komunikaty w `error-box` i powrót do wyniku | |
| TC-09 | Bardzo długie hasło (256 i 257 znaków) | |
| TC-10 | Polskie znaki i emoji w haśle | |
| TC-11 | Aktualizacja wyniku po zmianie hasła | |
| TC-12 | Układ strony na wąskim ekranie | |

---

## TC-01 – Przełączanie widoczności hasła

**Tytuł:** Przycisk „pokaż”/„ukryj” przełącza maskowanie pola hasła.

**Warunki wstępne:** Strona `/` jest otwarta i świeżo załadowana.

**Kroki:**
1. Wpisz w pole „Hasło” tekst `Tajne123!`.
2. Sprawdź wygląd pola i napis na przycisku obok niego.
3. Kliknij przycisk „pokaż”.
4. Kliknij przycisk ponownie.

**Oczekiwany rezultat:**
- Po kroku 2 znaki są zamaskowane (kropki), przycisk ma napis „pokaż”.
- Po kroku 3 hasło jest widoczne jako `Tajne123!`, przycisk ma napis „ukryj”.
- Po kroku 4 hasło jest znowu zamaskowane, przycisk ma napis „pokaż”.
- Wpisana wartość nie zmienia się w żadnym kroku.

**Status:**

---

## TC-02 – Sprawdzenie słabego hasła i lista niespełnionych reguł

**Tytuł:** Wynik dla słabego hasła zawiera etykietę, wynik punktowy i listę niespełnionych reguł.

**Warunki wstępne:** Strona `/` jest otwarta.

**Kroki:**
1. Wpisz w pole „Hasło” tekst `abc`.
2. Kliknij „Sprawdź”.

**Oczekiwany rezultat:**
- Pojawia się blok wyniku (`result-box`), blok błędów (`error-box`) jest ukryty.
- Etykieta „Słabe” w kolorze czerwonym, pod nią „Wynik: 1/5”.
- Lista zawiera dokładnie 4 pozycje w kolejności: „Hasło musi mieć co najmniej 8 znaków”, „Hasło musi zawierać cyfrę”,
  „Hasło musi zawierać wielką literę”, „Hasło musi zawierać znak specjalny”.
- Na liście nie ma komunikatu o małej literze.

**Status:**

---

## TC-03 – Sprawdzenie silnego hasła

**Tytuł:** Silne hasło daje etykietę „Silne” i pustą listę reguł.

**Warunki wstępne:** Strona `/` jest otwarta.

**Kroki:**
1. Wpisz w pole „Hasło” tekst `Abcdef1!`.
2. Kliknij „Sprawdź”.

**Oczekiwany rezultat:**
- Etykieta „Silne” w kolorze zielonym, pod nią „Wynik: 5/5”.
- Lista niespełnionych reguł jest pusta (brak punktów listy).
- `error-box` jest ukryty.

**Status:**

---

## TC-04 – Sprawdzenie pustego pola hasła

**Tytuł:** Kliknięcie „Sprawdź” przy pustym polu pokazuje błąd walidacji zamiast wyniku.

**Warunki wstępne:** Strona `/` jest otwarta, pole „Hasło” jest puste.

**Kroki:**
1. Nie wpisując nic, kliknij „Sprawdź”.
2. W zakładce „Sieć” narzędzi deweloperskich sprawdź odpowiedź na żądanie `POST /api/password/check`.

**Oczekiwany rezultat:**
- Odpowiedź ma status 422.
- Pojawia się czerwony blok `error-box` z jedną pozycją listy: „The password field is required.”.
- Blok wyniku (`result-box`) jest ukryty.
- W konsoli przeglądarki nie ma błędów JavaScript.

**Status:**

---

## TC-05 – Generowanie hasła i wstawienie go do pola

**Tytuł:** „Wygeneruj” wstawia hasło o zadanej długości i od razu je ocenia.

**Warunki wstępne:** Strona `/` jest otwarta, pole „Długość” ma domyślną wartość `16`.

**Kroki:**
1. Kliknij „Wygeneruj”.
2. Kliknij „pokaż”, aby odsłonić hasło, i policz jego znaki.
3. Zmień „Długość” na `8` i kliknij „Wygeneruj”.
4. Zmień „Długość” na `64` i kliknij „Wygeneruj”.

**Oczekiwany rezultat:**
- Po każdym kliknięciu „Wygeneruj” pole „Hasło” zawiera nowe hasło o długości odpowiednio 16, 8 i 64 znaków.
- Każde hasło zawiera co najmniej jedną małą literę, wielką literę, cyfrę i znak specjalny.
- Po wygenerowaniu automatycznie pokazuje się wynik „Silne”, „Wynik: 5/5”, bez listy niespełnionych reguł
  (w zakładce „Sieć” widać kolejno `GET /api/password/generate` i `POST /api/password/check`).

**Status:**

---

## TC-06 – Długość poza zakresem w polu „Długość”

**Tytuł:** Wartość spoza 8–64 wpisana w pole liczbowe kończy się komunikatem błędu.

**Warunki wstępne:** Strona `/` jest otwarta.

**Kroki:**
1. Wpisz w pole „Długość” wartość `7` i kliknij „Wygeneruj”.
2. Wpisz w pole „Długość” wartość `65` i kliknij „Wygeneruj”.
3. Ustaw strzałkami pola liczbowego wartość minimalną i maksymalną.
4. Wyczyść pole „Długość” i kliknij „Wygeneruj”.

**Oczekiwany rezultat:**
- W krokach 1 i 2 pojawia się `error-box` z komunikatem „The length field must be between 8 and 64.”,
  pole „Hasło” nie zmienia wartości, `result-box` jest ukryty.
- W kroku 3 strzałki nie pozwalają zejść poniżej 8 ani wyjść ponad 64 (atrybuty `min`/`max`).
- W kroku 4 pusta wartość jest wysyłana jako `length=` i API używa domyślnej długości – generuje się hasło 16-znakowe.
  (Tekstu `abc` nie da się wpisać w pole typu `number`; ten przypadek obejmuje TC-07.)

**Status:**

---

## TC-07 – Długość poza zakresem bezpośrednio w API

**Tytuł:** Endpoint generatora odrzuca nieprawidłowe długości kodem 422.

**Warunki wstępne:** Aplikacja jest uruchomiona, przeglądarka lub `curl` dostępne.

**Kroki:**
1. Otwórz `http://127.0.0.1:8000/api/password/generate?length=7`.
2. Otwórz `http://127.0.0.1:8000/api/password/generate?length=65`.
3. Otwórz `http://127.0.0.1:8000/api/password/generate?length=abc`.
4. Otwórz `http://127.0.0.1:8000/api/password/generate?length=8` oraz `?length=64`.

**Oczekiwany rezultat:**
- Kroki 1–3: status 422, odpowiedź JSON z kluczem `errors.length`;
  dla `abc` dwa komunikaty: „The length field must be an integer.” i „The length field must be between 8 and 64.”.
- Krok 4: status 200, JSON `{"password": "...", "length": 8}` oraz analogicznie dla 64.

**Status:**

---

## TC-08 – Komunikaty w `error-box` i powrót do wyniku

**Tytuł:** Błąd i wynik wzajemnie się wykluczają, a kolejne błędy nie dublują się.

**Warunki wstępne:** Strona `/` jest otwarta.

**Kroki:**
1. Wpisz w pole „Długość” `5` i kliknij „Wygeneruj”.
2. Ponownie kliknij „Wygeneruj” (bez zmiany długości).
3. Wpisz w pole „Hasło” `Abcdef1!` i kliknij „Sprawdź”.
4. Wyczyść pole „Hasło” i kliknij „Sprawdź”.

**Oczekiwany rezultat:**
- Po kroku 1 widoczny jest tylko `error-box` z jednym komunikatem.
- Po kroku 2 `error-box` nadal zawiera dokładnie jeden komunikat (lista jest czyszczona, a nie dopisywana).
- Po kroku 3 `error-box` znika, widoczny jest wynik „Silne”, „Wynik: 5/5”.
- Po kroku 4 wynik znika, widoczny jest `error-box` z komunikatem „The password field is required.”.

**Status:**

---

## TC-09 – Bardzo długie hasło (256 i 257 znaków)

**Tytuł:** Hasło do 256 znaków jest oceniane, dłuższe jest odrzucane.

**Warunki wstępne:** Strona `/` jest otwarta; przygotowany tekst 256 znaków (np. 64 razy `Ab1!`)
oraz tekst 257 znaków (ten sam tekst z dodatkowym `x`).

**Kroki:**
1. Wklej tekst 256-znakowy do pola „Hasło” i kliknij „Sprawdź”.
2. Wklej tekst 257-znakowy do pola „Hasło” i kliknij „Sprawdź”.
3. Sprawdź wygląd pola i bloku wyniku przy tak długiej wartości.

**Oczekiwany rezultat:**
- Krok 1: wynik „Silne”, „Wynik: 5/5”.
- Krok 2: `error-box` z komunikatem „The password field must not be greater than 256 characters.”, wynik ukryty.
- Krok 3: długi tekst nie rozciąga karty ani strony – brak poziomego paska przewijania strony.

**Status:**

---

## TC-10 – Polskie znaki i emoji w haśle

**Tytuł:** Litery z polskimi znakami diakrytycznymi i emoji są poprawnie klasyfikowane.

**Warunki wstępne:** Strona `/` jest otwarta.

**Kroki:**
1. Wpisz `zażółćgęślą` i kliknij „Sprawdź”.
2. Wpisz `ŻÓŁW1234ąę` i kliknij „Sprawdź”.
3. Wpisz `Hasło1😀x` i kliknij „Sprawdź”.
4. Kliknij „pokaż” i sprawdź, czy znaki wyświetlają się poprawnie.

**Oczekiwany rezultat:**
- Krok 1: „Słabe”, „Wynik: 2/5”; niespełnione reguły: cyfra, wielka litera, znak specjalny
  (`ą`, `ż` itd. są liczone jako małe litery, długość liczona w znakach, nie bajtach).
- Krok 2: „Średnie”, „Wynik: 4/5”; jedyna niespełniona reguła: „Hasło musi zawierać znak specjalny”
  (`Ż`, `Ó`, `Ł` liczone jako wielkie litery).
- Krok 3: „Silne”, „Wynik: 5/5” – emoji jest liczone jako znak specjalny.
- Krok 4: polskie znaki i emoji wyświetlają się bez „krzaków” i znaków zapytania.

**Status:**

---

## TC-11 – Aktualizacja wyniku po zmianie hasła

**Tytuł:** Wynik odpowiada ostatnio sprawdzonemu hasłu i nie aktualizuje się bez kliknięcia „Sprawdź”.

**Warunki wstępne:** Strona `/` jest otwarta.

**Kroki:**
1. Wpisz `abcdefgh` i kliknij „Sprawdź”.
2. Dopisz na końcu `1` (pole zawiera `abcdefgh1`), nie klikaj „Sprawdź”.
3. Kliknij „Sprawdź”.
4. Zmień wartość na `Abcdefgh1!` i kliknij „Sprawdź”.

**Oczekiwany rezultat:**
- Krok 1: „Słabe”, „Wynik: 2/5”, 3 niespełnione reguły.
- Krok 2: wynik się nie zmienia (sprawdzanie odbywa się tylko po kliknięciu).
- Krok 3: „Średnie” w kolorze pomarańczowym, „Wynik: 3/5”, 2 niespełnione reguły (wielka litera, znak specjalny).
- Krok 4: „Silne”, „Wynik: 5/5”, lista pusta – stare pozycje listy nie pozostają.

**Status:**

---

## TC-12 – Układ strony na wąskim ekranie

**Tytuł:** Interfejs jest czytelny i używalny na ekranie o szerokości 320 px.

**Warunki wstępne:** Strona `/` jest otwarta, narzędzia deweloperskie w trybie urządzenia mobilnego.

**Kroki:**
1. Ustaw szerokość widoku na 320 px (np. „iPhone SE” lub własny rozmiar).
2. Odśwież stronę i obejrzyj całą kartę.
3. Kliknij „Wygeneruj”, a następnie „pokaż”.
4. Wywołaj błąd (długość `7` i „Wygeneruj”).
5. Obróć widok do orientacji poziomej.

**Oczekiwany rezultat:**
- Karta mieści się w szerokości ekranu, brak poziomego przewijania strony.
- Pola i przyciski („pokaż”, „Sprawdź”, „Wygeneruj”) są widoczne w całości, a napisy na przyciskach się nie ucinają.
- Blok wyniku i `error-box` mieszczą się w karcie, tekst komunikatów zawija się do kolejnych linii.
- W orientacji poziomej układ nadal jest poprawny.

**Status:**
