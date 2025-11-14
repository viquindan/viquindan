# Sistema de Inicio de Sesión - Cronoleo AI

Este documento describe el sistema de autenticación implementado con PHP Yii2 y Bootstrap 5.

## 📋 Características

- ✅ Autenticación de usuarios con Yii2
- ✅ Diseño moderno con Bootstrap 5
- ✅ Interfaz responsive y atractiva
- ✅ Sistema de "Recordarme"
- ✅ Validación de formularios
- ✅ Protección de rutas
- ✅ Gestión de sesiones
- ✅ Iconos de Bootstrap Icons

## 🗂️ Estructura de Archivos Creados

```
backend/
├── config/
│   ├── web.php              # Configuración web actualizada con auth
│   ├── console.php          # Configuración para comandos CLI
│   ├── params.php           # Parámetros de la aplicación
│   └── db.php               # Configuración de base de datos
├── controllers/
│   └── SiteController.php   # Controlador con login/logout
├── models/
│   ├── User.php             # Modelo de usuario (IdentityInterface)
│   └── LoginForm.php        # Formulario de login
├── views/
│   ├── layouts/
│   │   └── main.php         # Layout principal con Bootstrap
│   └── site/
│       ├── login.php        # Vista de login
│       └── index.php        # Dashboard después de login
├── migrations/
│   └── m241114_000000_create_user_table.php  # Migración Yii2
└── yii                      # Script de consola Yii2

database/
└── migration_create_users_table.sql  # Migración SQL directa
```

## 🚀 Instalación y Configuración

### 1. Instalar Dependencias de Composer

```bash
cd backend
composer install
```

### 2. Configurar la Base de Datos

Edita el archivo `.env` o configura las variables de entorno:

```bash
DB_HOST=localhost
DB_NAME=cronoleo_ai
DB_USER=postgres
DB_PASS=postgres
```

### 3. Ejecutar Migraciones

**Opción A: Usando Yii2 Migration (Recomendado)**

```bash
cd backend
./yii migrate
```

**Opción B: Usando SQL directamente**

```bash
psql -U postgres -d cronoleo_ai -f database/migration_create_users_table.sql
```

### 4. Configurar Cookie Validation Key

Edita `backend/config/web.php` y cambia la línea:

```php
'cookieValidationKey' => 'your-secret-validation-key-here',
```

Por una clave segura generada, por ejemplo:

```php
'cookieValidationKey' => 'tu-clave-secreta-aleatoria-aqui-' . md5(uniqid()),
```

### 5. Configurar el Servidor Web

**Para Desarrollo (PHP Built-in Server):**

```bash
cd backend
php -S localhost:8080
```

**Para Producción (Nginx):**

Ejemplo de configuración:

```nginx
server {
    listen 80;
    server_name cronoleo.local;
    root /path/to/cronoleo-ai/backend;
    index index.php;

    location / {
        try_files $uri $uri/ /index.php?$args;
    }

    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php7.4-fpm.sock;
        fastcgi_index index.php;
        fastcgi_param SCRIPT_FILENAME $document_root$fastcgi_script_name;
        include fastcgi_params;
    }
}
```

## 👤 Usuario de Prueba

El sistema incluye un usuario de demostración:

- **Usuario:** `demo`
- **Contraseña:** `demo123`
- **Email:** `demo@cronoleo.com`

## 🎨 Componentes del Sistema

### Modelo User (`models/User.php`)

Implementa `IdentityInterface` de Yii2 con:
- Autenticación de usuarios
- Validación de contraseñas con hash seguro
- Generación de tokens de acceso
- Gestión de estados (activo/inactivo/eliminado)

### Formulario LoginForm (`models/LoginForm.php`)

- Validación de usuario y contraseña
- Función "Recordarme" (30 días)
- Mensajes de error en español
- Validación inline

### SiteController (`controllers/SiteController.php`)

Acciones disponibles:
- `actionIndex()` - Dashboard (requiere autenticación)
- `actionLogin()` - Página de inicio de sesión
- `actionLogout()` - Cerrar sesión

