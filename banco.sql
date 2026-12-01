CREATE DATABASE IF NOT EXISTS inclusIA
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE inclusIA;

CREATE TABLE IF NOT EXISTS usuarios (
  id            INT UNSIGNED     NOT NULL AUTO_INCREMENT,
  nome          VARCHAR(150)     NOT NULL,
  idade         TINYINT UNSIGNED NOT NULL,
  email         VARCHAR(255)     NOT NULL,
  senha_hash    VARCHAR(255)     NOT NULL,
  criado_em     DATETIME         NOT NULL DEFAULT CURRENT_TIMESTAMP,
  ultimo_login  DATETIME         NULL,
  PRIMARY KEY (id),
  UNIQUE KEY uq_usuarios_email (email)
);

CREATE TABLE IF NOT EXISTS usuario_necessidades (
  usuario_id INT UNSIGNED NOT NULL,
  tipo       ENUM('auditiva','visual','motora','intelectual','nenhuma') NOT NULL,
  PRIMARY KEY (usuario_id, tipo),
  CONSTRAINT fk_necessidades_usuario
    FOREIGN KEY (usuario_id) REFERENCES usuarios (id)
    ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS responsaveis (
  id         INT UNSIGNED NOT NULL AUTO_INCREMENT,
  usuario_id INT UNSIGNED NOT NULL,
  nome       VARCHAR(150) NULL,
  telefone   VARCHAR(20)  NULL,
  email      VARCHAR(255) NULL,
  PRIMARY KEY (id),
  UNIQUE KEY uq_responsaveis_usuario (usuario_id),
  CONSTRAINT fk_responsaveis_usuario
    FOREIGN KEY (usuario_id) REFERENCES usuarios (id)
    ON DELETE CASCADE
);