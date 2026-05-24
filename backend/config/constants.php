<?php

define('API_VERSION', 'v1');
define('BASE_PATH', '/api');
define('JWT_SECRET', $_ENV['JWT_SECRET'] ?? getenv('JWT_SECRET') ?: 'change_this_secret');
define('JWT_EXPIRY', 3600 * 8);
define('UPLOADS_PATH', __DIR__ . '/../../uploads/');
define('UPLOADS_URL', '/uploads/');
define('DEFAULT_EDITION_STATUS', 'EN_VIGOR');
