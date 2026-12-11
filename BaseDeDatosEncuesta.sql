use encuestas;
CREATE DATABASE IF NOT EXISTS encuesta_movil;
USE encuesta_movil;

CREATE TABLE usuarios (
    id_usuario INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    usuario VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    rol ENUM('admin','usuario') DEFAULT 'usuario'
);

CREATE TABLE aplicaciones (
    id_app INT AUTO_INCREMENT PRIMARY KEY,
    nombre_app VARCHAR(100) NOT NULL,
    categoria VARCHAR(100) NOT NULL,
    tipo ENUM('Productiva','No Productiva') NOT NULL
);
CREATE TABLE encuestas (
    id_encuesta INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    edad INT NOT NULL,
    fecha DATETIME DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE respuestas (
    id_respuesta INT AUTO_INCREMENT PRIMARY KEY,
    id_encuesta INT NOT NULL,
    id_app INT NOT NULL,
    horas_uso DECIMAL(4,2) NOT NULL,

    FOREIGN KEY (id_encuesta)
    REFERENCES encuestas(id_encuesta),

    FOREIGN KEY (id_app)
    REFERENCES aplicaciones(id_app)
);

INSERT INTO usuarios
(nombre, usuario, password, rol)
VALUES
('Administrador','admin','12345','admin');

INSERT INTO usuarios
(nombre, usuario, password, rol)
VALUES
('AdministradorPrincipal','legeton','capo','admin');