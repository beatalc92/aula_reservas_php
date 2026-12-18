================================================================================

                                AULARESERVAS

================================================================================



Aplicación web desarrollada en PHP para la gestión y reserva de aulas y salas de 

trabajo. Permite consultar disponibilidad filtrando por fecha, horario y 

capacidad, realizar nuevas reservas evitando solapamientos y gestionar las 

reservas activas de cada usuario.



NOTA SOBRE PERSISTENCIA:

Esta primera versión funciona sin base de datos relacional; toda la información 

de sesiones y reservas se almacena temporalmente en la memoria del servidor 

mediante $_SESSION mientras dura la sesión.





--------------------------------------------------------------------------------

1. CARACTERÍSTICAS PRINCIPALES

--------------------------------------------------------------------------------

- Control de acceso y sesiones: Inicio de sesión con validación de credenciales, 

  opción de recordar usuario mediante cookies (recordado_<usuario> durante 24 

  horas) y protección de rutas privadas.



- Panel de inicio inteligente: Muestra automáticamente la próxima reserva activa 

  más cercana del usuario con sala, fecha y tramo horario.



- Buscador y filtrado de salas: Consulta de disponibilidad en tiempo real por 

  fecha (hasta 30 días vista), hora de inicio, duración (1, 2 o 3 horas) y 

  capacidad mínima requerida.



- Validación de horarios y solapamientos:

  * Horario operativo restringido de 08:00 a 21:00 (ajustando la hora máxima 

    de inicio según la duración elegida).

  * Bloqueo de reservas en horas ya pasadas del día en curso.

  * Detección de conflictos horarios entre reservas activas para evitar que dos 

    usuarios reserven la misma sala a la misma hora.



- Gestión de reservas: Vista filtrable entre reservas "Próximas" y "Todas" 

  (Activas, Finalizadas y Canceladas), con posibilidad de cancelar reservas 

  futuras.





--------------------------------------------------------------------------------

2. CREDENCIALES DE PRUEBA

--------------------------------------------------------------------------------

Para acceder a la aplicación en esta versión demo, utiliza cualquiera de los 

siguientes usuarios predefinidos:



  Usuario   | Contraseña

  ----------|-----------

  bea       | abcd

  noelia    | 1234

  sheila    | 4321





--------------------------------------------------------------------------------

3. CATÁLOGO DE SALAS DISPONIBLES

--------------------------------------------------------------------------------

La aplicación cuenta con 5 salas preconfiguradas:



- Sala Norte:      2 plazas  (Proyector, pizarra)

- Sala Sur:        5 plazas  (Pizarra)

- Sala de Estudio: 10 plazas (Enchufes en mesa)

- Sala de Cine:    20 plazas (Proyector)

- Sala Taller:     30 plazas (Enchufes en mesa, pizarra, impresora, herramientas)





--------------------------------------------------------------------------------

4. ESTRUCTURA DEL PROYECTO

--------------------------------------------------------------------------------

AulaReservas/

  |-- login.php           -> Punto de entrada: formulario de acceso y cookies

  |-- inicio.php          -> Pantalla principal (sustituye al habitual index.php)

  |-- salas.php           -> Buscador de disponibilidad con filtros

  |-- reservar.php        -> Formulario de alta de reserva y control de solapamientos

  |-- mis_reservas.php    -> Listado de reservas del usuario y cancelación

  |-- cerrar_sesion.php   -> Cierre de sesión y redirección al login

  |-- README.txt          -> Documentación del proyecto



¿POR QUÉ inicio.php EN LUGAR DE index.php?

El archivo principal de la aplicación se ha nombrado intencionadamente 

inicio.php (y el acceso inicial en login.php) para evitar conflictos de carga 

y enrutamiento al desplegar este proyecto en un servidor compartido con otras 

aplicaciones y archivos index.php previos.





--------------------------------------------------------------------------------

5. TECNOLOGÍAS UTILIZADAS

--------------------------------------------------------------------------------

- Backend:  PHP 8+ (gestión con $_SESSION y $_COOKIE, zona horaria Europe/Madrid)

- Frontend: HTML5 y CSS3

- Servidor: Apache





--------------------------------------------------------------------------------

6. INSTALACIÓN Y EJECUCIÓN

--------------------------------------------------------------------------------

1. Copia o clona la carpeta del proyecto dentro del directorio público de tu 

   servidor web local (por ejemplo, /var/www/html/ en Linux o htdocs/ en XAMPP).



2. Asegúrate de que el servicio de Apache esté iniciado.



3. Accede desde el navegador indicando explícitamente el archivo de entrada 

   (login.php o inicio.php, que redirigirá al login si no hay sesión activa):



   http://localhost/AulaReservas/login.php





--------------------------------------------------------------------------------

7. PRÓXIMAS MEJORAS (SIGUIENTE FASE)

--------------------------------------------------------------------------------

- Migración de la persistencia en sesión a una base de datos MySQL 

  (aula_reservas) con tablas relacionales (usuarios, salas).



--------------------------------------------------------------------------------

8. AUTORÍA

--------------------------------------------------------------------------------

- Beata Cebula

- Sheila Blanco
