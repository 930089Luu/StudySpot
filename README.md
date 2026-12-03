<p align="center">
  <img src="public/img/studyspot-horizontal-color.png" alt="StudySpot" height="72">
</p>

<p align="center">
  <strong>Mira lo llena que está la biblioteca antes de salir de casa, y dónde estudian tus amigos.</strong><br>
  <em>Check-in con QR · ocupación estimada · amigos · grupos con ranking semanal · horarios</em>
</p>

<p align="center">
  <img src="https://img.shields.io/badge/asignatura-Laboratorio%20de%20Programaci%C3%B3n%20%5B22356%5D-1B2A41" alt="Asignatura">
  <img src="https://img.shields.io/badge/ISLA%20Gaia-2026%2F2027-0F9D8F" alt="ISLA Gaia">
  <img src="https://img.shields.io/badge/estado-Sprint%202-orange" alt="Sprint 2">
  <img src="https://img.shields.io/badge/tests-137%2F137-brightgreen" alt="137 tests">
  <img src="https://img.shields.io/badge/PHP-8-777BB4?logo=php&logoColor=white" alt="PHP">
  <img src="https://img.shields.io/badge/MySQL-MariaDB-4479A1?logo=mysql&logoColor=white" alt="MySQL">
  <img src="https://img.shields.io/badge/Mapbox-GL%20JS-000000?logo=mapbox&logoColor=white" alt="Mapbox">
</p>

---

> **Encontrar sitio para estudiar no debería depender de la suerte.** En época de exámenes muchos estudiantes cruzan la ciudad para llegar a una biblioteca llena. StudySpot les dice antes de salir cómo de llena está cada una, a qué horas suele estar tranquila y qué amigos están estudiando allí.

## Cómo funciona

<table>
<tr>
<td width="50%" valign="top">

**Al llegar**, el estudiante escanea el QR de su zona de la biblioteca y empieza una sesión de estudio. **Al irse**, la termina (o se cierra sola a las 4 horas).

</td>
<td width="50%" valign="top">

**Con esas sesiones**, la app estima la ocupación de cada biblioteca en tiempo real y calcula las horas típicas de cada día. No hace falta ningún sensor: solo un navegador.

</td>
</tr>
</table>

<table>
<tr>
<th align="center">🗺️ Mapa</th>
<th align="center">📊 Ocupación</th>
<th align="center">📷 Check-in</th>
</tr>
<tr>
<td align="center">Bibliotecas de Oporto y Gaia<br>Vista 3D · favorita primero<br>Amigos que estudian allí</td>
<td align="center">Porcentaje estimado ahora<br>Indicador de fiabilidad<br>Horas típicas por día</td>
<td align="center">QR de la zona<br>Solo a menos de 150 m<br>Abierta o cerrada</td>
</tr>
<tr>
<th align="center">⭐ Puntos</th>
<th align="center">👥 Amigos y grupos</th>
<th align="center">🔒 Privacidad</th>
</tr>
<tr>
<td align="center">1 punto cada 15 min<br>Hasta 16 por sesión<br>Total en el perfil</td>
<td align="center">Solicitudes y bloqueo<br>Varios grupos por persona<br>Podio y objetivo semanal</td>
<td align="center">Ubicación nunca guardada<br>Compartir es opcional<br>Descarga o borra tus datos</td>
</tr>
</table>

---

## Recorrido por la app

> Las capturas son del móvil (390 px) con datos de prueba: las personas y la ocupación no son reales.

### Bienvenida con Sito

<table>
<tr>
<td width="62%" valign="top">

La primera vez que se abre la app, **Sito** (la mascota: una chincheta del mapa con el anillo de puntos) enseña StudySpot en menos de un minuto.

Cada paso usa un trozo real de la interfaz que se puede tocar: elegir una biblioteca de la lista, ver cómo se escanea el QR, cómo crece el anillo de puntos y qué se puede hacer con los amigos. Se puede omitir en cualquier momento.

