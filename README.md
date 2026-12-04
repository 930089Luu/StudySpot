<p align="center">
  <img src="public/img/studyspot-horizontal-color.png" alt="StudySpot" height="72">
</p>

<p align="center">
  <strong>See how busy the library is before you leave home, and where your friends are studying.</strong><br>
  <em>QR check-in · occupancy estimate · friends · groups with a weekly ranking · opening hours</em>
</p>

<p align="center">
  <img src="https://img.shields.io/badge/course-Programming%20Lab%20%5B22356%5D-1B2A41" alt="Course">
  <img src="https://img.shields.io/badge/ISLA%20Gaia-2026%2F2027-0F9D8F" alt="ISLA Gaia">
  <img src="https://img.shields.io/badge/status-Sprint%202-orange" alt="Sprint 2">
  <img src="https://img.shields.io/badge/tests-137%2F137-brightgreen" alt="137 tests">
  <img src="https://img.shields.io/badge/PHP-8-777BB4?logo=php&logoColor=white" alt="PHP">
  <img src="https://img.shields.io/badge/MySQL-MariaDB-4479A1?logo=mysql&logoColor=white" alt="MySQL">
  <img src="https://img.shields.io/badge/Mapbox-GL%20JS-000000?logo=mapbox&logoColor=white" alt="Mapbox">
</p>

---

> **Finding a free desk shouldn't depend on luck.** During exam season many students cross the city only to find the library full. StudySpot tells them, before they leave, how busy each library is, at what times it is usually quiet and which friends are studying there.

## How it works

<table>
<tr>
<td width="50%" valign="top">

**On arrival**, the student scans the QR code of their library zone and a study session starts. **When leaving**, they end it (or it closes by itself after 4 hours).

</td>
<td width="50%" valign="top">

**From those sessions**, the app estimates the occupancy of each library in real time and works out the typical hours of each day. No sensors needed: just a web browser.

</td>
</tr>
</table>

<table>
<tr>
<th align="center">🗺️ Map</th>
<th align="center">📊 Occupancy</th>
<th align="center">📷 Check-in</th>
</tr>
<tr>
<td align="center">Libraries in Porto and Gaia<br>3D view · favourite first<br>Friends studying there</td>
<td align="center">Estimated percentage now<br>Reliability indicator<br>Typical hours per day</td>
<td align="center">QR code of the zone<br>Only within 150 m<br>Open or closed</td>
</tr>
<tr>
<th align="center">⭐ Points</th>
<th align="center">👥 Friends and groups</th>
<th align="center">🔒 Privacy</th>
</tr>
<tr>
<td align="center">1 point every 15 min<br>Up to 16 per session<br>Total on the profile</td>
<td align="center">Requests and blocking<br>Several groups per person<br>Podium and weekly goal</td>
<td align="center">Location never stored<br>Sharing is optional<br>Download or delete your data</td>
</tr>
</table>

---

## A tour of the app

> Screenshots taken at phone size (390 px) with demo data: the people and the occupancy are not real. The app is shown in Spanish; it is also available in English and Portuguese.

### Welcome tour with Sito

<table>
<tr>
<td width="62%" valign="top">

The first time the app is opened, **Sito** (the mascot: a map pin with the points ring) shows how StudySpot works in under a minute.

Each step uses a real piece of the interface that you can tap: choosing a library from the list, scanning the QR code, watching the points ring grow and seeing what you can do with friends. It ends with a summary of the four ideas, like the "What's New" screen of Apple's apps. It can be skipped at any time.

</td>
<td width="38%" align="center"><img src="docs/capturas/bienvenida-resumen.png" width="240" alt="Last step of the welcome tour with the summary"></td>
</tr>
</table>

### Library map

<table>
<tr>
<td width="38%" align="center"><img src="docs/capturas/mapa.png" width="240" alt="3D map with the occupancy ring of ISLA Gaia and the friends studying there"></td>
<td width="62%" valign="top">

The map opens on your **favourite library**, in 3D. Each library is a **ring with its occupancy percentage**, in green, orange or red depending on how full it is (grey with "–" when it is closed).

Next to the ring you see the **faces of the friends** who are studying there right now, only if they have chosen to share it.

The **"He llegado"** ("I'm here") button opens the check-in, and the avatar at the bottom opens your profile.

</td>
</tr>
<tr>
<td width="38%" align="center"><img src="docs/capturas/mapa-lista.png" width="240" alt="Library list ordered by occupancy"></td>
<td width="62%" valign="top">

