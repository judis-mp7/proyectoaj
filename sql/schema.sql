CREATE TABLE IF NOT EXISTS usuario (
    id_usuario INT(11) AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    contrasena VARCHAR(255) NOT NULL,
    foto_perfil LONGTEXT,
    fecha_registro TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    fotoportada LONGTEXT
);

CREATE TABLE IF NOT EXISTS publicacion (
    id_publicacion INT(11) AUTO_INCREMENT PRIMARY KEY,
    id_usuario INT(11) NOT NULL,
    contenido TEXT NOT NULL,
    imagen LONGTEXT,
    fecha_publicacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_usuario) REFERENCES usuario(id_usuario) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS comentario (
    id_comentario INT(11) AUTO_INCREMENT PRIMARY KEY,
    id_publicacion INT(11) NOT NULL,
    id_usuario INT(11) NOT NULL,
    contenido TEXT NOT NULL,
    fecha_comentario TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_publicacion) REFERENCES publicacion(id_publicacion) ON DELETE CASCADE,
    FOREIGN KEY (id_usuario) REFERENCES usuario(id_usuario) ON DELETE CASCADE
);
