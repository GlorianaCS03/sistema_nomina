-- CREAR BASE DE DATOS
CREATE DATABASE IF NOT EXISTS sistema_nomina;
USE sistema_nomina;

-- =========================
-- TABLA EMPLEADOS
-- =========================
CREATE TABLE IF NOT EXISTS empleados (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(50) NOT NULL,
    apellido VARCHAR(50) NOT NULL,
    fecha_ingreso DATE NOT NULL,
    departamento VARCHAR(50) NOT NULL
);

-- =========================
-- TABLA SALARIOS
-- =========================
CREATE TABLE IF NOT EXISTS salarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_empleado INT NOT NULL,
    año INT NOT NULL,
    mes INT NOT NULL,
    salario_reportado DECIMAL(10,2) NOT NULL,

    -- RELACIÓN CON EMPLEADOS
    FOREIGN KEY (id_empleado) REFERENCES empleados(id)
    ON DELETE CASCADE
    ON UPDATE CASCADE
);

-- =========================
-- DATOS DE PRUEBA (EMPLEADOS)
-- =========================
INSERT INTO empleados (nombre, apellido, fecha_ingreso, departamento) VALUES
('Juan', 'Perez', '2023-01-15', 'IT'),
('Maria', 'Lopez', '2022-03-10', 'RRHH'),
('Carlos', 'Gomez', '2021-07-22', 'Finanzas'),
('Ana', 'Rodriguez', '2020-11-05', 'Marketing'),
('Luis', 'Fernandez', '2022-08-18', 'IT'),
('Sofia', 'Martinez', '2023-02-01', 'Ventas'),
('Diego', 'Hernandez', '2019-06-30', 'Logística'),
('Valeria', 'Castro', '2021-09-14', 'RRHH'),
('Andres', 'Mora', '2020-03-27', 'Producción'),
('Paula', 'Vargas', '2022-12-12', 'Administración');

-- =========================
-- DATOS DE PRUEBA (SALARIOS)
-- =========================
INSERT INTO salarios (id_empleado, año, mes, salario_reportado) VALUES
(1,2020,1,500000)
(2,2025,1,450000),
(3,2025,1,600000),
(4,2025,1,550000),
(5,2025,1,500000),
(6,2025,1,480000),
(7,2025,1,520000),
(8,2025,1,510000),
(9,2025,1,530000),
(10,2025,1,490000);