</td>
<td width="38%" align="center"><img src="docs/capturas/bienvenida.png" width="240" alt="Bienvenida con Sito"></td>
</tr>
</table>

### Mapa de bibliotecas

<table>
<tr>
<td width="38%" align="center"><img src="docs/capturas/mapa.png" width="240" alt="Mapa 3D con el anillo de ocupación de la ISLA y los amigos que estudian allí"></td>
<td width="62%" valign="top">

El mapa abre en la **biblioteca favorita**, en 3D. Cada biblioteca es un **anillo con su porcentaje de ocupación**, en verde, naranja o rojo según lo llena que esté (gris y con "–" si está cerrada).

Junto al anillo salen las **caras de los amigos** que están estudiando allí ahora mismo, solo si han decidido compartirlo.

El botón **"He llegado"** abre el check-in, y el avatar de abajo lleva al perfil.

</td>
</tr>
<tr>
<td width="38%" align="center"><img src="docs/capturas/mapa-lista.png" width="240" alt="Lista de bibliotecas ordenada por ocupación"></td>
<td width="62%" valign="top">

Al subir el panel aparece la **lista de bibliotecas**: la favorita primero y después de más vacía a más llena, con su estado y la fiabilidad del dato. Hay un **buscador** por nombre.

</td>
</tr>
</table>

### Detalle de una biblioteca

<table>
<tr>
<td width="62%" valign="top">

Arriba, la **ocupación de ahora**, si está **abierta o cerrada** y a qué hora cierra o abre (en la hora local de la biblioteca). Se actualiza sola cada 60 segundos.

Debajo, la **ocupación típica** de cada día de la semana por horas, con la hora más llena y la más tranquila. También aparecen la fiabilidad y la dirección. Los horarios y los días especiales (exámenes, festivos) los gestionan los administradores. Desde aquí se marca la **biblioteca favorita** (la estrella).

</td>
<td width="38%" align="center"><img src="docs/capturas/biblioteca.png" width="240" alt="Detalle de la biblioteca ISLA Gaia"></td>
</tr>
</table>

**Cómo se estima la ocupación.** No es un recuento con sensores, sino una estimación a partir de las sesiones activas:

```
personas estimadas = sesiones activas ÷ factor de adopción
ocupación (%)      = personas estimadas ÷ aforo de la biblioteca
```

El **factor de adopción** es la parte de los estudiantes que usa la app (se calibra con recuentos a mano). Como es una estimación, cada dato lleva su **fiabilidad**:

| Usuarios activos | Fiabilidad |
|---|---|
| menos de 5 | Baja |
| de 5 a 14 | Media |
| 15 o más | Alta |

Las horas típicas se calculan con la **ley de Little** (L = λ·W): llegadas por hora × duración media de las sesiones, con las semanas anteriores.

### Check-in y sesión de estudio

<table>
<tr>
<td width="38%" align="center"><img src="docs/capturas/sesion-activa.png" width="240" alt="Sesión de estudio activa con el anillo de 16 puntos"></td>
<td width="62%" valign="top">

**"He llegado"** abre la cámara para leer el **QR de la zona**. El servidor comprueba que el móvil está **a menos de 150 m** de la biblioteca y que está **abierta**. Las coordenadas solo se usan para esa comprobación: **no se guardan**.

Durante la sesión se ve el **anillo de 16 trozos**, uno por punto: se gana **1 punto cada 15 minutos, hasta 16** (4 horas). También aparece cuánto falta para el siguiente punto y **quién está estudiando contigo** en la misma biblioteca.

La sesión termina con **"Terminar sesión"** o sola a las 4 horas.

</td>
</tr>
</table>

### Amigos

<table>
<tr>
<td width="62%" valign="top">

En **Social → Amigos** están las **solicitudes** (aceptar o rechazar) y la lista de amigos, con la biblioteca donde estudia cada uno si lo comparte.

