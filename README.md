## Acerca del proyecto

Aplicación Laravel con APIs de **Films** (persistidas en BD) y **Planets** (consumo de SWAPI externa), compatible con el formato del proyecto Node.js.

---

## Despliegue del proyecto

### Requisitos previos

- **PHP** >= 8.1
- **Composer**
- **MySQL** u otro gestor compatible
- **Extensiones PHP**: BCMath, Ctype, Fileinfo, JSON, Mbstring, OpenSSL, PDO, Tokenizer, XML, cURL

### Pasos para desplegar

#### 1. Clonar e instalar dependencias

```bash
git clone <url-del-repositorio> example-app
cd example-app
composer install --no-dev --optimize-autoloader
```

#### 2. Configurar variables de entorno

```bash
cp .env.example .env
php artisan key:generate
```

Editar `.env` y configurar al menos:

```env
APP_ENV=production
APP_DEBUG=false
APP_URL=https://tu-dominio.com

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=example_app
DB_USERNAME=usuario
DB_PASSWORD=contraseña
```

#### 3. Migraciones y optimizaciones

```bash
php artisan migrate --force
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

#### 4. Permisos (Linux/macOS)

```bash
chmod -R 775 storage bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache
```

#### 5. Servidor web

- **Apache/Nginx**: apuntar el documento raíz a `public/`
- **PHP built-in**: `php artisan serve`

---

## API - Films y Planets

Base URL: `http://tu-dominio.com/api`

### Films

| Método | Endpoint       | Descripción           |
|--------|----------------|-----------------------|
| GET    | `/films`       | Lista todas las películas |
| GET    | `/films/{id}`  | Obtiene una película por ID |
| POST   | `/films`       | Crea una nueva película |

#### GET /films

**Request:**

```
GET /api/films
```

**Response (200):**

```json
{
  "message": "Lista de películas.",
  "data": [
    {
      "id": 1,
      "titulo": "A New Hope",
      "codigo_episodio": 4,
      "sinopsis": "It is a period of civil war...",
      "director": "George Lucas",
      "productor": "Gary Kurtz, Rick McCallum",
      "fecha_lanzamiento": "1977-05-25",
      "personajes": [],
      "planetas": [],
      "naves_estelares": [],
      "vehiculos": [],
      "especies": [],
      "enlace": "https://swapi.py4e.com/api/films/1/",
      "creado_en": "2025-02-11T12:00:00.000000Z",
      "editado_en": "2025-02-11T12:00:00.000000Z"
    }
  ]
}
```

#### GET /films/{id}

**Request:**

```
GET /api/films/1
```

**Response (200):**

```json
{
  "message": "Informacion de la peliculas",
  "data": {
    "id": 1,
    "titulo": "A New Hope",
    "codigo_episodio": 4,
    "sinopsis": "It is a period of civil war...",
    "director": "George Lucas",
    "productor": "Gary Kurtz, Rick McCallum",
    "fecha_lanzamiento": "1977-05-25",
    "personajes": [],
    "planetas": [],
    "naves_estelares": [],
    "vehiculos": [],
    "especies": [],
    "enlace": "https://swapi.py4e.com/api/films/1/",
    "creado_en": "2025-02-11T12:00:00.000000Z",
    "editado_en": "2025-02-11T12:00:00.000000Z"
  }
}
```

**Response (404):**

```json
{
  "message": "Pelicula no encontrada",
  "data": {}
}
```

#### POST /films

**Request:**

```
POST /api/films
Content-Type: application/json
```

**Body (ejemplo):**

```json
{
  "titulo": "A New Hope",
  "codigo_episodio": 4,
  "sinopsis": "It is a period of civil war. Rebel spaceships, striking from a hidden base...",
  "director": "George Lucas",
  "productor": "Gary Kurtz, Rick McCallum",
  "fecha_lanzamiento": "1977-05-25",
  "personajes": ["https://swapi.py4e.com/api/people/1/"],
  "planetas": ["https://swapi.py4e.com/api/planets/1/"],
  "naves_estelares": [],
  "vehiculos": [],
  "especies": [],
  "enlace": "https://swapi.py4e.com/api/films/1/"
}
```

**Campos obligatorios:** `titulo`, `codigo_episodio`, `sinopsis`, `director`, `productor`, `fecha_lanzamiento`, `enlace`  
**Campos opcionales:** `personajes`, `planetas`, `naves_estelares`, `vehiculos`, `especies` (arrays de URLs)

**Response (200):**

```json
{
  "message": "La pelicula. A New Hope fue registrada.",
  "data": {
    "id": 1,
    "titulo": "A New Hope",
    "codigo_episodio": 4,
    "sinopsis": "It is a period of civil war...",
    "director": "George Lucas",
    "productor": "Gary Kurtz, Rick McCallum",
    "fecha_lanzamiento": "1977-05-25",
    "personajes": ["https://swapi.py4e.com/api/people/1/"],
    "planetas": ["https://swapi.py4e.com/api/planets/1/"],
    "naves_estelares": [],
    "vehiculos": [],
    "especies": [],
    "enlace": "https://swapi.py4e.com/api/films/1/",
    "creado_en": "2025-02-11T12:00:00.000000Z",
    "editado_en": "2025-02-11T12:00:00.000000Z"
  }
}
```

**Response (422 - Error de validación):**

```json
{
  "message": "The titulo field is required. (and 1 more error)",
  "errors": {
    "titulo": ["El título es obligatorio."],
    "fecha_lanzamiento": ["La fecha de lanzamiento es obligatoria."]
  }
}
```

---

### Planets

| Método | Endpoint         | Descripción              |
|--------|------------------|--------------------------|
| GET    | `/planets`       | Lista planetas (SWAPI)   |
| GET    | `/planets/{id}`  | Obtiene un planeta por ID |

#### GET /planets

**Request:**

```
GET /api/planets
```

**Response (200):**

```json
{
  "message": "Listado de planetas",
  "data": [
    {
      "clima": "arid",
      "creado": "2014-12-09T13:50:49.641000Z",
      "diametro": "10465",
      "editado": "2014-12-20T20:58:18.411000Z",
      "peliculas": ["https://swapi.py4e.com/api/films/1/"],
      "gravedad": "1 standard",
      "nombre": "Tatooine",
      "periodo_orbital": "304",
      "poblacion": "200000",
      "residentes": ["https://swapi.py4e.com/api/people/1/"],
      "periodo_de_rotacion": "23",
      "agua_superficial": "1",
      "terreno": "desert",
      "url": "https://swapi.py4e.com/api/planets/1/"
    }
  ]
}
```

#### GET /planets/{id}

**Request:**

```
GET /api/planets/1
```

**Response (200):**

```json
{
  "message": "Informacion del planeta",
  "data": {
    "clima": "arid",
    "creado": "2014-12-09T13:50:49.641000Z",
    "diametro": "10465",
    "editado": "2014-12-20T20:58:18.411000Z",
    "peliculas": ["https://swapi.py4e.com/api/films/1/"],
    "gravedad": "1 standard",
    "nombre": "Tatooine",
    "periodo_orbital": "304",
    "poblacion": "200000",
    "residentes": ["https://swapi.py4e.com/api/people/1/"],
    "periodo_de_rotacion": "23",
    "agua_superficial": "1",
    "terreno": "desert",
    "url": "https://swapi.py4e.com/api/planets/1/"
  }
}
```

**Response (404):**

```json
{
  "message": "El planeta 999 es inexistente",
  "data": {}
}
```

---

## Contribuir

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Licencia

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
