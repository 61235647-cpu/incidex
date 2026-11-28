INCIDEX - Proyecto inicial PHP, CSS, JavaScript y MySQL

REQUISITOS
- Visual Studio Code
- XAMPP (incluye Apache, PHP y MySQL)
- Navegador web

INSTALACIÓN
1. Descomprime la carpeta INCIDEX.
2. Copia la carpeta INCIDEX dentro de C:\xampp\htdocs\
3. Abre XAMPP y activa Apache y MySQL.
4. En el navegador entra a http://localhost/phpmyadmin
5. Importa el archivo database/incidex.sql.
6. Abre http://localhost/INCIDEX/

IMPORTANTE
- Este es un punto de partida: login, panel inicial, menú y estructura de módulos.
- Los módulos de consultores, diseños, incidencias y reportes son pantallas iniciales; todavía falta programar sus formularios y operaciones.
- Para ingresar se debe crear un usuario en la tabla usuarios con una contraseña guardada mediante password_hash() de PHP.
- La conexión está configurada para XAMPP por defecto: usuario root y contraseña vacía. Si tu instalación usa otra contraseña, cambia includes/conexion.php.
- No suban contraseñas reales ni datos personales al repositorio público.
