# 💈 Peluquería — Sistema de Reservas

Aplicación web para gestionar reservas de una peluquería. Los clientes pueden solicitar citas y ver su disponibilidad horaria, y el administrador tiene un panel para confirmar, gestionar y cancelar reservas.

Proyecto personal para practicar desarrollo full-stack.

---

## 🛠 Tecnologías

**Backend (v1 — este repo)**
- PHP 8 con PDO
- MySQL

**Frontend (en desarrollo)**
- Next.js

---

## 📁 Estructura

```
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
```

---

## 🔌 Endpoints

### Autenticación

| Método | Ruta | Qué hace |
|--------|------|----------|
| POST | `/autentificacion/registro.php` | Crear cuenta |
| POST | `/autentificacion/login.php` | Iniciar sesión |
| POST | `/autentificacion/logout.php` | Cerrar sesión |

### Usuarios

| Método | Ruta | Qué hace | Rol |
|--------|------|----------|-----|
| GET | `/usuarios/perfil.php` | Ver mis datos | Autenticado |
| PUT | `/usuarios/perfil.php` | Cambiar nombre o contraseña | Autenticado |
| GET | `/usuarios/admin.php` | Ver todos los usuarios | Admin |
| DELETE | `/usuarios/admin.php?id=X` | Eliminar un usuario | Admin |

### Citas

| Método | Ruta | Qué hace | Rol |
|--------|------|----------|-----|
| GET | `/citas/disponibilidad.php?fecha=YYYY-MM-DD` | Ver horas libres ese día | Público |
| GET | `/citas/citas.php` | Ver mis citas (o todas si eres admin) | Autenticado |
| POST | `/citas/citas.php` | Pedir una cita | Cliente |
| PUT | `/citas/citas.php?id=X` | Confirmar o cancelar | Admin / Cliente |
| DELETE | `/citas/citas.php?id=X` | Eliminar cita | Admin |

---

## 👥 Roles

- **cliente** — puede registrarse, pedir citas y cancelar las suyas
- **admin** — puede ver y gestionar todo, confirmar o rechazar reservas

---

## 🗺 Estado del proyecto

- [x] Backend con PHP — autenticación, citas y disponibilidad horaria
- [ ] Frontend con Next.js
- [ ] Notificaciones por email al confirmar cita
