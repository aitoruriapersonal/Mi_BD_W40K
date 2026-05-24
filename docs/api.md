# API My_W40K_DB

Base path: `/api`

## Resolución de versión por código

Formato: `{numero}::{anio}.{mes}`. Ejemplo: `10::2024.11`.

Se usa principalmente en consultas públicas de facciones:

- Si se recibe `?version=10::2024.11`, se resuelve por `numero_edicion=10 AND anio=2024 AND mes=11`.
- Si no se recibe versión ni `edicion_id`, se usa la edición `EN_VIGOR`.

## Endpoints públicos (sin auth)

### GET `/api/public/ediciones`
Lista ediciones.

Respuesta ejemplo:
```json
[{"id":1,"nombre":"Edición 10"}]
```

### GET `/api/public/ediciones/{id}`
Obtiene una edición por id.

### GET `/api/public/facciones?edicion_id=X|version=10::2024.11`
Lista facciones de una edición.

### GET `/api/public/facciones/{id}`
Detalle de facción.

### GET `/api/public/facciones/{id}/unidades`
Unidades de una facción.

### GET `/api/public/unidades/{id}`
Detalle de unidad + perfiles + armas.

### GET `/api/public/destacamentos/{id}`
Detalle de destacamento.

### GET `/api/public/destacamentos/{id}/estratagemas`
Estratagemas del destacamento.

## Endpoints admin (JWT requerido)

Autenticación: `Authorization: Bearer <jwt>`

### POST `/api/admin/auth/login`
Body:
```json
{"email":"admin@w40k.local","password":"admin123"}
```

### Ediciones
- `POST /api/admin/ediciones`
- `PUT /api/admin/ediciones/{id}`
- `DELETE /api/admin/ediciones/{id}`
- `POST /api/admin/ediciones/{id}/clonar`

### Facciones
- `POST /api/admin/facciones`
- `PUT /api/admin/facciones/{id}`
- `DELETE /api/admin/facciones/{id}`

### Destacamentos
- `POST /api/admin/destacamentos`
- `PUT /api/admin/destacamentos/{id}`
- `DELETE /api/admin/destacamentos/{id}`

### Estratagemas
- `POST /api/admin/estratagemas`
- `PUT /api/admin/estratagemas/{id}`
- `DELETE /api/admin/estratagemas/{id}`

### Unidades
- `POST /api/admin/unidades`
- `PUT /api/admin/unidades/{id}`
- `DELETE /api/admin/unidades/{id}`

## Endpoints App B (API Key en `X-API-Key`)

- `GET /api/v1/ediciones`
- `GET /api/v1/ediciones/{id}/export`
- `GET /api/v1/facciones`
- `GET /api/v1/unidades`

Ejemplo de cabecera:

```http
X-API-Key: change_this_api_key
```
