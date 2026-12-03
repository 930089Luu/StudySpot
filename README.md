<div align="center">

<img src="public/img/studyspot-horizontal-color.png" alt="StudySpot" width="420">

**Know how busy the library is before you leave home, and see where your friends are studying.**

*QR check-in · occupancy estimate · friends · groups and weekly ranking · points · opening hours*

![Course](https://img.shields.io/badge/course-Programming%20Lab%20%5B22356%5D-1B2A41)
![University](https://img.shields.io/badge/ISLA%20Gaia-2026%2F2027-0F9D8F)
![Status](https://img.shields.io/badge/status-Sprint%202%20%C2%B7%20in%20progress-orange)
![PHP](https://img.shields.io/badge/PHP-backend-777BB4?logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-database-4479A1?logo=mysql&logoColor=white)
![JavaScript](https://img.shields.io/badge/JavaScript-frontend-F7DF1E?logo=javascript&logoColor=black)
![Mapbox](https://img.shields.io/badge/Mapbox-maps-000000?logo=mapbox&logoColor=white)

</div>

---

> **Finding a free desk shouldn't depend on luck.** StudySpot is a web app for university students. When they arrive at the library they scan the QR code of their zone, and when they leave the session ends. With those records, anyone can see how full each library is, at what times it is usually quiet and which friends are studying.

## Screenshots

<table>
  <tr>
    <td align="center"><img src="docs/capturas/mapa.png" width="220" alt="Map with the occupancy ring of ISLA Gaia and friends studying there"><br><sub><b>Map</b> · occupancy and friends</sub></td>
    <td align="center"><img src="docs/capturas/mapa-lista.png" width="220" alt="Library list ordered by occupancy"><br><sub><b>Libraries</b> · favourite first</sub></td>
    <td align="center"><img src="docs/capturas/biblioteca.png" width="220" alt="Library detail with current occupancy and typical hours"><br><sub><b>Library</b> · now and typical hours</sub></td>
  </tr>
  <tr>
    <td align="center"><img src="docs/capturas/sesion-activa.png" width="220" alt="Active study session with a ring of 16 points"><br><sub><b>Study session</b> · 1 point every 15 min</sub></td>
    <td align="center"><img src="docs/capturas/grupo.png" width="220" alt="Group with weekly podium and ranking"><br><sub><b>Group</b> · weekly podium and ranking</sub></td>
    <td align="center"><img src="docs/capturas/social-amigos.png" width="220" alt="Friends and friend requests"><br><sub><b>Social</b> · friends and requests</sub></td>
  </tr>
  <tr>
    <td align="center"><img src="docs/capturas/avatar.png" width="220" alt="Avatar editor"><br><sub><b>Avatar</b> · customisable</sub></td>
    <td align="center"><img src="docs/capturas/ajustes.png" width="220" alt="Settings: account, language, appearance and privacy"><br><sub><b>Settings</b> · language, appearance, privacy</sub></td>
    <td align="center"><img src="docs/capturas/bienvenida.png" width="220" alt="Welcome tour with Sito, the mascot"><br><sub><b>Welcome</b> · tour with Sito</sub></td>
  </tr>
</table>

<sub>Screenshots from the local development setup (phone size, 390 px) with demo data: the people and the occupancy are not real.</sub>

## Features

| ID | Feature | Priority | Status |
|---|---|---|---|
| US01 | Register and sign in with the institutional email | Must | Done |
| US02 | Check-in with QR (only near the library), check-out and automatic expiry after 4 h | Must | Done |
| US03 | Map with the occupancy of each library and a reliability indicator | Must | Done |
| US04 | Points for each study session (1 point per 15 minutes, up to 16) and total points on the profile | Must | Done |
| US05 | Typical occupancy by hour and day of the week | Should | Done |
| US06 | Friends: requests, voluntary location sharing, blocking | Should | Done |
| US07 | Weekly ranking among friends and a shared weekly goal | Could | Done (extended to groups) |
| US08 | Opening hours and special calendar (exams, holidays), managed by administrators | Could | Done |
| US09 | Password recovery by email | Added in Sprint 2 | Done |

Extras added during Sprint 2:

- **Groups:** each person can be in several groups (class, friends, study partners). Every group has its own weekly ranking with a podium and a shared weekly goal set by its administrators.
- **Social screen** that brings friends and groups together, and **friends on the map** (only those who share their location and are studying right now).
- **Favourite library**, which the map opens on and which comes first in the list.
- **Open or closed status** of each library, in the library's own time zone. Check-in is not allowed while it is closed.
- **Customisable avatar** (or your initials) and an **active session screen** with the points ring and who is studying with you.
- **Settings:** name, password, language (Spanish, English, Portuguese), light or dark appearance, location sharing and blocked people.
- **Your data (GDPR):** download all your data or delete your account, plus a legal and privacy page.
- **Welcome tour** with Sito, the mascot, the first time the app is opened.

## How occupancy is estimated

The occupancy estimate is **not** a sensor count. It uses the active study sessions:

```
people estimated = active sessions ÷ adoption factor
occupancy (%)    = people estimated ÷ library capacity
```

The **adoption factor** is the fraction of students who use the app (calibrated with manual head counts). Because it is an estimate, every value comes with a **reliability indicator** based on the number of active users (low below 5, medium from 5 to 14, high from 15).

Typical time slots use **Little's law** (L = λW) on the sessions of previous weeks.

## Privacy by design

- Friends can see each other's location only if both sides accept the friendship **and** the person chooses to share it. The option is off by default.
- The phone's coordinates are used to validate the check-in and are **never stored** in the database.
- Passwords are stored as hashes. Password-recovery tokens are stored only as SHA-256 hashes and can be used once.
- All database access uses prepared statements (PDO).
- Mapbox token and database credentials live in `config.php`, which is not committed.

## Architecture

A layered web application with no hardware dependency. The browser is the only client.

```mermaid
flowchart TB
  A["Mobile or desktop browser<br/>camera · geolocation · Mapbox"] --> B["public/<br/>HTML · CSS · JavaScript modules<br/>api.js is the only file that calls fetch"]
  B --> C["api/<br/>one PHP file per endpoint<br/>reads the request, returns JSON and an HTTP code"]
  C --> D["src/<br/>business logic by module<br/>Usuarios · Sesiones · Ocupacion · Amigos · Grupos · Gamificacion · Horarios · Correo"]
  D --> E[("MySQL / MariaDB<br/>prepared statements")]
```

### Main tables

| Table | Purpose |
|---|---|
| `usuario` | Accounts (student or administrator), password hash, sharing switch, favourite library, language and avatar |
| `recuperacion_password` | Password-recovery tokens (hashed, single use, expiring) |
| `biblioteca` | Libraries: address, coordinates, capacity, adoption factor, time zone |
| `zona` | Zones of each library, each with its printed QR token |
| `sesion_estudio` | Study sessions (no coordinates stored) |
| `amistad` | Friend requests and friendships, one row per pair |
| `bloqueo` | Blocks between users |
| `grupo` | Groups: name and weekly goal |
| `grupo_miembro` | Members of each group, their role (administrator or member) and pending invitations |
| `horario_biblioteca` | Weekly opening hours (7 rows per library) |
| `calendario_especial` | Special periods (exams, holidays) with closed or reduced hours |

## Tech stack

| Layer | Technology |
|---|---|
| Frontend | HTML, CSS, JavaScript (ES modules), Mapbox GL JS, jsQR (QR reading) |
| Backend | PHP on Apache (or the built-in PHP server for development) |
| Database | MySQL / MariaDB (XAMPP) |
| Email | PHPMailer (SMTP, or saved files in development mode) |
| Tests | Plain PHP scripts with PASS / FAIL output, no external framework |

## Project structure

```
StudySpot/
├── public/                 Web pages, CSS, JavaScript modules and images
│   ├── index.html · registro.html · recuperar.html · restablecer.html   Sign-in and account pages
│   ├── bienvenida.html     Welcome tour with Sito (first visit)
│   ├── inicio.html (map) · biblioteca.html · checkin.html (QR and active session)
│   ├── social.html · grupo.html · usuario.html   Friends, groups and a friend's profile
│   ├── perfil.html · ajustes.html · avatar.html · legal.html · admin.html
│   ├── amigos.html · ranking.html   Old addresses, they redirect to social.html
│   ├── css/                tokens.css · base.css · components.css · ios.css
│   └── js/                 api.js (the only fetch), one module per screen, i18n.js (translations)
│       └── vendor/         jsQR (Apache 2.0) and DiceBear Toon Head (CC BY 4.0)
├── api/                    One PHP file per endpoint (see below)
├── src/                    Business logic by module
│   ├── constantes.php      Business constants (the single source of truth)
│   ├── Database/           PDO connection
│   ├── Usuarios/           Registration, sign-in, password recovery, avatar, account and GDPR
│   ├── Sesiones/           Check-in and check-out, expiry, distance (haversine)
│   ├── Ocupacion/          Occupancy estimate and reliability
│   ├── Amigos/             Friend requests, blocking, contact profile
│   ├── Grupos/             Groups, members, invitations and administrators
│   ├── Gamificacion/       Points, profile, weekly ranking
│   ├── Horarios/           Opening hours and special periods
│   └── Correo/             Email sending and templates
├── database/
│   ├── schema.sql          Creates the studyspot database and all tables
│   ├── datos_ejemplo.sql   Sample libraries and zones
│   ├── horarios_ejemplo.sql    Sample opening hours and special periods
│   ├── historico_ejemplo.sql   Demo history (optional)
│   ├── demo_ocupacion_ahora.sql   Demo occupancy for right now (expires after 4 h)
│   └── migracion_*.sql     Upgrades for databases created before a change
├── docs/capturas/          Screenshots used in this README
├── tests/                  Automatic tests and the runner (run_tests.php)
│                           rnf_seguridad.php covers the SQL injection test (NF08)
├── lib/PHPMailer/          Third-party library (LGPL), not modified
├── router.php              Development router (see Running the project)
├── config.example.php      Configuration template, without secrets
└── config.php              Your local configuration (not committed)
```

## API endpoints

All endpoints return JSON. Except for registration and sign-in, they require an active session and answer `401` without one.

| Method | Path | What it does |
|---|---|---|
| POST | `/api/registro.php` | Create an account |
| POST | `/api/login.php` | Sign in |
| POST | `/api/logout.php` | Sign out and end the active session |
| POST | `/api/recuperar.php` · `/api/restablecer.php` | Request and use a password-recovery link |
| POST | `/api/checkin.php` | Start a study session with the QR token and the location |
| POST | `/api/checkout.php` | End the session and award points |
| GET | `/api/sesion.php` | Active session, if any |
| GET | `/api/ocupacion.php` | Occupancy and open or closed status of all libraries |
| GET | `/api/mapa.php` | Public Mapbox token for the map (it lives only in `config.php`) |
| GET | `/api/biblioteca.php?id=` | Library detail: address, today's hours, occupancy |
| GET | `/api/franjas.php?biblioteca=&dia=` | Typical occupancy by hour |
| GET · POST | `/api/perfil.php` · `/api/usuario.php?id=` | Own profile (and avatar) and profile of a friend |
| GET · POST | `/api/favorita.php` | Favourite library |
| GET · POST | `/api/cuenta.php` | Name, password, language, appearance and account deletion |
| GET | `/api/mis-datos.php` | Download all your data (GDPR) |
| GET · POST | `/api/amigos.php` · `/api/solicitudes.php` | Friends (with the library where each one is studying, if they share it) and friend requests |
| GET · POST | `/api/visibilidad.php` | Location-sharing switch |
| GET · POST | `/api/bloqueos.php` | Blocked users |
| GET · POST | `/api/grupos.php` | Your groups and invitations; create, invite, accept, edit, leave |
| GET | `/api/ranking.php?grupo=` | Weekly ranking and goal of one of your groups |
| GET · POST | `/api/horarios.php` | Opening hours and special periods (administrators only) |

Errors use the usual HTTP codes: `400` invalid data, `401` no session, `403` not allowed, `404` not found, `409` conflict.

## Getting started

### Requirements

- [XAMPP](https://www.apachefriends.org/) (PHP and MySQL/MariaDB)
- [Git](https://git-scm.com/)
- A [Mapbox](https://www.mapbox.com/) public access token (free account), for the map

### 1. Get the code

```
git clone https://github.com/930089Luu/StudySpot.git
cd StudySpot
```

### 2. Configure

Copy `config.example.php` to `config.php` and fill in:

- the database user and password (by default in XAMPP: `root` with an empty password),
- the public URL of the app (for example `http://127.0.0.1:8765`),
- the email transport (`archivo` saves emails as files in `storage/correos/`; use it while developing),
- your Mapbox token. Tip: in your Mapbox account, restrict the token to `http://127.0.0.1:8765/*` and `http://localhost/*`, so it only works from your local setup.

### 3. Create the database

Start **MySQL** from the XAMPP control panel, then run:

```
C:\xampp\mysql\bin\mysql.exe -u root --default-character-set=utf8mb4 < database\schema.sql
C:\xampp\mysql\bin\mysql.exe -u root --default-character-set=utf8mb4 < database\datos_ejemplo.sql
C:\xampp\mysql\bin\mysql.exe -u root --default-character-set=utf8mb4 < database\horarios_ejemplo.sql
```

Optional, to see the map and the typical hours with demo data: `historico_ejemplo.sql` and then `demo_ocupacion_ahora.sql` (its sessions expire after 4 hours).

If you already had a database from an earlier version, do not recreate it. Run `schema.sql` again (it only adds the missing tables and columns, it does not delete anything) and apply the `migracion_*.sql` files you are missing, in the order of their names.

### 4. Run the app

From the project folder:

```
C:\xampp\php\php.exe -S 127.0.0.1:8765 -t . router.php
```

Then open `http://127.0.0.1:8765/public/index.html`.

Always start the server with `router.php`. Without it, the built-in PHP server would also serve private folders such as `src/` and `storage/`.

### 5. Run the tests

With MySQL running and `config.php` in place:

```
C:\xampp\php\php.exe tests\run_tests.php
```

Every test should print `PASS`, and the last line gives the total. The test runner creates and deletes its own data.

## Known limitations

- **Check-in from a phone needs HTTPS.** Browsers only give access to the camera and the location over HTTPS or on `localhost`. Testing check-in from a phone requires an HTTPS address; this is being solved for the demonstration.
- **Camera permission.** The QR scanner needs camera access. If it is blocked, the app asks you to enable it in the browser settings and then press "Activar cámara" (on iPhone: Ajustes > Safari > Cámara). Counting that button, check-in takes 3 taps in that case, and 2 when the permission is already granted.
- **Occupancy is an estimate.** Values depend on how many students use the app, so they are less reliable when few users are active. The app shows this with the reliability indicator.
- **Demo data.** The sample libraries and history are for demonstration. Real opening hours and capacities must be checked before using the app with real students.

## Non-functional requirements

| ID | Requirement | Status |
|---|---|---|
| NF01 | Check-in in 3 taps or fewer | Met (2 taps with camera access, measured on a phone) |
| NF02 | Map in under 3 seconds, with data no older than 60 seconds | Met (measured on a phone; the library screen refreshes every 60 s) |
| NF03 | Passwords encrypted and all communication over HTTPS | Passwords: met. HTTPS: pending deployment |
| NF04 | Location visible only to accepted friends, off by default, withdrawable | Met |
| NF05 | Recent Chrome and Safari, without installing anything | Met (Chrome desktop and mobile, Safari on iPhone) |
| NF06 | Reliability indicator next to the occupancy percentage | Met |
| NF07 | Phone coordinates used for validation and not stored | Met |
| NF08 | Database queries with prepared statements | Met (automatic test T145) |
| NF09 | Administration endpoints for administrators only | Met (automatic tests T85–T86; students get 403) |

## Roadmap

| Sprint | Focus | Status |
|---|---|---|
| Sprint 0 | Discovery: state of the art and project idea | Done |
| Sprint 1 | Analysis and planning: user stories, data model, architecture, wireframes | Done |
| Sprint 2 | Coding and testing | In progress (review on 4 December 2026) |
| Sprint 3 | Deployment and user testing | Planned |

## Team

| Member | Role |
|---|---|
| **Lucía Claver Bolea** | Developer |
| **Miguel Salado Serrano** | Developer |

### Credits

- Avatars: [DiceBear](https://www.dicebear.com/) *Toon Head* style by Johan Melin, under [CC BY 4.0](https://creativecommons.org/licenses/by/4.0/), generated with DiceBear (MIT), with extra pieces drawn for StudySpot.
- QR reading: [jsQR](https://github.com/cozmo/jsQR) (Apache 2.0). Email: [PHPMailer](https://github.com/PHPMailer/PHPMailer) (LGPL 2.1). Maps: [Mapbox GL JS](https://www.mapbox.com/).

Project for the course **Programming Lab [22356]** · ISLA Gaia · 2026/2027. The Scrum Master role rotates between the two team members.