Las amistades se piden por el **correo de la universidad**. Se puede **bloquear** a alguien: deja de ser tu amigo y ya no te llegan sus solicitudes (sin que se entere).

Tocando a un amigo se ve su perfil: avatar, nombre y puntos, y desde ahí se le puede bloquear.

</td>
<td width="38%" align="center"><img src="docs/capturas/social-amigos.png" width="240" alt="Amigos y solicitudes"></td>
</tr>
</table>

### Grupos y ranking semanal

<table>
<tr>
<td width="38%" align="center"><img src="docs/capturas/grupo.png" width="240" alt="Grupo con el podio y la clasificación de la semana"></td>
<td width="62%" valign="top">

Cada persona puede estar en **varios grupos** (la clase, los amigos del cole, un compañero de estudio…). Se entra **por invitación** y solo entre amigos.

Cada grupo tiene su **ranking de lunes a domingo**: un **podio** con los tres primeros, la **clasificación** (tú resaltada) y un **objetivo semanal común** con un tramo de color por persona. El objetivo lo ajusta cada grupo (de 1 a 2000 puntos; 40 al crearlo).

El cargo de **administrador** se puede pasar a otra persona y siempre hay al menos uno.

</td>
</tr>
</table>

### Perfil, avatar y ajustes

<table>
<tr>
<td width="50%" align="center"><img src="docs/capturas/avatar.png" width="240" alt="Editor de avatar"><br><sub><b>Avatar</b>: o tus iniciales</sub></td>
<td width="50%" align="center"><img src="docs/capturas/ajustes.png" width="240" alt="Ajustes"><br><sub><b>Ajustes</b></sub></td>
</tr>
</table>

- **Avatar** personalizable: piel, peinado, color de pelo y de ojos, gafas, gorro, pendientes, pecas… o tus iniciales si prefieres.
- **Ajustes**: nombre, contraseña, **idioma** (español, inglés y portugués), **apariencia** (automática, clara u oscura), **compartir dónde estudio** y personas bloqueadas.
- **Tus datos (RGPD)**: descargar todos tus datos o **borrar la cuenta** con todo lo suyo. Hay una página legal y de privacidad.
- Si se olvida la contraseña, se recupera **por correo** con un enlace de un solo uso.

---

## Privacidad desde el diseño

- La ubicación de un amigo solo se ve si la amistad está aceptada **y** esa persona decide compartirla (desactivado al principio, se puede quitar cuando quiera). Solo se muestra **en qué biblioteca está**, nunca dónde exactamente.
- Las coordenadas del móvil se usan para validar el check-in y **no se guardan** en la base de datos.
- Las contraseñas se guardan con hash. Los enlaces de recuperación se guardan solo como hash SHA-256 y sirven una vez.
- Todas las consultas usan **sentencias preparadas** (PDO); hay un test de inyección SQL en el login (T145).
- El token de Mapbox y las credenciales de la base de datos están en `config.php`, que no se sube al repositorio.

---

## Pruébalo

### Códigos QR de las zonas

Los QR de las 8 bibliotecas de ejemplo están en [`docs/qr/`](docs/qr). Se pueden escanear desde la pantalla con el lector de la propia app ("He llegado") o imprimirse.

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

> **Para probar el check-in lejos de la biblioteca:** el servidor solo deja entrar a menos de 150 m. Para probarlo desde otro sitio, sube temporalmente `RADIO_CHECKIN_METROS` en `src/constantes.php` (por ejemplo a `50000`) y vuelve a dejarlo en `150`. La biblioteca también tiene que estar abierta a esa hora.

> **Desde el móvil hace falta HTTPS:** el navegador solo da acceso a la cámara y a la ubicación con HTTPS o en `localhost`. Para probarlo en el móvil se puede abrir un túnel (ver más abajo) y regenerar los QR con esa dirección: `python docs/qr/generar_qr.py https://tu-direccion`.

