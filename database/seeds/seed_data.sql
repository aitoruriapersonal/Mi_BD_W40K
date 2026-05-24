INSERT INTO usuarios (id, nombre, descripcion, email, password_hash, rol, activo)
VALUES (1, 'Administrador', 'Usuario administrador inicial', 'admin@w40k.local', '$2y$10$mm2Qx/UZYg0jnBAbVQfXQe7dRk0iI8TjhhvzP7I2fztY77fW8WdZe', 'ADMIN', 1);

INSERT INTO edicion (id, nombre, descripcion, numero_edicion, anio, mes, es_ajuste, estado_vigencia, fecha_entrada_vigor, usuario_alta)
VALUES (1, 'Edición 10', 'Edición base vigente', 10, 2024, 1, 0, 'EN_VIGOR', '2024-01-01', 1);

INSERT INTO faccion (id, nombre, descripcion, edicion_id, estado, usuario_alta)
VALUES
(1, 'Space Marines', 'Ángeles de la Muerte', 1, 'ACTIVO', 1),
(2, 'Necrones', 'Dinastías inmortales', 1, 'ACTIVO', 1);

INSERT INTO destacamento (id, nombre, descripcion, faccion_id, estado, usuario_alta)
VALUES
(1, 'Task Force Gladius', 'Destacamento equilibrado', 1, 'ACTIVO', 1),
(2, 'Awakened Dynasty', 'Destacamento necrón', 2, 'ACTIVO', 1);

INSERT INTO estratagema (id, nombre, descripcion, destacamento_id, coste_cp, fase, estado, usuario_alta)
VALUES
(1, 'Only in Death Does Duty End', 'Lucha al morir', 1, 2, 'Combate', 'ACTIVO', 1),
(2, 'Protocol of the Undying Legions', 'Reanimación mejorada', 2, 1, 'Mando', 'ACTIVO', 1);

INSERT INTO unidad (id, nombre, descripcion, faccion_id, tipo_unidad, puntos, estado, usuario_alta)
VALUES
(1, 'Intercessor Squad', 'Escuadra táctica Primaris', 1, 'Infantería', 95, 'ACTIVO', 1),
(2, 'Redemptor Dreadnought', 'Andador blindado', 1, 'Vehículo', 210, 'ACTIVO', 1),
(3, 'Necron Warriors', 'Infantería de línea', 2, 'Infantería', 100, 'ACTIVO', 1),
(4, 'Canoptek Doomstalker', 'Plataforma de apoyo pesado', 2, 'Vehículo', 150, 'ACTIVO', 1);

INSERT INTO perfil_unidad (unidad_id, nombre_perfil, movimiento, resistencia, salvacion, heridas, liderazgo, control_objetivos, usuario_alta)
VALUES
(1, 'Base', '6"', 4, '3+', 2, 6, 2, 1),
(2, 'Base', '8"', 10, '2+', 12, 6, 4, 1),
(3, 'Base', '5"', 4, '4+', 1, 7, 2, 1),
(4, 'Base', '8"', 8, '3+', 12, 7, 4, 1);

INSERT INTO arma (nombre, descripcion, unidad_id, tipo, fuerza, factor_penetracion, danio, alcance, ataques, habilidad_proyectiles, habilidad_armas, usuario_alta)
VALUES
('Bolt Rifle', 'Arma estándar Primaris', 1, 'DISTANCIA', '4', '-1', '1', '24"', '2', '3+', NULL, 1),
('Puño de combate Redemptor', 'Arma de combate pesado', 2, 'COMBATE', '14', '-3', 'D6+1', NULL, NULL, NULL, '3+', 1),
('Gauss Flayer', 'Arma gauss de los guerreros', 3, 'DISTANCIA', '4', '-1', '1', '24"', '1', '4+', NULL, 1),
('Doomsday Blaster', 'Cañón principal', 4, 'DISTANCIA', '14', '-4', 'D6+1', '48"', 'D6', '4+', NULL, 1);
