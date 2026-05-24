<?php

declare(strict_types=1);

error_reporting(E_ALL);
ini_set('display_errors', '1');

function load_env_file(string $path): void {
    if (!file_exists($path)) {
        return;
    }

    $lines = file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    if ($lines === false) {
        return;
    }

    foreach ($lines as $line) {
        $trimmed = trim($line);
        if ($trimmed === '' || str_starts_with($trimmed, '#') || !str_contains($trimmed, '=')) {
            continue;
        }

        [$key, $value] = explode('=', $trimmed, 2);
        $key = trim($key);
        $value = trim($value);

        if ($key === '') {
            continue;
        }

        $_ENV[$key] = $value;
        putenv("{$key}={$value}");
    }
}

function get_json_input(): array {
    $raw = file_get_contents('php://input');
    if ($raw === false || trim($raw) === '') {
        return [];
    }

    $decoded = json_decode($raw, true);
    return is_array($decoded) ? $decoded : [];
}

function json_response(array $data, int $statusCode = 200): void {
    http_response_code($statusCode);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($data, JSON_UNESCAPED_UNICODE);
}

$projectRoot = realpath(__DIR__ . '/..') ?: dirname(__DIR__);
load_env_file($projectRoot . '/.env');

spl_autoload_register(function (string $class): void {
    $folders = ['config', 'models', 'controllers', 'middleware', 'routes', 'utils'];
    foreach ($folders as $folder) {
        $path = __DIR__ . '/' . $folder . '/' . $class . '.php';
        if (file_exists($path)) {
            require_once $path;
            return;
        }
    }
});

require_once __DIR__ . '/config/constants.php';

CorsMiddleware::apply();

$database = new Database();
$conn = $database->getConnection();
if (!$conn) {
    exit;
}

$edicionModel = new Edicion($conn);
$faccionModel = new Faccion($conn);
$destacamentoModel = new Destacamento($conn);
$estratagemaModel = new Estratagema($conn);
$unidadModel = new Unidad($conn);
$perfilUnidadModel = new PerfilUnidad($conn);
$armaModel = new Arma($conn);
$usuarioModel = new Usuario($conn);

$edicionController = new EdicionController($edicionModel);
$faccionController = new FaccionController($faccionModel, $edicionModel);
$destacamentoController = new DestacamentoController($destacamentoModel);
$estratagemController = new EstratagemController($estratagemaModel);
$unidadController = new UnidadController($unidadModel, $perfilUnidadModel, $armaModel);
$authController = new AuthController($usuarioModel);

$method = strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET');
$uriPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$query = $_GET;

$relativePath = $uriPath;
if (str_starts_with($relativePath, '/backend/index.php')) {
    $relativePath = substr($relativePath, strlen('/backend/index.php')) ?: '/';
}
if (str_starts_with($relativePath, '/backend')) {
    $relativePath = substr($relativePath, strlen('/backend')) ?: '/';
}
if ($relativePath === '') {
    $relativePath = '/';
}

$router = new Router();

$router->add('GET', BASE_PATH . '/public/ediciones', fn() => $edicionController->index());
$router->add('GET', BASE_PATH . '/public/ediciones/{id}', fn($p) => $edicionController->show((int) $p['id']));
$router->add('GET', BASE_PATH . '/public/facciones', fn() => $faccionController->indexPublic($query));
$router->add('GET', BASE_PATH . '/public/facciones/{id}', fn($p) => $faccionController->show((int) $p['id']));
$router->add('GET', BASE_PATH . '/public/facciones/{id}/unidades', fn($p) => $faccionController->unidades((int) $p['id']));
$router->add('GET', BASE_PATH . '/public/unidades/{id}', fn($p) => $unidadController->show((int) $p['id']));
$router->add('GET', BASE_PATH . '/public/destacamentos/{id}', fn($p) => $destacamentoController->show((int) $p['id']));
$router->add('GET', BASE_PATH . '/public/destacamentos/{id}/estratagemas', fn($p) => $destacamentoController->estratagemas((int) $p['id']));

$router->add('POST', BASE_PATH . '/admin/auth/login', fn() => $authController->login(get_json_input()));

$router->add('POST', BASE_PATH . '/admin/ediciones', fn() => $edicionController->create(get_json_input()), true);
$router->add('PUT', BASE_PATH . '/admin/ediciones/{id}', fn($p) => $edicionController->update((int) $p['id'], get_json_input()), true);
$router->add('DELETE', BASE_PATH . '/admin/ediciones/{id}', fn($p) => $edicionController->delete((int) $p['id']), true);
$router->add('POST', BASE_PATH . '/admin/ediciones/{id}/clonar', function ($p) {
    try {
        $resumen = ClonadorEdicion::clonar((int) $p['id'], get_json_input());
        json_response($resumen, 201);
    } catch (Throwable $e) {
        json_response(['error' => 'Error al clonar edición', 'detail' => $e->getMessage()], 500);
    }
}, true);

$router->add('POST', BASE_PATH . '/admin/facciones', fn() => $faccionController->create(get_json_input()), true);
$router->add('PUT', BASE_PATH . '/admin/facciones/{id}', fn($p) => $faccionController->update((int) $p['id'], get_json_input()), true);
$router->add('DELETE', BASE_PATH . '/admin/facciones/{id}', fn($p) => $faccionController->delete((int) $p['id']), true);

$router->add('POST', BASE_PATH . '/admin/destacamentos', fn() => $destacamentoController->create(get_json_input()), true);
$router->add('PUT', BASE_PATH . '/admin/destacamentos/{id}', fn($p) => $destacamentoController->update((int) $p['id'], get_json_input()), true);
$router->add('DELETE', BASE_PATH . '/admin/destacamentos/{id}', fn($p) => $destacamentoController->delete((int) $p['id']), true);

$router->add('POST', BASE_PATH . '/admin/estratagemas', fn() => $estratagemController->create(get_json_input()), true);
$router->add('PUT', BASE_PATH . '/admin/estratagemas/{id}', fn($p) => $estratagemController->update((int) $p['id'], get_json_input()), true);
$router->add('DELETE', BASE_PATH . '/admin/estratagemas/{id}', fn($p) => $estratagemController->delete((int) $p['id']), true);

$router->add('POST', BASE_PATH . '/admin/unidades', fn() => $unidadController->create(get_json_input()), true);
$router->add('PUT', BASE_PATH . '/admin/unidades/{id}', fn($p) => $unidadController->update((int) $p['id'], get_json_input()), true);
$router->add('DELETE', BASE_PATH . '/admin/unidades/{id}', fn($p) => $unidadController->delete((int) $p['id']), true);

$router->add('GET', BASE_PATH . '/' . API_VERSION . '/ediciones', fn() => $edicionController->index(), false, true);
$router->add('GET', BASE_PATH . '/' . API_VERSION . '/ediciones/{id}/export', function ($p) use ($edicionModel, $faccionModel) {
    $edicion = $edicionModel->findById((int) $p['id']);
    if (!$edicion) {
        json_response(['error' => 'Edición no encontrada'], 404);
        return;
    }

    json_response([
        'edicion' => $edicion,
        'facciones' => $faccionModel->findByEdicion((int) $p['id']),
    ]);
}, false, true);
$router->add('GET', BASE_PATH . '/' . API_VERSION . '/facciones', fn() => $faccionController->indexPublic($query), false, true);
$router->add('GET', BASE_PATH . '/' . API_VERSION . '/unidades', fn() => $unidadController->index(), false, true);

$router->dispatch($method, $relativePath);
