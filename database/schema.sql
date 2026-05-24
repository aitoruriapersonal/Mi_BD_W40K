CREATE TABLE usuarios (
    id                   INT AUTO_INCREMENT PRIMARY KEY,
    nombre               VARCHAR(150) NOT NULL,
    descripcion          TEXT,
    email                VARCHAR(255) NOT NULL UNIQUE,
    password_hash        VARCHAR(255) NOT NULL,
    rol                  ENUM('ADMIN','USER') DEFAULT 'USER',
    activo               TINYINT(1) DEFAULT 1,
    fecha_alta           DATETIME DEFAULT CURRENT_TIMESTAMP,
    fecha_modificacion   DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    usuario_alta         INT,
    usuario_modificacion INT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE edicion (
    id                   INT AUTO_INCREMENT PRIMARY KEY,
    nombre               VARCHAR(150) NOT NULL,
    descripcion          TEXT,
    numero_edicion       INT NOT NULL,
    anio                 INT NOT NULL,
    mes                  INT NOT NULL,
    es_ajuste            TINYINT(1) DEFAULT 0,
    version_origen       INT DEFAULT NULL,
    estado_vigencia      ENUM('EN_VIGOR','NO_EN_VIGOR') DEFAULT 'NO_EN_VIGOR',
    fecha_entrada_vigor  DATE,
    fecha_fin_vigor      DATE,
    fecha_alta           DATETIME DEFAULT CURRENT_TIMESTAMP,
    fecha_modificacion   DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    usuario_alta         INT,
    usuario_modificacion INT,
    CONSTRAINT fk_edicion_origen FOREIGN KEY (version_origen) REFERENCES edicion(id) ON DELETE SET NULL,
    CONSTRAINT fk_edicion_ualta  FOREIGN KEY (usuario_alta) REFERENCES usuarios(id) ON DELETE SET NULL,
    CONSTRAINT fk_edicion_umod   FOREIGN KEY (usuario_modificacion) REFERENCES usuarios(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
CREATE INDEX idx_edicion_version ON edicion(numero_edicion, anio, mes);
CREATE INDEX idx_edicion_vigencia ON edicion(estado_vigencia);

CREATE TABLE faccion (
    id                   INT AUTO_INCREMENT PRIMARY KEY,
    nombre               VARCHAR(150) NOT NULL,
    descripcion          TEXT,
    edicion_id           INT NOT NULL,
    faccion_origen_id    INT DEFAULT NULL,
    imagen_url           VARCHAR(255),
    estado               ENUM('NUEVO','ACTIVO','NO_ACTIVO') DEFAULT 'NUEVO',
    fecha_alta           DATETIME DEFAULT CURRENT_TIMESTAMP,
    fecha_modificacion   DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    usuario_alta         INT,
    usuario_modificacion INT,
    CONSTRAINT fk_faccion_edicion  FOREIGN KEY (edicion_id) REFERENCES edicion(id) ON DELETE CASCADE,
    CONSTRAINT fk_faccion_origen   FOREIGN KEY (faccion_origen_id) REFERENCES faccion(id) ON DELETE SET NULL,
    CONSTRAINT fk_faccion_ualta    FOREIGN KEY (usuario_alta) REFERENCES usuarios(id) ON DELETE SET NULL,
    CONSTRAINT fk_faccion_umod     FOREIGN KEY (usuario_modificacion) REFERENCES usuarios(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
CREATE INDEX idx_faccion_edicion ON faccion(edicion_id);
CREATE INDEX idx_faccion_estado  ON faccion(estado);

CREATE TABLE destacamento (
    id                        INT AUTO_INCREMENT PRIMARY KEY,
    nombre                    VARCHAR(150) NOT NULL,
    descripcion               TEXT,
    faccion_id                INT NOT NULL,
    destacamento_origen_id    INT DEFAULT NULL,
    estado                    ENUM('NUEVO','ACTIVO','NO_ACTIVO') DEFAULT 'NUEVO',
    fecha_alta                DATETIME DEFAULT CURRENT_TIMESTAMP,
    fecha_modificacion        DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    usuario_alta              INT,
    usuario_modificacion      INT,
    CONSTRAINT fk_dest_faccion  FOREIGN KEY (faccion_id) REFERENCES faccion(id) ON DELETE CASCADE,
    CONSTRAINT fk_dest_origen   FOREIGN KEY (destacamento_origen_id) REFERENCES destacamento(id) ON DELETE SET NULL,
    CONSTRAINT fk_dest_ualta    FOREIGN KEY (usuario_alta) REFERENCES usuarios(id) ON DELETE SET NULL,
    CONSTRAINT fk_dest_umod     FOREIGN KEY (usuario_modificacion) REFERENCES usuarios(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
CREATE INDEX idx_dest_faccion ON destacamento(faccion_id);

CREATE TABLE estratagema (
    id                        INT AUTO_INCREMENT PRIMARY KEY,
    nombre                    VARCHAR(150) NOT NULL,
    descripcion               TEXT,
    destacamento_id           INT NOT NULL,
    coste_cp                  INT DEFAULT 0,
    fase                      VARCHAR(100),
    estratagema_origen_id     INT DEFAULT NULL,
    estado                    ENUM('NUEVO','ACTIVO','NO_ACTIVO') DEFAULT 'NUEVO',
    fecha_alta                DATETIME DEFAULT CURRENT_TIMESTAMP,
    fecha_modificacion        DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    usuario_alta              INT,
    usuario_modificacion      INT,
    CONSTRAINT fk_estrat_dest   FOREIGN KEY (destacamento_id) REFERENCES destacamento(id) ON DELETE CASCADE,
    CONSTRAINT fk_estrat_origen FOREIGN KEY (estratagema_origen_id) REFERENCES estratagema(id) ON DELETE SET NULL,
    CONSTRAINT fk_estrat_ualta  FOREIGN KEY (usuario_alta) REFERENCES usuarios(id) ON DELETE SET NULL,
    CONSTRAINT fk_estrat_umod   FOREIGN KEY (usuario_modificacion) REFERENCES usuarios(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
CREATE INDEX idx_estrat_dest ON estratagema(destacamento_id);

CREATE TABLE unidad (
    id                   INT AUTO_INCREMENT PRIMARY KEY,
    nombre               VARCHAR(150) NOT NULL,
    descripcion          TEXT,
    faccion_id           INT NOT NULL,
    tipo_unidad          VARCHAR(100),
    puntos               INT DEFAULT 0,
    imagen_url           VARCHAR(255),
    unidad_origen_id     INT DEFAULT NULL,
    estado               ENUM('NUEVO','ACTIVO','NO_ACTIVO') DEFAULT 'NUEVO',
    fecha_alta           DATETIME DEFAULT CURRENT_TIMESTAMP,
    fecha_modificacion   DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    usuario_alta         INT,
    usuario_modificacion INT,
    CONSTRAINT fk_unidad_faccion  FOREIGN KEY (faccion_id) REFERENCES faccion(id) ON DELETE CASCADE,
    CONSTRAINT fk_unidad_origen   FOREIGN KEY (unidad_origen_id) REFERENCES unidad(id) ON DELETE SET NULL,
    CONSTRAINT fk_unidad_ualta    FOREIGN KEY (usuario_alta) REFERENCES usuarios(id) ON DELETE SET NULL,
    CONSTRAINT fk_unidad_umod     FOREIGN KEY (usuario_modificacion) REFERENCES usuarios(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
CREATE INDEX idx_unidad_faccion ON unidad(faccion_id);
CREATE INDEX idx_unidad_estado  ON unidad(estado);

CREATE TABLE perfil_unidad (
    id                   INT AUTO_INCREMENT PRIMARY KEY,
    unidad_id            INT NOT NULL,
    nombre_perfil        VARCHAR(100) DEFAULT 'Base',
    movimiento           VARCHAR(10),
    resistencia          INT,
    salvacion            VARCHAR(10),
    heridas              INT,
    liderazgo            INT,
    control_objetivos    INT,
    fecha_alta           DATETIME DEFAULT CURRENT_TIMESTAMP,
    fecha_modificacion   DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    usuario_alta         INT,
    usuario_modificacion INT,
    CONSTRAINT fk_perfil_unidad FOREIGN KEY (unidad_id) REFERENCES unidad(id) ON DELETE CASCADE,
    CONSTRAINT fk_perfil_ualta  FOREIGN KEY (usuario_alta) REFERENCES usuarios(id) ON DELETE SET NULL,
    CONSTRAINT fk_perfil_umod   FOREIGN KEY (usuario_modificacion) REFERENCES usuarios(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
CREATE INDEX idx_perfil_unidad ON perfil_unidad(unidad_id);

CREATE TABLE arma (
    id                      INT AUTO_INCREMENT PRIMARY KEY,
    nombre                  VARCHAR(150) NOT NULL,
    descripcion             TEXT,
    unidad_id               INT NOT NULL,
    tipo                    ENUM('DISTANCIA','COMBATE') NOT NULL,
    fuerza                  VARCHAR(10),
    factor_penetracion      VARCHAR(10),
    danio                   VARCHAR(10),
    alcance                 VARCHAR(10),
    ataques                 VARCHAR(10),
    habilidad_proyectiles   VARCHAR(10),
    habilidad_armas         VARCHAR(10),
    arma_origen_id          INT DEFAULT NULL,
    fecha_alta              DATETIME DEFAULT CURRENT_TIMESTAMP,
    fecha_modificacion      DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    usuario_alta            INT,
    usuario_modificacion    INT,
    CONSTRAINT fk_arma_unidad  FOREIGN KEY (unidad_id) REFERENCES unidad(id) ON DELETE CASCADE,
    CONSTRAINT fk_arma_origen  FOREIGN KEY (arma_origen_id) REFERENCES arma(id) ON DELETE SET NULL,
    CONSTRAINT fk_arma_ualta   FOREIGN KEY (usuario_alta) REFERENCES usuarios(id) ON DELETE SET NULL,
    CONSTRAINT fk_arma_umod    FOREIGN KEY (usuario_modificacion) REFERENCES usuarios(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
CREATE INDEX idx_arma_unidad ON arma(unidad_id);
CREATE INDEX idx_arma_tipo   ON arma(tipo);