### Qué ver en 5 minutos

1. Regístrate con un correo de universidad (por ejemplo `@unizar.es`) y sigue la bienvenida de Sito.
2. En el mapa, toca una biblioteca y abre su detalle: ocupación de ahora y horas típicas.
3. Márcala como favorita (la estrella): el mapa abrirá en ella.
4. Haz check-in con su QR y mira cómo avanza el anillo de puntos.
5. Crea una segunda cuenta, haceos amigos, compartid ubicación y cread un grupo para ver el ranking.

---

## Cómo ejecutarlo

### Requisitos

- [XAMPP](https://www.apachefriends.org/) (PHP 8 y MySQL/MariaDB)
- [Git](https://git-scm.com/)
- Un token público de [Mapbox](https://www.mapbox.com/) (cuenta gratuita) para el mapa
- Opcional: Python 3 con `pip install segno` para regenerar los QR

### 1. Descargar el código

```
git clone https://github.com/930089Luu/StudySpot.git
cd StudySpot
```

### 2. Configurar

Copia `config.example.php` a `config.php` y rellena:

- usuario y contraseña de la base de datos (en XAMPP, por defecto `root` sin contraseña);
- la dirección de la app (por ejemplo `http://127.0.0.1:8765`);
- el envío de correo: `archivo` guarda los correos como ficheros en `storage/correos/` (para desarrollo);
- tu token de Mapbox. Consejo: en tu cuenta de Mapbox, limítalo a `http://127.0.0.1:8765/*` y `http://localhost/*`.

### 3. Crear la base de datos

Arranca **MySQL** desde el panel de XAMPP y ejecuta:

```
C:\xampp\mysql\bin\mysql.exe -u root --default-character-set=utf8mb4 < database\schema.sql
C:\xampp\mysql\bin\mysql.exe -u root --default-character-set=utf8mb4 < database\datos_ejemplo.sql
C:\xampp\mysql\bin\mysql.exe -u root --default-character-set=utf8mb4 < database\horarios_ejemplo.sql
```

Opcional, para ver el mapa y las horas típicas con datos:

```
C:\xampp\mysql\bin\mysql.exe -u root --default-character-set=utf8mb4 < database\historico_ejemplo.sql
C:\xampp\mysql\bin\mysql.exe -u root --default-character-set=utf8mb4 < database\demo_ocupacion_ahora.sql
```

`demo_ocupacion_ahora.sql` abre sesiones de ejemplo que caducan a las 4 horas: ejecútalo poco antes de enseñarlo.

Si ya tenías la base de datos de una versión anterior, no la borres: vuelve a ejecutar `schema.sql` (solo añade lo que falta) y los `migracion_*.sql` que no tengas, por orden de nombre.

### 4. Arrancar la app

Desde la carpeta del proyecto:

```
C:\xampp\php\php.exe -S 127.0.0.1:8765 -t . router.php
```

Y abre **http://127.0.0.1:8765/public/**

Arranca siempre con `router.php`: sin él, el servidor de PHP serviría también carpetas privadas como `src/` y `storage/`.

**En el móvil (HTTPS):** con la app arrancada, abre un túnel de Cloudflare y usa la dirección `https://….trycloudflare.com/public/` que te da (cambia cada vez):

```
cloudflared tunnel --url http://127.0.0.1:8765
```

### 5. Pasar los tests

Con MySQL arrancado y `config.php` en su sitio:

```
C:\xampp\php\php.exe tests\run_tests.php
```

Cada test escribe `PASS` o `FAIL` y la última línea da el total (**137/137**). Los tests crean y borran sus propios datos.

---

## Arquitectura

Aplicación web por capas, sin hardware: el navegador es el único cliente.

```mermaid
flowchart TB
  A["Navegador del móvil o del ordenador<br/>cámara · ubicación · Mapbox"] --> B["public/<br/>HTML · CSS · módulos JavaScript<br/>api.js es el único que hace fetch"]
  B --> C["api/<br/>un archivo PHP por endpoint<br/>lee la petición y devuelve JSON con su código HTTP"]
  C --> D["src/<br/>lógica de negocio por módulos<br/>Usuarios · Sesiones · Ocupacion · Amigos · Grupos · Gamificacion · Horarios · Correo"]
  D --> E[("MySQL / MariaDB<br/>sentencias preparadas")]
```

| Capa | Tecnología |
|---|---|
| Interfaz | HTML, CSS, JavaScript (módulos ES), Mapbox GL JS, jsQR |
| Servidor | PHP en Apache, o el servidor de PHP para desarrollo |
| Base de datos | MySQL / MariaDB (XAMPP) |
| Correo | PHPMailer (SMTP, o ficheros en desarrollo) |
| Tests | Scripts PHP con salida PASS / FAIL, sin framework externo |

<details>
<summary><b>Tablas de la base de datos</b></summary>

| Tabla | Para qué |
|---|---|
| `usuario` | Cuentas (estudiante o administrador), hash de la contraseña, compartir ubicación, favorita, idioma y avatar |
| `recuperacion_password` | Enlaces de recuperación (con hash, de un solo uso, caducan) |
| `biblioteca` | Dirección, coordenadas, aforo, factor de adopción y zona horaria |
| `zona` | Zonas de cada biblioteca, cada una con su QR |
| `sesion_estudio` | Sesiones de estudio (sin coordenadas) |
| `amistad` | Solicitudes y amistades, una fila por pareja |
| `bloqueo` | Bloqueos entre usuarios |
| `horario_biblioteca` | Horario semanal (7 filas por biblioteca) |
| `calendario_especial` | Periodos especiales (exámenes, festivos), cerrados o con otro horario |
| `grupo` | Grupos: nombre y objetivo semanal |
| `grupo_miembro` | Personas de cada grupo, su cargo e invitaciones pendientes |

</details>

<details>
<summary><b>Endpoints de la API</b></summary>

Todos devuelven JSON. Salvo el registro, el inicio de sesión y la recuperación de contraseña, piden sesión iniciada y responden `401` sin ella.

| Método | Ruta | Qué hace |
|---|---|---|
| POST | `/api/registro.php` · `/api/login.php` · `/api/logout.php` | Crear cuenta, entrar y salir |
| POST | `/api/recuperar.php` · `/api/restablecer.php` | Pedir y usar el enlace de recuperación |
| POST | `/api/checkin.php` · `/api/checkout.php` | Empezar (QR + ubicación) y terminar una sesión |
| GET | `/api/sesion.php` | Sesión activa, si la hay |
| GET | `/api/ocupacion.php` | Ocupación y estado (abierta o cerrada) de todas las bibliotecas |
| GET | `/api/biblioteca.php?id=` | Detalle: dirección, horario de hoy y ocupación |
| GET | `/api/franjas.php?biblioteca=&dia=` | Ocupación típica por horas |
| GET | `/api/mapa.php` | Token público de Mapbox |
| GET · POST | `/api/favorita.php` | Biblioteca favorita |
| GET · POST | `/api/perfil.php` · `/api/usuario.php?id=` | Tu perfil (y avatar) y el de un amigo |
| GET · POST | `/api/amigos.php` · `/api/solicitudes.php` | Amigos (y dónde estudian, si lo comparten) y solicitudes |
| GET · POST | `/api/visibilidad.php` · `/api/bloqueos.php` | Compartir ubicación y personas bloqueadas |
| GET · POST | `/api/grupos.php` | Tus grupos e invitaciones; crear, invitar, aceptar, editar, salir |
| GET | `/api/ranking.php?grupo=` | Ranking semanal y objetivo de uno de tus grupos |
| GET · POST | `/api/cuenta.php` · `/api/mis-datos.php` | Ajustes de la cuenta, borrarla y descargar tus datos |
| GET · POST | `/api/horarios.php` | Horarios y periodos especiales (solo administradores) |

Errores con los códigos habituales: `400` datos no válidos, `401` sin sesión, `403` no permitido, `404` no existe, `409` conflicto.

</details>

<details>
<summary><b>Estructura del proyecto</b></summary>

```
StudySpot/
├── public/            Páginas, CSS, módulos JavaScript e imágenes (lo único que ve el navegador)
│   ├── css/           tokens.css · base.css · components.css · ios.css
│   ├── js/            api.js (el único fetch), un módulo por pantalla, i18n.js (traducciones)
│   │   └── vendor/    jsQR y DiceBear Toon Head
│   └── img/           Logo y Sito
├── api/               Un archivo PHP por endpoint
├── src/               Lógica de negocio por módulos
│   ├── constantes.php Constantes de negocio (único sitio)
│   ├── Usuarios/  Sesiones/  Ocupacion/  Amigos/  Grupos/  Gamificacion/  Horarios/  Correo/
│   └── Database/      Conexión PDO
├── database/          schema.sql, datos de ejemplo y migraciones
├── tests/             Tests automáticos y run_tests.php
├── docs/              Capturas del README y QR de las zonas
├── lib/PHPMailer/     Librería de terceros (LGPL), sin modificar
├── router.php         Router para el servidor de desarrollo
└── config.example.php Plantilla de configuración, sin secretos
```

</details>

---

## Requisitos no funcionales

| ID | Requisito | Estado |
|---|---|---|
| NF01 | Check-in en 3 toques o menos | ✅ 2 toques con la cámara ya permitida (medido en móvil) |
| NF02 | Mapa en menos de 3 s, datos de hace menos de 60 s | ✅ El detalle se actualiza cada 60 s |
| NF03 | Contraseñas cifradas y todo por HTTPS | Contraseñas ✅ · HTTPS pendiente del despliegue |
| NF04 | Ubicación solo para amigos aceptados, desactivada al principio y revocable | ✅ |
| NF05 | Chrome y Safari recientes, sin instalar nada | ✅ Chrome (ordenador y móvil) y Safari en iPhone |
| NF06 | Fiabilidad junto al porcentaje de ocupación | ✅ |
| NF07 | Coordenadas del móvil solo para validar, sin guardarse | ✅ |
| NF08 | Consultas con sentencias preparadas | ✅ Test automático T145 |
| NF09 | Endpoints de administración solo para administradores | ✅ Tests T85–T86 (un estudiante recibe 403) |

## Hoja de ruta

| Sprint | Contenido | Estado |
|---|---|---|
| Sprint 0 | Descubrimiento: estado del arte e idea | ✅ |
| Sprint 1 | Análisis y planificación: historias de usuario, modelo de datos, arquitectura, wireframes | ✅ |
| Sprint 2 | Programación y tests | ✅ Revisión el 4 de diciembre de 2026 |
| Sprint 3 | Despliegue y pruebas con usuarios | Planificado |

## Equipo

| Persona | Rol |
|---|---|
| **Lucía Claver Bolea** | Desarrolladora |
| **Miguel Salado Serrano** | Desarrollador |

El rol de Scrum Master rota entre los dos.

### Créditos

- Avatares: estilo *Toon Head* de Johan Melin ([CC BY 4.0](https://creativecommons.org/licenses/by/4.0/)), generado con [DiceBear](https://www.dicebear.com/) (MIT), con piezas extra dibujadas para StudySpot.
- Lectura de QR: [jsQR](https://github.com/cozmo/jsQR) (Apache 2.0) · Correo: [PHPMailer](https://github.com/PHPMailer/PHPMailer) (LGPL 2.1) · Mapas: [Mapbox GL JS](https://www.mapbox.com/).

<p align="center"><sub>Proyecto de la asignatura <b>Laboratorio de Programación [22356]</b> · ISLA Gaia · 2026/2027</sub></p>
