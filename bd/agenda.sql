CREATE Table t_contactos(
    id INT auto_increment PRIMARY KEY,
    paterno VARCHAR(20) NOT NULL,
    materno VARCHAR(20) NOT NULL,
    nombre VARCHAR(20) NOT NULL,
    telefono VARCHAR(20) NOT NULL,
    correo VARCHAR(20) NOT NULL,
    descripcion TEXT
);

CREATE Table t_fotos(
    id INT auto_increment PRIMARY KEY,
    id_contacto VARCHAR(20) NOT NULL,
    nombre VARCHAR(20) NOT NULL,
    email VARCHAR(20) NOT NULL,
    ruta VARCHAR(50),
    Foreign Key (id_contacto) REFERENCES t_contactos(id)
);

