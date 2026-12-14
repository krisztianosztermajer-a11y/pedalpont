# PedálPont – kerékpár alkatrész webshop

Laravel alapú webshop kerékpár-alkatrészekhez, magyar felülettel.

## Funkciók

**Vásárlóknak**

* Terméklista keresővel és kategóriaszűrővel, részletes termékoldal
* Kosár (mennyiség módosítása, törlés), készletellenőrzéssel
* Regisztráció, belépés, vásárlói fiók a korábbi rendelésekkel
* Pénztár: utánvét vagy banki átutalás (online bankkártyás fizetés nincs bekötve)

**Adminnak**

* Áttekintés: aktív termékek, rendelések, új rendelések, bevétel
* Termékek felvétele, szerkesztése és inaktiválása, képfeltöltéssel
* Rendelések megtekintése és állapotuk módosítása (új, feldolgozás alatt, feladva, teljesítve, lemondva)

## Követelmények

* PHP 8.3 vagy újabb (a következő bővítményekkel: `mbstring`, `fileinfo`, `pdo\_mysql`, `zip`, `intl`)
* [Composer](https://getcomposer.org)
* MySQL vagy MariaDB (pl. XAMPP)

## Telepítés

1. A projekt letöltése, majd a mappájában a függőségek telepítése:

```
   git clone https://github.com/krisztianosztermajer-a11y/pedalpont.git
   cd pedalpont
   composer install
   ```

2. A beállítófájl létrehozása és az alkalmazáskulcs generálása:

```
   copy .env.example .env        (Windows PowerShell: Copy-Item .env.example .env)
   php artisan key:generate
   ```

3. Hozz létre egy üres adatbázist `bicikli\_alkatreszek` néven (phpMyAdmin: *Új*, egybevetés: `utf8mb4\_hungarian\_ci`),
majd ellenőrizd a `.env` fájl `DB\_\*` sorait (XAMPP-ban alapból `root` felhasználó, jelszó nélkül).
4. A táblák és az első admin létrehozása:

```
   php artisan migrate --seed
   ```

5. Indítás:

```
   php artisan serve
   ```

   Az oldal ezután a http://localhost:8000 címen érhető el.

## Admin belépés

A belépés a vásárlókéval azonos oldalon van (`/belepes`). Az admin adatait a seeder a `.env` fájlból veszi
(`ADMIN\_EMAIL`, `ADMIN\_PASSWORD`), alapértelmezés szerint:

* e-mail: `admin@pedalpont.hu`
* jelszó: `admin12345`

**Éles használat előtt változtasd meg a jelszót** (a `.env`-ben állítsd át, mielőtt a seedert futtatod).

## Felépítés

|Hely|Tartalom|
|-|-|
|`routes/web.php`|az összes útvonal|
|`app/Http/Controllers`|Shop, Cart, Checkout, Account, Auth, Admin|
|`app/Models`|User, Product, Order, OrderItem|
|`app/Support/Cart.php`|session-alapú kosár|
|`app/Support/helpers.php`|`money()` – árak formázása|
|`database/migrations`|adatbázis-szerkezet|
|`resources/views`|Blade nézetek (`layouts/app` a közös fejléc és lábléc)|
|`public/css/style.css`|stíluslap|
|`public/uploads`|feltöltött termékképek|

## Tudnivalók

* A feltöltött képek a `public/uploads` mappába kerülnek, a PHP-nak legyen írási joga rá.
* A termékek törlése valójában inaktiválás, így a korábbi rendelések adatai megmaradnak.
* A `.env` fájl (adatbázis-jelszó, `APP\_KEY`) nem kerül a Git tárhelyre, a `.env.example` a sablonja.
* Éles használatnál állítsd be: `APP\_ENV=production`, `APP\_DEBUG=false`, erős admin jelszó, HTTPS.

