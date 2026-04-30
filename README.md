💈 Peluquería — Sistema de Reservas
Aplicación web para gestionar reservas de una peluquería. Los clientes pueden solicitar citas y ver su disponibilidad horaria, y el administrador tiene un panel para confirmar, gestionar y cancelar reservas.
Proyecto personal para practicar desarrollo full-stack.

🛠 Tecnologías
Backend (v1 — este repo)

PHP 8 con PDO
MySQL

Frontend (en desarrollo)

Next.js


📁 Estructura
peluqueria/
├── config.php                  # Conexión a la BD y funciones compartidas
├── creacionBBDD.php            # Crea las tablas en la base de datos
├── autentificacion/
│   ├── registro.php            # Crear cuenta
│   ├── login.php               # Iniciar sesión
│   └── logout.php              # Cerrar sesión
├── usuarios/
│   ├── perfil.php              # Ver y editar perfil propio
│   └── admin.php               # Gestión de usuarios (solo admin)
└── citas/
    ├── citas.php               # Gestión completa de reservas
    └── disponibilidad.php      # Consultar horas libres por fecha


🔌 Endpoints
Autenticación
MétodoRutaQué hacePOST/autentificacion/registro.phpCrear cuentaPOST/autentificacion/login.phpIniciar sesiónPOST/autentificacion/logout.phpCerrar sesión
Usuarios
MétodoRutaQué haceRolGET/usuarios/perfil.phpVer mis datosAutenticadoPUT/usuarios/perfil.phpCambiar nombre o contraseñaAutenticadoGET/usuarios/admin.phpVer todos los usuariosAdminDELETE/usuarios/admin.php?id=XEliminar un usuarioAdmin
Citas
MétodoRutaQué haceRolGET/citas/disponibilidad.php?fecha=YYYY-MM-DDVer horas libres ese díaPúblicoGET/citas/citas.phpVer mis citas (o todas si eres admin)AutenticadoPOST/citas/citas.phpPedir una citaClientePUT/citas/citas.php?id=XConfirmar o cancelarAdmin / ClienteDELETE/citas/citas.php?id=XEliminar citaAdmin


👥 Roles

cliente — puede registrarse, pedir citas y cancelar las suyas
admin — puede ver y gestionar todo, confirmar o rechazar reservas


🗺 Estado del proyecto

 x Backend con PHP — autenticación, citas y disponibilidad horaria
   Frontend con Next.js
   Notificaciones por email al confirmar cita
