SET NAMES utf8mb4;

CREATE DATABASE IF NOT EXISTS frizzland
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_general_ci;

USE frizzland;

DROP TABLE IF EXISTS pedidos;

CREATE TABLE pedidos (
  id        INT AUTO_INCREMENT PRIMARY KEY,   
  nombre    VARCHAR(80)  NOT NULL,           
  correo    VARCHAR(100) NOT NULL,
  sabor     VARCHAR(30)  NOT NULL,
  cantidad  TINYINT UNSIGNED NOT NULL,        
  entrega   VARCHAR(10)  NOT NULL,            
  total     DECIMAL(8,2) NOT NULL,            
  creado    TIMESTAMP DEFAULT CURRENT_TIMESTAMP   
);

INSERT INTO pedidos (nombre, correo, sabor, cantidad, entrega, total) VALUES
  ('Esme delgado',  'edelgado@cdhidalgo.tecnm.mx',  'limon', 2, 'Domicilio', 36);
