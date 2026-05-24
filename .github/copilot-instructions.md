# Copilot Instructions

## Uso de tildes / Acentos

- **No** se deben utilizar tildes (acentos) en el codigo fuente de la aplicacion.
- **No** se deben utilizar tildes en los comentarios del codigo.
- Las tildes **solo** estan permitidas en los literales que se muestran por pantalla al usuario (por ejemplo, cadenas de texto visibles en la interfaz).

### Ejemplos

**Incorrecto:**
```php
// Obtención de datos del jugador
$descripción = "Sin datos";
```

**Correcto:**
```php
// Obtencion de datos del jugador
$descripcion = "Sin datos";
```

**Correcto (literal de pantalla):**
```php
echo "Descripción del jugador:";
```
