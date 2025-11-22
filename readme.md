## Descripción del proyecto

Este proyecto es una mejora del ejercicio original de gestión de coches en un parking. En la primera versión, todos los datos se guardaban en memoria, pero en esta versión he implementado persistencia real utilizando PHP + PDO + MySQL, siguiendo estrictamente el patrón Modelo–Vista–Controlador (MVC).

El objetivo es gestionar un parking que tiene un número limitado de plazas y almacenar los coches en una base de datos. Cada coche tiene:

Matrícula

Modelo

Velocidad actual

Además, el sistema controla cuántas plazas hay libres en el parking y evita registrar coches cuando las plazas están completas.

## Estructura del proyecto (MVC real)

El proyecto está organizado así:

Parking
 ├── config
 │    └── conexion.php
 ├── controller
 │    └── ControladorCoches.php
 ├── modelo
 │    ├── Coche.php
 │    ├── CocheDB.php
 │    └── ParkingDB.php
 ├── view
 │    └── VistaCoches.php
 ├── index.php
 └── readme.md

## config/

Contiene la conexión PDO a MySQL. Desde aquí se obtiene un único objeto PDO reutilizable por toda la aplicación.

## modelo/

Incluye todas las clases relacionadas con los datos:

Coche.php: representa un coche a nivel lógico.

CocheDB.php: operaciones CRUD sobre la tabla coches en MySQL.

ParkingDB.php: controla las plazas del parking (total y ocupadas), también desde MySQL.

Nota: La clase antigua Parking.php (que funcionaba solo con arrays) ha sido eliminada porque ya no se utiliza ahora que los datos se guardan en base de datos.

## view/

VistaCoches.php muestra los mensajes y la información por pantalla.
La vista solo imprime, no toma decisiones ni ejecuta lógica.

## controller/

ControladorCoches.php coordina todo:

Da de alta coches

Comprueba si quedan plazas

Actualiza velocidad

Consulta coches

Muestra listas

Muestra plazas libres

Aquí se encuentra el método inicio()
## index.php

Este archivo está completamente limpio, solo inicia el controlador y ejecuta el método principal del ejercicio.

## Base de datos utilizada

La base de datos se llama parking_db e incluye estas dos tablas:

CREATE TABLE coches (
    id INT AUTO_INCREMENT PRIMARY KEY,
    matricula VARCHAR(20) NOT NULL UNIQUE,
    modelo VARCHAR(100) NOT NULL,
    velocidad INT NOT NULL DEFAULT 0
);

CREATE TABLE plazas_parking (
    id INT PRIMARY KEY,
    total_plazas INT NOT NULL,
    plazas_ocupadas INT NOT NULL
);


La aplicación comprueba automáticamente si existe un registro en plazas_parking.
Si no existe, se crea uno con:

total_plazas = 10

plazas_ocupadas = 0

(Esto se hace para evitar errores y permitir que el sistema arranque desde cero.)

## Funcionalidades implementadas
## Dar de alta coches nuevos

Comprueba si queda alguna plaza libre.

Si hay sitio, registra el coche en MySQL y actualiza las plazas ocupadas.

## Consultar coches

Permite obtener coches por matrícula.

También muestra un listado completo de coches almacenados en la base de datos.

##  Cambiar la velocidad de un coche

Realiza un UPDATE en la base de datos.

Solo se considera éxito si realmente se modifica alguna fila.

## Mostrar velocidad actual de un coche

Se usa un SELECT por matrícula y se imprime la información.

## Mostrar plazas libres

Se calcula restando total_plazas – plazas_ocupadas.

Esta información se actualiza automáticamente cada vez que se registra un coche.

## Funcionamiento de la demo (método inicio())

El controlador ejecuta una prueba automática que:

Da de alta tres coches distintos.

Actualiza la velocidad de uno de ellos.

Muestra su velocidad por pantalla.

Lista todos los coches registrados.

Muestra cuántas plazas quedan libres.

Esta prueba se utiliza para demostrar que toda la lógica funciona correctamente y cumple exactamente con el enunciado del ejercicio.

## Conclusión personal

Este proyecto me ha servido para entender realmente cómo funciona el patrón MVC aplicado a PHP, separando correctamente:

La lógica del parking

La lógica de acceso a datos

Las vistas

Y el controlador como coordinador

Además, integrar MySQL con PDO ha hecho que el proyecto sea completamente persistente y escalable.
También he aprendido a manejar la validación de plazas disponibles y a controlar correctamente el flujo de inserción y actualización en la base de datos.