Pulling the panel up shows the **library list**: your favourite first, then from the emptiest to the fullest, with the status and the reliability of each value. There is a **search box** by name.

</td>
</tr>
</table>

### Library detail

<table>
<tr>
<td width="62%" valign="top">

At the top, the **occupancy right now**, whether the library is **open or closed** and when it closes or opens (in the library's local time). It refreshes by itself every 60 seconds.

Below, the **typical occupancy** of each day of the week by hour, with the busiest and the quietest hour. The reliability and the address are also shown. Opening hours and special days (exams, holidays) are managed by administrators. The star marks the library as your **favourite**.

</td>
<td width="38%" align="center"><img src="docs/capturas/biblioteca.png" width="240" alt="Detail of the ISLA Gaia library"></td>
</tr>
</table>

**How occupancy is estimated.** It is not a sensor count but an estimate based on the active sessions:

```
people estimated = active sessions ÷ adoption factor
occupancy (%)    = people estimated ÷ library capacity
```

The **adoption factor** is the share of students who use the app (calibrated with manual head counts). Because it is an estimate, every value comes with its **reliability**:

| Active users | Reliability |
|---|---|
| fewer than 5 | Low |
| 5 to 14 | Medium |
| 15 or more | High |

Typical hours use **Little's law** (L = λ·W): arrivals per hour × average session length, over the previous weeks.

### Check-in and study session

<table>
<tr>
<td width="38%" align="center"><img src="docs/capturas/sesion-activa.png" width="240" alt="Active study session with the 16-point ring"></td>
<td width="62%" valign="top">

**"He llegado"** opens the camera to read the **zone's QR code**. The server checks that the phone is **within 150 m** of the library and that the library is **open**. The coordinates are only used for that check: **they are never stored**.

During the session you see a **ring of 16 segments**, one per point: you earn **1 point every 15 minutes, up to 16** (4 hours). It also shows the time left until the next point and **who is studying with you** in the same library.

The session ends with **"Terminar sesión"** ("End session") or by itself after 4 hours.

</td>
</tr>
</table>

### Friends

<table>
<tr>
<td width="62%" valign="top">

**Social → Friends** shows the **requests** (accept or decline) and your friends, with the library where each one is studying if they share it.

Friend requests are sent to the **university email**. You can **block** someone: they stop being your friend and their requests no longer reach you (without them knowing).

Tapping a friend opens their profile: avatar, name and points, and you can block them from there.

</td>
<td width="38%" align="center"><img src="docs/capturas/social-amigos.png" width="240" alt="Friends and friend requests"></td>
</tr>
</table>

### Groups and weekly ranking

<table>
<tr>
<td width="38%" align="center"><img src="docs/capturas/grupo.png" width="240" alt="Group with the weekly podium and ranking"></td>
<td width="62%" valign="top">

Each person can be in **several groups** (their class, school friends, a study partner…). You join **by invitation**, and only among friends.

Each group has its own **Monday-to-Sunday ranking**: a **podium** with the top three, the **leaderboard** (you highlighted) and a **shared weekly goal** with one coloured segment per person. Each group sets its own goal (1 to 2000 points; 40 when it is created).

The **administrator** role can be handed over, and there is always at least one.

</td>
</tr>
</table>

### Avatar and settings

<table>
<tr>
<td width="50%" align="center"><img src="docs/capturas/avatar.png" width="240" alt="Avatar editor"><br><sub><b>Avatar</b>, or your initials</sub></td>
<td width="50%" align="center"><img src="docs/capturas/ajustes.png" width="240" alt="Settings"><br><sub><b>Settings</b></sub></td>
</tr>
</table>

- **Customisable avatar**: skin, hairstyle, hair and eye colour, glasses, hats, earrings, freckles… or your initials if you prefer.
- **Settings**: name, password, **language** (Spanish, English and Portuguese), **appearance** (automatic, light or dark), **share where I study** and blocked people.
- **Your data (GDPR)**: download all your data or **delete your account** with everything in it. There is also a legal and privacy page.

### Password recovery

If you forget your password, you ask for a link with your university email. StudySpot sends an email in its own style with a **"Crear nueva contraseña"** ("Create a new password") button. The link **expires after 60 minutes and works only once**, and only its SHA-256 hash is stored in the database. If you did not ask for it, you can ignore the email: your password stays the same.

<p align="center">
  <img src="docs/capturas/correo-recuperacion.png" width="640" alt="Password recovery email received in the inbox">
</p>

---

## Privacy by design

- A friend's location is only visible if the friendship is accepted **and** that person chooses to share it (off by default, can be withdrawn at any time). Only **which library** they are in is shown, never where exactly.
- The phone's coordinates are used to validate the check-in and are **never stored** in the database.
- Passwords are stored as hashes. Recovery links are stored only as SHA-256 hashes and work once.
- Every query uses **prepared statements** (PDO), and there is an SQL injection test on the sign-in (T145).
- The Mapbox token and the database credentials live in `config.php`, which is not committed.

---

## Try it

> **Server for the demo and the final delivery.** For now StudySpot runs on each developer's computer (see [Running the project](#running-the-project)). For the live demo and the final delivery we will move it to a server with HTTPS, so it can be opened from any phone with a fixed address. This section will then be updated with the link and QR codes that point to it.

### QR codes of the zones

The QR codes of the 8 sample libraries are in [`docs/qr/`](docs/qr). They can be scanned from the screen with the app's own reader ("He llegado"), or printed.

<table>
<tr>
<td align="center"><img src="docs/qr/zona-1-isla-gaia.png" width="120" alt="QR ISLA Gaia"><br><sub>ISLA Gaia</sub></td>
<td align="center"><img src="docs/qr/zona-2-kadora-campus-street.png" width="120" alt="QR Kadora"><br><sub>Kadora Campus Street</sub></td>
<td align="center"><img src="docs/qr/zona-3-almeida-garrett.png" width="120" alt="QR Almeida Garrett"><br><sub>Almeida Garrett</sub></td>
<td align="center"><img src="docs/qr/zona-4-publica-porto.png" width="120" alt="QR Pública do Porto"><br><sub>Pública do Porto</sub></td>
</tr>
<tr>
<td align="center"><img src="docs/qr/zona-5-flup.png" width="120" alt="QR FLUP"><br><sub>FLUP</sub></td>
<td align="center"><img src="docs/qr/zona-6-ffup-icbas.png" width="120" alt="QR FFUP-ICBAS"><br><sub>FFUP-ICBAS</sub></td>
<td align="center"><img src="docs/qr/zona-7-municipal-gaia.png" width="120" alt="QR Municipal de Gaia"><br><sub>Municipal de Gaia</sub></td>
<td align="center"><img src="docs/qr/zona-8-ispgaya.png" width="120" alt="QR ISPGaya"><br><sub>ISPGaya</sub></td>
</tr>
</table>

> **Testing the check-in away from the library:** the server only allows it within 150 m. To try it from somewhere else, temporarily raise `RADIO_CHECKIN_METROS` in `src/constantes.php` (for example to `50000`) and set it back to `150` afterwards. The library also has to be open at that time.

> **On a phone you need HTTPS:** browsers only give access to the camera and the location over HTTPS or on `localhost`. Until the server is ready, you can open a tunnel (see below) and regenerate the QR codes with its address: `python docs/qr/generar_qr.py https://your-address`.

### What to try in 5 minutes

1. Sign up with a university email (for example `@unizar.es`) and follow Sito's welcome tour.
2. On the map, tap a library and open its detail: occupancy now and typical hours.
3. Mark it as your favourite (the star): the map will open on it.
4. Check in with its QR code and watch the points ring grow.
5. Create a second account, become friends, share your location and create a group to see the ranking.

---

## Running the project

### Requirements

- [XAMPP](https://www.apachefriends.org/) (PHP 8 and MySQL/MariaDB)
- [Git](https://git-scm.com/)
- A [Mapbox](https://www.mapbox.com/) public access token (free account), for the map
- Optional: Python 3 with `pip install segno`, to regenerate the QR codes

### 1. Get the code

```
git clone https://github.com/930089Luu/StudySpot.git
cd StudySpot
```

### 2. Configure

Copy `config.example.php` to `config.php` and fill in:

- the database user and password (in XAMPP, `root` with an empty password by default);
- the app's address (for example `http://127.0.0.1:8765`);
- the email transport: `archivo` saves emails as files in `storage/correos/` (for development);
- your Mapbox token. Tip: in your Mapbox account, restrict it to `http://127.0.0.1:8765/*` and `http://localhost/*`.

### 3. Create the database

Start **MySQL** from the XAMPP control panel and run:

```
C:\xampp\mysql\bin\mysql.exe -u root --default-character-set=utf8mb4 < database\schema.sql
C:\xampp\mysql\bin\mysql.exe -u root --default-character-set=utf8mb4 < database\datos_ejemplo.sql
C:\xampp\mysql\bin\mysql.exe -u root --default-character-set=utf8mb4 < database\horarios_ejemplo.sql
```

Optional, to see the map and the typical hours with data:

```
C:\xampp\mysql\bin\mysql.exe -u root --default-character-set=utf8mb4 < database\historico_ejemplo.sql
C:\xampp\mysql\bin\mysql.exe -u root --default-character-set=utf8mb4 < database\demo_ocupacion_ahora.sql
```

`demo_ocupacion_ahora.sql` opens sample sessions that expire after 4 hours: run it shortly before showing the app.

If you already have a database from an earlier version, do not delete it: run `schema.sql` again (it only adds what is missing) and the `migracion_*.sql` files you don't have yet, in name order.

### 4. Start the app

From the project folder:

```
C:\xampp\php\php.exe -S 127.0.0.1:8765 -t . router.php
```

Then open **http://127.0.0.1:8765/public/**

Always start it with `router.php`: without it, the PHP server would also serve private folders such as `src/` and `storage/`.

**On a phone (HTTPS):** with the app running, open a Cloudflare tunnel and use the `https://….trycloudflare.com/public/` address it prints (it changes every time):

```
cloudflared tunnel --url http://127.0.0.1:8765
```

### 5. Run the tests

With MySQL running and `config.php` in place:

```
C:\xampp\php\php.exe tests\run_tests.php
```

Each test prints `PASS` or `FAIL` and the last line gives the total (**137/137**). The tests create and delete their own data.

---

## Architecture

A layered web application with no hardware: the browser is the only client.

```mermaid
flowchart TB
  A["Phone or desktop browser<br/>camera · location · Mapbox"] --> B["public/<br/>HTML · CSS · JavaScript modules<br/>api.js is the only file that calls fetch"]
  B --> C["api/<br/>one PHP file per endpoint<br/>reads the request, returns JSON and an HTTP code"]
  C --> D["src/<br/>business logic by module<br/>Usuarios · Sesiones · Ocupacion · Amigos · Grupos · Gamificacion · Horarios · Correo"]
  D --> E[("MySQL / MariaDB<br/>prepared statements")]
```

| Layer | Technology |
|---|---|
| Frontend | HTML, CSS, JavaScript (ES modules), Mapbox GL JS, jsQR |
| Backend | PHP on Apache, or the built-in PHP server for development |
| Database | MySQL / MariaDB (XAMPP) |
| Email | PHPMailer (SMTP, or files in development) |
| Tests | PHP scripts with PASS / FAIL output, no external framework |

<details>
<summary><b>Database tables</b></summary>

| Table | Purpose |
|---|---|
| `usuario` | Accounts (student or administrator), password hash, location sharing, favourite library, language and avatar |
| `recuperacion_password` | Recovery links (hashed, single use, expiring) |
| `biblioteca` | Address, coordinates, capacity, adoption factor and time zone |
| `zona` | Zones of each library, each with its QR code |
| `sesion_estudio` | Study sessions (no coordinates) |
| `amistad` | Requests and friendships, one row per pair |
| `bloqueo` | Blocks between users |
| `horario_biblioteca` | Weekly opening hours (7 rows per library) |
| `calendario_especial` | Special periods (exams, holidays), closed or with other hours |
| `grupo` | Groups: name and weekly goal |
| `grupo_miembro` | Members of each group, their role and pending invitations |

</details>

<details>
<summary><b>API endpoints</b></summary>

All endpoints return JSON. Except for sign-up, sign-in and password recovery, they require a session and answer `401` without one.

| Method | Path | What it does |
|---|---|---|
| POST | `/api/registro.php` · `/api/login.php` · `/api/logout.php` | Sign up, sign in and sign out |
| POST | `/api/recuperar.php` · `/api/restablecer.php` | Request and use a recovery link |
| POST | `/api/checkin.php` · `/api/checkout.php` | Start (QR + location) and end a session |
| GET | `/api/sesion.php` | Active session, if any |
| GET | `/api/ocupacion.php` | Occupancy and status (open or closed) of all libraries |
| GET | `/api/biblioteca.php?id=` | Detail: address, today's hours and occupancy |
| GET | `/api/franjas.php?biblioteca=&dia=` | Typical occupancy by hour |
| GET | `/api/mapa.php` | Public Mapbox token |
| GET · POST | `/api/favorita.php` | Favourite library |
| GET · POST | `/api/perfil.php` · `/api/usuario.php?id=` | Your profile (and avatar) and a friend's |
| GET · POST | `/api/amigos.php` · `/api/solicitudes.php` | Friends (and where they study, if they share it) and requests |
| GET · POST | `/api/visibilidad.php` · `/api/bloqueos.php` | Location sharing and blocked people |
| GET · POST | `/api/grupos.php` | Your groups and invitations; create, invite, accept, edit, leave |
| GET | `/api/ranking.php?grupo=` | Weekly ranking and goal of one of your groups |
| GET · POST | `/api/cuenta.php` · `/api/mis-datos.php` | Account settings, deleting it and downloading your data |
| GET · POST | `/api/horarios.php` | Opening hours and special periods (administrators only) |

Errors use the usual HTTP codes: `400` invalid data, `401` no session, `403` not allowed, `404` not found, `409` conflict.

</details>

<details>
<summary><b>Project structure</b></summary>

```
StudySpot/
├── public/            Pages, CSS, JavaScript modules and images (all the browser sees)
│   ├── css/           tokens.css · base.css · components.css · ios.css
│   ├── js/            api.js (the only fetch), one module per screen, i18n.js (translations)
│   │   └── vendor/    jsQR and DiceBear Toon Head
│   └── img/           Logo and Sito
├── api/               One PHP file per endpoint
├── src/               Business logic by module
│   ├── constantes.php Business constants (single source of truth)
│   ├── Usuarios/  Sesiones/  Ocupacion/  Amigos/  Grupos/  Gamificacion/  Horarios/  Correo/
│   └── Database/      PDO connection
├── database/          schema.sql, sample data and migrations
├── tests/             Automatic tests and run_tests.php
├── docs/              README screenshots and the zones' QR codes
├── lib/PHPMailer/     Third-party library (LGPL), not modified
├── router.php         Router for the development server
└── config.example.php Configuration template, without secrets
```

</details>

---

## Non-functional requirements

| ID | Requirement | Status |
|---|---|---|
| NF01 | Check-in in 3 taps or fewer | ✅ 2 taps with camera access already granted (measured on a phone) |
| NF02 | Map in under 3 s, data no older than 60 s | ✅ The library screen refreshes every 60 s |
| NF03 | Encrypted passwords and all communication over HTTPS | Passwords ✅ · HTTPS when we move to the server |
| NF04 | Location only for accepted friends, off by default and withdrawable | ✅ |
| NF05 | Recent Chrome and Safari, without installing anything | ✅ Chrome (desktop and mobile) and Safari on iPhone |
| NF06 | Reliability next to the occupancy percentage | ✅ |
| NF07 | Phone coordinates only used for validation, never stored | ✅ |
| NF08 | Queries with prepared statements | ✅ Automatic test T145 |
| NF09 | Administration endpoints for administrators only | ✅ Tests T85–T86 (a student gets 403) |

## Roadmap

| Sprint | Focus | Status |
|---|---|---|
| Sprint 0 | Discovery: state of the art and project idea | ✅ |
| Sprint 1 | Analysis and planning: user stories, data model, architecture, wireframes | ✅ |
| Sprint 2 | Coding and testing | ✅ Review on 4 December 2026 |
| Sprint 3 | Move to a server with HTTPS, final delivery and user testing | Planned |

## Team

| Member | Role |
|---|---|
| **Lucía Claver Bolea** | Developer |
| **Miguel Salado Serrano** | Developer |

The Scrum Master role rotates between the two of us.

### Credits

- Avatars: *Toon Head* style by Johan Melin ([CC BY 4.0](https://creativecommons.org/licenses/by/4.0/)), generated with [DiceBear](https://www.dicebear.com/) (MIT), with extra pieces drawn for StudySpot.
- QR reading: [jsQR](https://github.com/cozmo/jsQR) (Apache 2.0) · Email: [PHPMailer](https://github.com/PHPMailer/PHPMailer) (LGPL 2.1) · Maps: [Mapbox GL JS](https://www.mapbox.com/).

<p align="center"><sub>Project for the course <b>Programming Lab [22356]</b> · ISLA Gaia · 2026/2027</sub></p>
