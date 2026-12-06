# API Film Perang (2021–2026)

RESTful JSON API berbasis PHP yang menyediakan **50 data & endpoint API film perang** yang dirilis pada tahun **2021 hingga 2026**. Proyek ini siap dijalankan langsung di **XAMPP** maupun PHP built-in server, dan siap di-push ke **GitHub**.

---

## Fitur Utama

- **50 Endpoint API Film Perang** (`id=1` sampai `id=50`) dari tahun 2021 hingga 2026.
- **Filter & Pencarian**: Filter berdasarkan tahun (`year`), rentang tahun (`from` & `to`), negara (`country`), kata kunci (`q`), dan paginasi (`page` & `limit`).
- **CORS Enabled**: Bisa langsung di-fetch dari frontend (React, Vue, Next.js, HTML/JS biasa).
- **Interactive API Explorer (`index.php`)**: Halaman web untuk melihat dan menguji seluruh 50 endpoint secara langsung.
- **Clean URL Support (`.htaccess`)**: Mendukung `/movies/1`..`/movies/50` jika Apache `mod_rewrite` aktif, serta query parameter `api.php?id=1` yang langsung berjalan tanpa konfigurasi tambahan.

---

## Struktur Folder

```text
API-Film-2021-2026/
├── data/
│   └── movies.json      # Dataset 50 film perang (2021–2026) + sumber
├── .gitignore           # File pengecualian untuk Git/GitHub
├── .htaccess            # Routing URL bersih untuk Apache/XAMPP
├── api.php              # Endpoint utama REST API (JSON)
├── index.php            # Halaman dokumentasi & tester interaktif
└── README.md            # Dokumentasi proyek & daftar sumber data
```

---

## Daftar Endpoint API

Base URL (XAMPP lokal): `http://localhost/API-Film-2021-2026`

| Endpoint | Clean URL (Apache) | Deskripsi |
|---|---|---|
| `GET /api.php` | `GET /movies` | Menampilkan semua 50 film perang |
| `GET /api.php?id=1` .. `50` | `GET /movies/1` .. `50` | Mengambil detail 1 film berdasarkan ID (1–50) |
| `GET /api.php?year=2024` | `GET /movies?year=2024` | Filter film berdasarkan tahun rilis |
| `GET /api.php?from=2022&to=2025` | `GET /movies?from=2022&to=2025` | Filter rentang tahun rilis |
| `GET /api.php?country=India` | `GET /movies?country=India` | Filter berdasarkan negara produksi |
| `GET /api.php?q=world+war` | `GET /movies?q=world+war` | Pencarian pada judul, subgenre, atau sinopsis |
| `GET /api.php?action=endpoints` | `GET /endpoints` | Menampilkan daftar seluruh 50 endpoint film |
| `GET /api.php?action=sources` | `GET /sources` | Menampilkan daftar sumber data resmi |
| `GET /api.php?action=stats` | `GET /stats` | Statistik jumlah film per tahun (2021–2026) |

---

## Contoh Penggunaan

### Menggunakan `curl`
```bash
curl "http://localhost/API-Film-2021-2026/api.php?id=9"
```

### Menggunakan JavaScript (`fetch`)
```javascript
fetch("http://localhost/API-Film-2021-2026/api.php?year=2024")
  .then((res) => res.json())
  .then((json) => console.log(json.data));
```

---

## Sumber Data (Sources & References)

Seluruh judul, sinopsis, tahun rilis, dan referensi tautan pada dataset `data/movies.json` dikurasi dan diverifikasi dari sumber publik berikut:

1. **Wikipedia MediaWiki API**
   - Endpoint: `https://en.wikipedia.org/w/api.php`
   - Digunakan untuk mengambil daftar halaman kategori, ringkasan sinopsis resmi (`extracts`), dan tautan artikel Wikipedia.
2. **Wikipedia War Film Categories (2021–2026)**
   - [Category:2021 war films](https://en.wikipedia.org/wiki/Category:2021_war_films) & [2021 war drama films](https://en.wikipedia.org/wiki/Category:2021_war_drama_films)
   - [Category:2022 war films](https://en.wikipedia.org/wiki/Category:2022_war_films) & [2022 war drama films](https://en.wikipedia.org/wiki/Category:2022_war_drama_films)
   - [Category:2023 war films](https://en.wikipedia.org/wiki/Category:2023_war_films) & [2023 war drama films](https://en.wikipedia.org/wiki/Category:2023_war_drama_films)
   - [Category:2024 war films](https://en.wikipedia.org/wiki/Category:2024_war_films) & [2024 war drama films](https://en.wikipedia.org/wiki/Category:2024_war_drama_films)
   - [Category:2025 war films](https://en.wikipedia.org/wiki/Category:2025_war_films) & [2025 war drama films](https://en.wikipedia.org/wiki/Category:2025_war_drama_films)
   - [Category:2026 war films](https://en.wikipedia.org/wiki/Category:2026_war_films) & [2026 war drama films](https://en.wikipedia.org/wiki/Category:2026_war_drama_films)
3. **TMDB (The Movie Database)** — `https://www.themoviedb.org/` (referensi pencarian & genre War ID `10752`).
4. **IMDb (Internet Movie Database)** — `https://www.imdb.com/` (referensi pencarian judul & rating).

---

## Cara Menjalankan Secara Lokal

1. Pastikan folder proyek berada di `C:\xampp\htdocs\API-Film-2021-2026`.
2. Jalankan **Apache** dari XAMPP Control Panel, lalu buka:
   - Explorer UI: `http://localhost/API-Film-2021-2026/`
   - JSON API: `http://localhost/API-Film-2021-2026/api.php`

---

## Cara Push ke GitHub

```bash
git init
git add .
git commit -m "Initial commit: 50 War Movies REST API (2021-2026)"
git branch -M main
git remote add origin https://github.com/USERNAME_ANDA/API-Film-2021-2026.git
git push -u origin main
```
