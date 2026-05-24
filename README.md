# My_W40K_DB

Aplicación REST/Web para mantenimiento y consulta pública de datos de ejércitos y unidades de Warhammer 40.000.

## Stack tecnológico

- **Frontend:** React + Vite
- **Backend:** PHP puro (sin framework)
- **Base de datos:** MySQL
- **Servidor web:** Apache2

## Estructura del proyecto

```text
Mi_BD_W40K/
├── frontend/
├── backend/
├── database/
├── uploads/
├── docs/
├── .env.example
├── .htaccess
└── README.md
```

## Instalación local (Apache2 + MySQL)

1. Clona el repositorio en tu entorno Apache local.
2. Crea la base de datos:
   ```sql
   CREATE DATABASE w40k_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   ```
3. Importa el esquema y los datos semilla:
   ```bash
   mysql -u root -p w40k_db < database/schema.sql
   mysql -u root -p w40k_db < database/seeds/seed_data.sql
   ```
4. Copia el archivo de entorno:
   ```bash
   cp .env.example .env
   ```
5. Ajusta credenciales en `.env`.
6. Frontend:
   ```bash
   cd frontend
   npm install
   npm run dev
   ```

## Configuración `.env`

Variables disponibles:

- `DB_HOST`, `DB_PORT`, `DB_NAME`, `DB_USER`, `DB_PASSWORD`
- `JWT_SECRET`
- `API_KEY_APP_B`
- `APP_ENV`, `APP_URL`

## Plan de desarrollo (Fases 0-4)

- **Fase 0:** Estructura base del proyecto, DDL inicial y seed.
- **Fase 1:** CRUD completo privado (admin) + autenticación JWT.
- **Fase 2:** API pública estable para App B (consumo por API Key).
- **Fase 3:** UI React de mantenimiento y navegación pública.
- **Fase 4:** Hardening (tests, seguridad, auditoría y despliegue).

## Aplicación B (fase futura)

La Aplicación B consumirá endpoints de sólo lectura (`/api/v1/*`) mediante `X-API-Key` para su propia lógica interna.