### Vista de Login (`views/site/login.php`)

Características:
- Diseño moderno con Bootstrap 5
- Gradientes y animaciones CSS
- Iconos de Bootstrap Icons
- Formulario centrado y responsive
- Validación en tiempo real

## 🔒 Seguridad

El sistema implementa:

- **Hashing de Contraseñas:** Usando `Yii::$app->security->generatePasswordHash()`
- **Auth Keys:** Para "recordarme"
- **Access Tokens:** Para autenticación API
- **CSRF Protection:** Habilitada para formularios
- **Session Management:** Gestión segura de sesiones
- **Access Control:** Filtros de acceso en controladores

## 📱 Rutas Disponibles

- `/` o `/site/index` - Dashboard (requiere login)
- `/login` o `/site/login` - Página de inicio de sesión
- `/logout` o `/site/logout` - Cerrar sesión (POST)

Las rutas API existentes siguen funcionando normalmente:
- `/api/course/*`
- `/api/exercises/*`

## 🎯 Crear Nuevos Usuarios

### Opción 1: Por Consola (Recomendado)

Crea un comando en `commands/UserController.php`:

```php
<?php
namespace app\commands;

use yii\console\Controller;
use app\models\User;

class UserController extends Controller
{
    public function actionCreate($username, $email, $password)
    {
        $user = new User();
        $user->username = $username;
        $user->email = $email;
        $user->setPassword($password);
        $user->status = User::STATUS_ACTIVE;
        $user->created_at = time();
        $user->updated_at = time();

        if ($user->save()) {
            echo "Usuario creado exitosamente!\n";
        } else {
            echo "Error al crear usuario.\n";
            print_r($user->errors);
        }
    }
}
```

Uso:
```bash
./yii user/create admin admin@cronoleo.com mipassword123
```

### Opción 2: Directamente en PostgreSQL

```sql
INSERT INTO "user" (username, email, password_hash, status, created_at, updated_at, auth_key, access_token)
VALUES (
    'nuevousuario',
    'usuario@example.com',
    -- Hash generado para la contraseña
    '$2y$13$...',
    10,
    EXTRACT(EPOCH FROM NOW())::INTEGER,
    EXTRACT(EPOCH FROM NOW())::INTEGER,
    'auth_key_' || md5(random()::text),
    'token_' || md5(random()::text)
);
```

## 🔧 Personalización

### Cambiar Estilos

Los estilos CSS están en:
- `views/layouts/main.php` - Estilos globales
- `views/site/login.php` - Estilos específicos del login

### Modificar Validaciones

Edita `models/LoginForm.php` en el método `rules()`.

### Agregar Campos al Usuario

1. Modifica la migración en `migrations/`
2. Actualiza el modelo `models/User.php`
3. Ejecuta la migración

## 📝 Notas Adicionales

- El sistema usa Bootstrap 5.3.2 desde CDN
- Los iconos son de Bootstrap Icons 1.11.1
- La base de datos debe ser PostgreSQL
- Las contraseñas se guardan con bcrypt (cost 13)
- Los timestamps usan formato UNIX (integer)

## 🐛 Solución de Problemas

### Error: "Class 'yii\bootstrap5\ActiveForm' not found"

Instala la extensión de Bootstrap:
```bash
composer require yiisoft/yii2-bootstrap5
```

### Error de Base de Datos

Verifica:
1. PostgreSQL está corriendo
2. La base de datos existe
3. Las credenciales son correctas
4. La extensión `ext-pgsql` está instalada

### Error 404 en las rutas

Verifica que el servidor web esté configurado correctamente con rewrite rules.

## 📚 Recursos

- [Documentación Yii2](https://www.yiiframework.com/doc/guide/2.0/es)
- [Bootstrap 5 Docs](https://getbootstrap.com/docs/5.3/)
- [Bootstrap Icons](https://icons.getbootstrap.com/)

---

**¡Sistema de autenticación listo para usar!** 🎉
