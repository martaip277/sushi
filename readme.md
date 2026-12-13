# Sushi Zen

Aplicación web de gestión de ventas de un restaurante de sushi.

## Despliegue

- Copiar la carpeta `sushi` dentro de la carpeta web del servidor (en Docker, `www`).
- Entrar en `http://localhost:8080/sushi/`: la página de inicio se carga automáticamente.
- Requisitos: PHP 8 con Apache. No hace falta base de datos.
- El servidor necesita permiso de escritura en las carpetas `data` (usuarios, pedidos y carta) e `img/avatares` (avatares subidos por los usuarios).
- No se ha cambiado la configuración por defecto de PHP ni de Apache.

## Usuarios de prueba

| Usuario | Contraseña | Rol |
|---|---|---|
| admin | 1234 | administrador |
| marta | abcd | cliente |

## Ficheros de datos

- `data/usuarios.json`: usuarios.
- `data/paises.csv`: países del desplegable del perfil.
- `data/menu.csv`: carta (separada por tabuladores).
- `data/pedidos.csv`: pedidos finalizados (usuario, fecha y hora, total).

Las contraseñas se guardan en texto plano solo con fines didácticos.