# Monety

## Technologia
- PHP (biblioteka PDO)
- MySQL / MariaDB
- HTML5
- CSS3

## Opis
Aplikacja webowa umożliwiająca zarządzanie katalogiem monet.
- Wyświetlanie kolekcji
- Filtrowanie po kraju
- Dodawanie nowych danych
- Usuwanie rekordów
- aktualizowanie rekordów po kliknięciu na flagę państwa

## Uruchomienie (XAMPP)
1. Pobierz repozytorium.
2. Umieść folder projektu w katalogu `htdocs` w folderze instalacyjnym XAMPP (np. `C:\xampp\htdocs\Monety`).
3. Uruchom moduły **Apache** oraz **MySQL** w `XAMPP Control Panel`.
4. Otwórz `http://localhost/phpmyadmin`, a następnie utwórz nową bazę danych o nazwie `monety` (kodowanie `utf8mb4_general_ci`).
5. Wejdź w utworzoną bazę danych, przejdź do zakładki **Import** i zaimportuj plik `monety.sql`.
6. Uruchom aplikację w przeglądarce pod adresem: `http://localhost/Monety/`.
