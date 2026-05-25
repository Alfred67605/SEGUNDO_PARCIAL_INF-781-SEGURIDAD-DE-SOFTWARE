# AlmaTrack S.R.L. - Sistema de Control de Inventario

Este proyecto es la solucion del Segundo Parcial para la materia de Seguridad de Software. Basicamente es un modulo web de inventario donde controlamos los accesos usando RBAC (Control de Acceso Basado en Roles) con el paquete spatie/laravel-permission, y tambien incluimos autenticacion para la API usando Laravel Sanctum.

## Que necesitas instalar

Antes de empezar, asegurate de tener esto en tu maquina:
- PHP 8.3 o una version mas nueva.
- Composer para manejar las dependencias de PHP.
- Node.js y NPM para compilar el frontend.
- SQLite (ya viene con PHP asi que no deberias instalar nada extra).

## Como levantar el proyecto

Para que el proyecto funcione en tu computadora, sigue estos pasos tal cual:

1. Primero clona el repositorio:
   git clone <URL_DEL_REPOSITORIO>
   cd "segundo parcial"

2. Instala las dependencias de PHP:
   composer install

3. Instala y compila el frontend (estamos usando Tailwind y Vite):
   npm install
   npm run build

4. Configura el archivo de entorno. Solo tienes que copiar el archivo de ejemplo:
   cp .env.example .env

5. Genera la llave de la aplicacion:
   php artisan key:generate

6. Para la base de datos vamos a usar SQLite. Solo tienes que crear un archivo vacio llamado database.sqlite dentro de la carpeta database:
   # Si estas en Windows (Powershell)
   New-Item -Path database/database.sqlite -ItemType File
   
   # Si estas en Linux o Mac
   touch database/database.sqlite
   
   Asegurate de que en tu archivo .env diga DB_CONNECTION=sqlite.

7. Corre las migraciones y los seeders. Este paso es super importante porque te va a crear los roles, los permisos, los usuarios y algunos productos para probar:
   php artisan migrate --seed

8. Levanta el servidor:
   php artisan serve
   
   Ya puedes entrar desde tu navegador a http://127.0.0.1:8000

## Usuarios y Accesos

El seeder del paso 7 te creo 4 usuarios, cada uno con roles y permisos diferentes para que puedas probar todo el sistema.

Estas son las credenciales para entrar:

Rol: Administrador
Usuario: admin@almatrack.com
Password: Adm1n.Tr@ck2026!
Que puede hacer: Tiene acceso total a la web. Es el unico que puede gestionar y crear roles.

Rol: Supervisor
Usuario: supervisor@almatrack.com
Password: Sup3rV1s0r_88#
Que puede hacer: Tiene acceso web parcial. Puede editar productos y aprobar los movimientos de inventario.

Rol: Almacenista
Usuario: almacenista@almatrack.com
Password: Alm@c3n1st@.99$
Que puede hacer: Tiene acceso web muy restringido. Solo puede ver productos y registrar movimientos para su propio almacen.

Rol: Repartidor
Usuario: repartidor@almatrack.com
Password: R3p@rt1d0r-API!*
Que puede hacer: Solo tiene acceso a la API. No puede entrar por el navegador web.

## Como correr los tests

Hicimos unas pruebas automatizadas para asegurar que la seguridad funciona bien. Son 61 aserciones en total que revisan que los roles no se crucen y que la API este bien aislada.

Para correr las pruebas solo ejecuta:
php artisan test
