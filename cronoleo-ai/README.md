# Cronoleo AI - Plataforma de Aprendizaje con Inteligencia Artificial

Plataforma educativa que utiliza Claude AI para generar cursos personalizados y ejercicios interactivos de aprendizaje.

## 🚀 Características Principales

### Búsqueda Rápida
- Interfaz estilo Google para búsqueda de temas
- Generación automática de contenido educativo con IA
- Introducción, conceptos principales, ejemplos prácticos
- Opción de seguir aprendiendo o realizar prueba estándar
- Prueba estándar: 8 preguntas de opción múltiple + 2 verdadero/falso

### Creación de Curso Avanzado
Formulario completo con:
- **Materia** (requerido)
- **Tema específico** (requerido)
- **Dificultad**: Rangos de edad (5-7, 8-10, 11-13, 14-16, 17+)
- **Tipo de actividad**: Calificable o no calificable
- **Ejercicios personalizados**: Selección de tipo y cantidad

### 8 Tipos de Ejercicios

1. **Opción Múltiple**: Enunciado con 4 opciones, indica la correcta
2. **Verdadero/Falso**: Enunciado con respuesta correcta
3. **Completar el Espacio**: Afirmación con palabras entre `[]` para rellenar
4. **Emparejar**: Concepto + imagen (del banco o búsqueda online)
5. **Memoria**: Juego de memoria con imágenes (3/5/10 según nivel)
6. **Sopa de Letras**: 10 palabras relacionadas al tema
7. **Secuencia**: Ordenar palabras de una oración
8. **Pregunta Abierta**: Respuesta libre del usuario

## 🛠️ Stack Tecnológico

### Frontend
- **Angular**: 15.2.10
- **TypeScript**: Para tipado estático
- **SCSS**: Para estilos
- **HttpClient**: Para llamadas a API
- **Router**: Para navegación

### Backend
- **PHP**: 7.4+
- **Yii2**: Framework PHP
- **cURL**: Para llamadas a Claude API
- **JSON**: Para manejo de datos

### Base de Datos
- **PostgreSQL**: Base de datos relacional
- **Tablas**: `courses`, `exercises`

### Inteligencia Artificial
- **Claude API** (Anthropic): Para generación de contenido
- **Modelo**: claude-3-5-sonnet-20241022

## 📋 Prerrequisitos

### Sistema
- Node.js >= 14.x
- PHP >= 7.4
- PostgreSQL >= 12
- Composer (para PHP)
- npm o yarn

