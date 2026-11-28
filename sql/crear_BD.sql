-- eliminamos si existe la BD
drop database if exists tienda_dm;
-- creamos la base de datos
create database tienda_dm;
-- seleccionamos nuestra BD
use tienda_dm;
-- Tabla cliente
create table cliente (
    dni char(9) not null PRIMARY KEY,
    nombre varchar(20) NOT NULL,
    apellidos varchar(40) NOT NULL,
    telefono char(9) NOT NULL,
    email varchar(50) NOT NULL UNIQUE,
    fechaNac date NOT NULL,
    sexo enum('Hombre', 'Mujer') NOT NULL,
    domicilio varchar(255) NOT NULL,
    contrasenia varchar(256) NOT NULL
);
-- Tabla categoria
create table categoria (
	id INT NOT NULL AUTO_INCREMENT,
    nombre varchar(30) unique NOT NULL,
    PRIMARY KEY (id)
);
-- Tabla producto
create table producto (
	id INT NOT NULL AUTO_INCREMENT primary key,
    nombre varchar(30) unique NOT NULL,
    precio DECIMAL(10, 2) not null check(precio > 0.00),
    descripcion TEXT not null,
    unidades int not null check(unidades >= 0),
    id_categoria INT not null,
    constraint fk_id_categoria foreign key (id_categoria) references categoria (id)
);
-- Tabla pedido
create table pedido (
	id INT NOT NULL AUTO_INCREMENT primary key,
    fecha date not null,
    precio DECIMAL(10, 2) not null check(precio > 0.00),
    estado enum('En Proceso', 'Enviado', 'En Reparto', 'Entregado', 'Cancelado', 'Devuelto', 'Entrega Cancelada') NOT NULL,
    dni_cliente char(9) not null,
    constraint fk_dni_cliente foreign key (dni_cliente) references cliente (dni) on update cascade
);
-- Tabla pago
create table pago (
	id INT NOT NULL AUTO_INCREMENT primary key,
    metodo enum('Tarjetas de Crédito/Débito', 'Paypal', 'Bizum'),
    total DECIMAL(10, 2) not null check(total > 0.00),
    dni_cliente char(9) not null,
    constraint fk_dni_cliente2 foreign key (dni_cliente) references cliente (dni) on update cascade
);
-- Tabla pedidos_productos
create table pedidos_productos (
	id_pedido INT NOT NULL,
    id_producto INT NOT NULL,
    constraint fk_id_pedido foreign key (id_pedido) references pedido (id),
    constraint fk_id_producto foreign key (id_producto) references producto (id)
);

