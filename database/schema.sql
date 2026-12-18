-- Sistema de reservación de eventos. Se puede ejecutar varias veces sin dañar los datos.

CREATE TABLE IF NOT EXISTS Eventos (
    evento_id   INT UNSIGNED NOT NULL AUTO_INCREMENT,
    nombre      VARCHAR(150) NOT NULL,
    descripcion VARCHAR(500) NULL,
    fecha       DATE         NOT NULL,
    ubicacion   VARCHAR(150) NOT NULL,
    PRIMARY KEY (evento_id),
    INDEX idx_eventos_fecha (fecha)
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS Clientes (
    cliente_id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    nombre     VARCHAR(100) NOT NULL,
    apellido   VARCHAR(100) NOT NULL,
    email      VARCHAR(150) NOT NULL,
    telefono   VARCHAR(20)  NOT NULL,
    PRIMARY KEY (cliente_id),
    UNIQUE KEY uq_clientes_email (email)
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;

-- Una reservación une a un cliente con un evento. La clave compuesta impide reservar dos veces lo mismo.
-- Al borrar un evento o un cliente se borran sus reservaciones, pero nunca el otro lado.
CREATE TABLE IF NOT EXISTS Reservaciones (
    evento_id     INT UNSIGNED NOT NULL,
    cliente_id    INT UNSIGNED NOT NULL,
    fecha_reserva TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (evento_id, cliente_id),
    INDEX idx_reservaciones_cliente (cliente_id),
    CONSTRAINT fk_reservaciones_evento  FOREIGN KEY (evento_id)  REFERENCES Eventos (evento_id)  ON DELETE CASCADE,
    CONSTRAINT fk_reservaciones_cliente FOREIGN KEY (cliente_id) REFERENCES Clientes (cliente_id) ON DELETE CASCADE
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;
