# VR Real Estate Tours API

A Laravel REST API for **360° virtual property tours**. Agents upload panoramic photos, link rooms together with clickable hotspots, and share a tour that buyers can walk through from their phone, with a WhatsApp button to contact the agent.

Built with **Laravel 13 · Sanctum · Intervention Image 4 · SQLite/MySQL**. Designed as the backend for a React tour viewer (Pannellum-style equirectangular panoramas).

> **Demo data only.** The sample properties, phone numbers and panoramas are placeholders (panoramas from the open-source Pannellum examples).

---

## Features

- **Properties:** listings with title, location, area, price, WhatsApp contact and a unique slug for sharing.
- **Scenes (360° rooms):** upload any photo and the API **auto-fits it to a 2:1 equirectangular panorama**, converts it to **WebP (max 4K)** and generates a thumbnail. Each scene stores its default viewing angle (pitch/yaw).
- **Hotspots:** clickable arrows inside a scene that move the viewer to another room.
- **Social sharing:** `/share/tour/{slug}` serves Open Graph / Twitter meta tags so shared links show a rich preview on WhatsApp, X and Facebook.
- **Admin auth:** token-based login with Laravel Sanctum. Every write endpoint requires a token, and the catalogue and tour viewer are public.
- **Tests:** feature tests for auth, the tour API and image processing (`php artisan test`).

---

## API

| Method | Endpoint | Auth | Description |
|---|---|---|---|
| `POST` | `/api/admin/login` | public | Get a Sanctum token |
| `GET` | `/api/admin/me` | 🔒 | Current admin |
| `POST` | `/api/admin/logout` | 🔒 | Revoke the current token |
| `GET` | `/api/properties` | public | List properties |
| `GET` | `/api/properties/{slug}` | public | Property with its scenes and hotspots |
| `POST` | `/api/properties` | 🔒 | Create a property |
| `DELETE` | `/api/properties/{id}` | 🔒 | Delete a property |
| `POST` | `/api/scenes` | 🔒 | Upload a 360° scene (`multipart/form-data`, field `image`) or pass an `image_path` URL |
| `PATCH` | `/api/scenes/{id}` | 🔒 | Update a scene |
| `PUT` | `/api/scenes/{id}/viewpoint` | 🔒 | Save the default pitch/yaw |
| `DELETE` | `/api/scenes/{id}` | 🔒 | Delete a scene |
| `POST` | `/api/hotspots` | 🔒 | Link two scenes with a hotspot |
| `DELETE` | `/api/hotspots/{id}` | 🔒 | Remove a hotspot |

🔒 = send `Authorization: Bearer <token>`.

---

## Getting started

```bash
git clone https://github.com/SaleemAliMohmmed/vr-real-estate-tours-api.git
cd vr-real-estate-tours-api

composer install
cp .env.example .env
php artisan key:generate
```

Use SQLite (default in `.env.example`) or set your MySQL connection, then choose the admin account:

```env
ADMIN_EMAIL=you@yourdomain.com
ADMIN_PASSWORD=          # leave empty to generate a strong random password
```

Create the tables, the admin user and two demo tours:

```bash
php artisan migrate --seed
php artisan serve
```

If `ADMIN_PASSWORD` is empty, the seeder prints a generated password **once**. Re-running the seeder never overwrites an existing admin.

Forgot the password? Generate a new random one and revoke all existing tokens:

```bash
php artisan admin:reset
```

### Tests

```bash
php artisan test
```

Tests run against an in-memory SQLite database and never touch your real data.

---

## Author

**Saleem Ali Mohammed Qaid**: Full-Stack Engineer & AI Researcher
[GitHub](https://github.com/SaleemAliMohmmed) · [Email](mailto:engsaleemali65@gmail.com)
