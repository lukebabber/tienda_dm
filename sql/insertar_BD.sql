use tienda_dm;

-- Creamos los usuarios de la base de datos
CREATE USER 'admin@gmail.com'@'%' IDENTIFIED BY 'admin1234';
CREATE USER 'desarrollador'@'%' IDENTIFIED BY 'desarrollador';
CREATE USER 'usuario_invitado'@'%' IDENTIFIED BY 'usuario_invitado';
CREATE USER 'cliente@gmail.com'@'%' IDENTIFIED BY 'cliente12';
-- Asignamos permisos a los usuarios
GRANT ALL PRIVILEGES ON *.* TO 'admin@gmail.com'@'%' WITH GRANT OPTION;
GRANT ALL ON `tienda_dm`.*
TO `desarrollador`;
GRANT SELECT ON `tienda_dm`.categoria TO 'usuario_invitado'@'%';
GRANT SELECT ON `tienda_dm`.producto TO 'usuario_invitado'@'%';
GRANT SELECT ON `tienda_dm`.categoria TO 'cliente@gmail.com'@'%';
GRANT SELECT ON `tienda_dm`.producto TO 'cliente@gmail.com'@'%';
GRANT SELECT ON `tienda_dm`.pedido TO 'cliente@gmail.com'@'%';
GRANT INSERT ON `tienda_dm`.pedido TO 'cliente@gmail.com'@'%';
GRANT UPDATE ON `tienda_dm`.pedido TO 'cliente@gmail.com'@'%';
GRANT SELECT ON `tienda_dm`.pedidos_productos TO 'cliente@gmail.com'@'%';
GRANT INSERT ON `tienda_dm`.pedidos_productos TO 'cliente@gmail.com'@'%';
GRANT SELECT ON `tienda_dm`.pago TO 'cliente@gmail.com'@'%';
GRANT INSERT ON `tienda_dm`.pago TO 'cliente@gmail.com'@'%';
GRANT SELECT ON `tienda_dm`.cliente TO 'cliente@gmail.com'@'%';
GRANT INSERT ON `tienda_dm`.cliente TO 'cliente@gmail.com'@'%';
GRANT UPDATE ON `tienda_dm`.cliente TO 'cliente@gmail.com'@'%';
FLUSH PRIVILEGES;


-- Insertamos datos de ejemplo en la tienda
USE `tienda_dm`;


/***********************/
/* TABLA: cliente */
/***********************/
INSERT INTO cliente(dni,nombre,apellidos,telefono,email,fechaNac,sexo,domicilio,contrasenia) VALUES
('12345678Z','Cliente','Cliente Cliente','123456789','cliente@gmail.com','1957-09-09','Hombre','Calle Mayor, 45, 41420 Sevilla España',sha2("cliente12",256));

/***********************/
/* TABLA: categoria */
/***********************/
INSERT INTO categoria(nombre) VALUES
('Frutas'),
('Verduras'),
('Carnicería'),
('Congelados'),
('Pescados y mariscos'),
('Charcutería y quesos');

/***********************/
/* TABLA: producto */
/***********************/
INSERT INTO producto(nombre, precio, descripcion, unidades, id_categoria) VALUES
('Manzana_roja_bolsa_1Kg', 1.99, 'Manzana roja bolsa 1 Kg', 200, 1),
('Banana_granel_900g', 1.43, 'Banana granel 900 g', 160, 1),
('Pera_conferencia_bandeja_700g', 1.79, 'Pera conferencia bandeja 700 g', 256, 1),
('Naranjas_para_zumo_bolsa_4Kg', 4.79, 'Naranjas para zumo bolsa 4 Kg', 120, 1),
('Limones_malla_750g', 1.49, 'Limones malla 750 g', 199, 1),
('Uva_blanca_sin_semillas_400g', 2.69, 'Uva blanca sin semillas bandeja 400 g', 673, 1),
('Cebolla_malla_750g', 1.39, 'Cebolla malla 750 g', 185, 2),
('Tomate_pera_bandeja_500g', 1.49, 'Tomate pera bandeja 500 g', 298, 2),
('Pimiento_verde_500g', 1.45, 'Pimiento verde 500 g', 289, 2),
('Pimiento_rojo_300g', 1.11, 'Pimiento rojo 300 g', 369, 2),
('Ajos_malla_250g', 1.89, 'Ajos malla 250 g', 756, 2),
('Filetes_de_pollo_500g', 4.25, 'Una vez abierto, consumir en 48 horas', 15, 3),
('Carne_de_vacuno_en_tacos_500g', 8.25, 'Cocinar completamente antes de su consumo', 17, 3),
('Filete_de_lomo_tierno_300g', 2.69, 'Una vez abierto, consumir en 48 horas', 9, 3),
('Medio_conejo_troceado_800g', 7.99, 'Cocinar completamente antes de su consumo', 9, 3),
('Lasaña_boloñesa_300g', 1.58, 'Una vez descongelado, no volver a congelar', 5, 4),
('Pizza_cuatro_quesos_400g', 2.49, 'Una vez descongelado, no volver a congelar', 6, 4),
('Hielo_en_cubitos_2Kg', 1.15, 'Hielo en cubitos', 1, 4),
('Langostino_cocido_400g', 4.69, 'Una vez abierto, consumir en 48 horas', 11, 5),
('Lomos_de_salmón_250g', 6.39, 'Una vez descongelado no volver a congelar', 25, 5),
('Bacon_en_lonchas_200g', 2.29, 'Cocinar antes de consumir', 114, 6);

/***********************/
/* TABLA: pedido */
/***********************/
INSERT INTO pedido (fecha, precio, estado, dni_cliente) VALUES
('2025-12-18', 6.98, 'En Reparto', '12345678Z');

/***********************/
/* TABLA: pago */
/***********************/
INSERT INTO pago(metodo, total, dni_cliente) VALUES
('Tarjetas de Crédito/Débito', 6.98, '12345678Z');

/***********************/
/* TABLA: pedidos_productos */
/***********************/
INSERT INTO pedidos_productos(id_pedido, id_producto) VALUES
(1,6);