### Claves de API
- **Claude API Key** de Anthropic (https://console.anthropic.com/)

## ⚙️ Instalación

### 1. Clonar el Repositorio

```bash
git clone <repository-url>
cd cronoleo-ai
```

### 2. Configurar Base de Datos

#### Crear base de datos PostgreSQL:

```bash
# Acceder a PostgreSQL
psql -U postgres

# Crear base de datos
CREATE DATABASE cronoleo_ai;

# Salir
\q

# Ejecutar el schema
psql -U postgres -d cronoleo_ai -f database/schema.sql
```

#### Variables de entorno para la base de datos:

Crear archivo `.env` en la raíz del proyecto backend:

```env
DB_HOST=localhost
DB_NAME=cronoleo_ai
DB_USER=postgres
DB_PASS=your_password
CLAUDE_API_KEY=your_claude_api_key_here
```

### 3. Configurar Backend (Yii2 PHP)

```bash
cd backend

# Instalar dependencias con Composer
composer install

# Si no tienes Composer instalado:
# curl -sS https://getcomposer.org/installer | php
# php composer.phar install

# Configurar permisos (Linux/Mac)
chmod -R 777 runtime
chmod -R 777 web/assets

# Verificar configuración
php yii serve --port=8080
```

El backend debería estar corriendo en `http://localhost:8080`

### 4. Configurar Frontend (Angular)

```bash
cd frontend

# Instalar dependencias
npm install

# Verificar que Angular CLI esté disponible
npx ng version

# Configurar URL del backend
# Editar src/environments/environment.ts si es necesario
# Por defecto apunta a http://localhost:8080/api

# Iniciar servidor de desarrollo
npm start
# o
ng serve
```

El frontend debería estar corriendo en `http://localhost:4200`

## 🔧 Configuración de Claude API

1. Obtén tu API key en: https://console.anthropic.com/
2. Agrega la clave al archivo `.env` del backend:
   ```
   CLAUDE_API_KEY=sk-ant-api03-...
   ```
3. O configúrala directamente en `backend/config/web.php`:
   ```php
   'params' => [
       'claudeApiKey' => 'tu-clave-aqui',
       ...
   ]
   ```

## 📁 Estructura del Proyecto

```
cronoleo-ai/
│
├── frontend/                 # Aplicación Angular
│   ├── src/
│   │   ├── app/
│   │   │   ├── components/
│   │   │   │   ├── quick-search/          # Búsqueda rápida
│   │   │   │   ├── advanced-course/       # Crear curso avanzado
│   │   │   │   ├── lesson-display/        # Mostrar lección
│   │   │   │   └── exercises/             # Componentes de ejercicios
│   │   │   ├── models/                    # Interfaces TypeScript
│   │   │   ├── services/                  # Servicios de API
│   │   │   └── app-routing.module.ts      # Rutas
│   │   ├── environments/                   # Configuración de entornos
│   │   └── styles.scss                     # Estilos globales
│   └── package.json
│
├── backend/                  # API Yii2 PHP
│   ├── config/
│   │   ├── web.php                        # Configuración principal
│   │   └── db.php                         # Configuración de DB
│   ├── controllers/
│   │   ├── CourseController.php           # API de cursos
│   │   └── ExerciseController.php         # API de ejercicios
│   ├── models/
│   │   ├── Course.php                     # Modelo de curso
│   │   └── Exercise.php                   # Modelo de ejercicio
│   ├── services/
│   │   └── ClaudeService.php              # Integración con Claude AI
│   ├── index.php                          # Punto de entrada
│   └── composer.json
│
├── database/
│   └── schema.sql                         # Schema de PostgreSQL
│
└── README.md                              # Este archivo
```

## 🎯 Uso de la Aplicación

### Búsqueda Rápida

1. Abre `http://localhost:4200`
2. En la página principal, ingresa un tema (ej: "Fotosíntesis")
3. Haz clic en "Buscar"
4. El sistema generará automáticamente:
   - Introducción al tema
   - Conceptos principales
   - Ejemplos prácticos
   - Información adicional
5. Al final verás dos opciones:
   - **Seguir Aprendiendo**: Genera más contenido sobre el tema
   - **Hacer Prueba Estándar**: 10 preguntas (8 opción múltiple + 2 V/F)

### Crear Curso Personalizado

1. Haz clic en "Crear Curso" en el menú
2. Completa el formulario:
   - Materia (ej: Biología)
   - Tema específico (ej: Fotosíntesis)
   - Rango de edad (ej: 11-13 años)
   - Marcar si es calificable
3. Selecciona tipos y cantidades de ejercicios:
   - Usa los botones `+` y `-` para ajustar cantidades
   - Puedes combinar múltiples tipos
4. Haz clic en "Crear Curso"
5. El sistema generará el contenido y los ejercicios personalizados

## 🔌 API Endpoints

### Cursos

- **POST** `/api/course/quick-search`
  - Body: `{ "topic": "Fotosíntesis" }`
  - Respuesta: Contenido del curso + ID

- **POST** `/api/course/create`
  - Body: Objeto `Course` completo
  - Respuesta: Curso creado + ejercicios

- **GET** `/api/course/{id}`
  - Respuesta: Detalles del curso

- **GET** `/api/course/continue/{id}`
  - Respuesta: Contenido adicional

### Ejercicios

- **POST** `/api/exercises/generate`
  - Body: `{ "courseId": 1, "exercises": [...] }`
  - Respuesta: Ejercicios generados

- **GET** `/api/exercises/standard-test/{courseId}`
  - Respuesta: 10 ejercicios estándar

- **POST** `/api/exercises/submit`
  - Body: `{ "courseId": 1, "answers": [...] }`
  - Respuesta: Puntuación y resultados

## 🧪 Pruebas

### Probar Backend (API)

```bash
# Probar quick search
curl -X POST http://localhost:8080/api/course/quick-search \
  -H "Content-Type: application/json" \
  -d '{"topic": "Fotosíntesis"}'

# Probar creación de curso
curl -X POST http://localhost:8080/api/course/create \
  -H "Content-Type: application/json" \
  -d '{
    "subject": "Biología",
    "topic": "Fotosíntesis",
    "difficulty": "medium",
    "ageRange": "11-13",
    "isGradable": true,
    "exercises": [
      {"type": "multiple_choice", "quantity": 5},
      {"type": "true_false", "quantity": 3}
    ]
  }'
```

### Probar Frontend

```bash
cd frontend
npm test
```

## 🚀 Despliegue en Producción

### Frontend (Angular)

```bash
cd frontend
ng build --configuration production
# Los archivos se generan en dist/frontend/
# Copiar a servidor web (Nginx, Apache, etc.)
```

### Backend (Yii2)

```bash
cd backend
composer install --no-dev --optimize-autoloader
# Configurar servidor web (Apache/Nginx) apuntando a /web
# Actualizar environment.prod.ts con la URL correcta del backend
```

### Base de Datos

```bash
# Backup antes de producción
pg_dump cronoleo_ai > backup.sql

# En producción, ejecutar schema.sql
psql -U postgres -d cronoleo_ai -f database/schema.sql
```

## 🔐 Seguridad

- **CORS**: Configurado en backend para desarrollo. Ajustar en producción.
- **API Keys**: Nunca commitear claves en el código. Usar variables de entorno.
- **SQL Injection**: Protección mediante prepared statements de Yii2.
- **XSS**: Sanitización automática en Angular.
- **CSRF**: Deshabilitado en API REST. Habilitar si se usa sesiones.

## 🐛 Solución de Problemas

### Error: "Cannot connect to database"
- Verifica que PostgreSQL esté corriendo
- Revisa credenciales en `backend/config/db.php`
- Verifica que la base de datos `cronoleo_ai` exista

### Error: "Claude API error"
- Verifica que la API key sea válida
- Revisa que tengas créditos en tu cuenta de Anthropic
- Verifica la conectividad a internet

### Error: "Angular cannot reach backend"
- Verifica que el backend esté corriendo en puerto 8080
- Revisa `frontend/src/environments/environment.ts`
- Verifica CORS en `backend/index.php`

### Los ejercicios no se generan
- Verifica logs del backend
- Asegúrate de que Claude API esté respondiendo
- Revisa formato de JSON en respuestas

## 📚 Recursos Adicionales

- [Angular Documentation](https://angular.io/docs)
- [Yii2 Documentation](https://www.yiiframework.com/doc/guide/2.0/en)
- [PostgreSQL Documentation](https://www.postgresql.org/docs/)
- [Claude API Documentation](https://docs.anthropic.com/)

## 🤝 Contribución

Este es un proyecto educativo. Si deseas contribuir:

1. Fork el repositorio
2. Crea una rama para tu feature (`git checkout -b feature/AmazingFeature`)
3. Commit tus cambios (`git commit -m 'Add some AmazingFeature'`)
4. Push a la rama (`git push origin feature/AmazingFeature`)
5. Abre un Pull Request

## 📝 Notas Importantes

1. **Suite de Actividades**: Los componentes de ejercicios están diseñados como plantillas. Para la integración con Cronoleo existente, estos componentes deben conectarse con la suite ya desarrollada.

2. **Banco de Imágenes**: Para ejercicios de "Emparejar" y "Memoria", implementar:
   - Banco de imágenes local en `assets/images/`
   - O integración con API de imágenes (Unsplash, Pexels, etc.)
   - O generación con DALL-E/Stable Diffusion

3. **Sopa de Letras**: Se necesita algoritmo para generar la cuadrícula. Ver `generateWordSearchGrid()` en el componente.

4. **Autenticación**: El sistema de login/registro debe integrarse desde Cronoleo existente.

5. **Escalabilidad**: Para producción, considerar:
   - Cache de Redis para respuestas de Claude
   - Cola de trabajos (RabbitMQ/Laravel Queues) para generación de contenido
   - CDN para assets estáticos

## 📄 Licencia

Este proyecto fue creado para Cronoleo AI.

## 👥 Contacto

Para preguntas o soporte, contactar al equipo de desarrollo de Cronoleo.

---

**Versión**: 1.0.0
**Fecha**: Noviembre 2024
**Desarrollado con**: Angular 15.2.10, PHP Yii2, PostgreSQL, Claude AI
